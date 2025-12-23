<template>
    <div class="mx-3 mt-5 pb-[10em]">
        <div class="mb-5">
            <h4 class="font-bold">Editar datos de autenticación</h4>
            <span v-if="!formLoaded" class="mt-5">Espere un momento mientras obtenemos su información...</span>
        </div>
        <div class="flex justify-center">
            <div class="flex flex-col w-full">
                <div class="mb-4">
                    <label for="old_password" class="w-full mb-1 required">Contraseña actual</label>
                    <div class="relative">
                        <InputText :type="showPassword ? 'text' : 'password'" id="old_password"
                            :disabled="!formLoaded || formBeingSent" v-model="form.old_password"
                            class="flex-auto w-full pr-10" placeholder="Contraseña actual" />
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer"
                            @click="showPassword = !showPassword">
                            <i :class="showPassword ? 'pi pi-eye-slash' : 'pi pi-eye'"></i>
                        </span>
                    </div>
                    <small class="p-error" v-if="errors.old_password">{{ errors.old_password }}</small>
                </div>
                <div class="mb-4">
                    <label for="password" class="w-full mb-1 required">Nueva contraseña</label>
                    <div class="relative">
                        <InputText :type="showNewPassword ? 'text' : 'password'" id="password"
                            :disabled="!formLoaded || formBeingSent" v-model="form.password"
                            class="flex-auto w-full pr-10" placeholder="Nueva contraseña" />
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer"
                            @click="showNewPassword = !showNewPassword">
                            <i :class="showNewPassword ? 'pi pi-eye-slash' : 'pi pi-eye'"></i>
                        </span>
                    </div>
                    <small class="p-error" v-if="errors.password">{{ errors.password }}</small>
                </div>
                <div class="mb-4">
                    <label for="password_confirmation" class="w-full mb-1 required">Confirmar nueva contraseña</label>
                    <div class="relative">
                        <InputText :type="showConfirmNewPassword ? 'text' : 'password'" id="password_confirmation"
                            :disabled="!formLoaded || formBeingSent" v-model="form.password_confirmation"
                            class="flex-auto w-full pr-10" placeholder="Confirmar nueva contraseña" />
                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 cursor-pointer"
                            @click="showConfirmNewPassword = !showConfirmNewPassword">
                            <i :class="showConfirmNewPassword ? 'pi pi-eye-slash' : 'pi pi-eye'"></i>
                        </span>
                    </div>
                    <small class="p-error" v-if="errors.password_confirmation">{{ errors.password_confirmation }}</small>
                </div>
                <div class="mb-4">
                    <label for="email" class="w-full mb-1 required">Correo electrónico</label>
                    <div class="flex">
                        <InputText id="email" :disabled="!formLoaded || formBeingSent" v-model="form.email"
                            class="flex-auto w-full" placeholder="Correo electrónico" type="email" />
                    </div>
                    <small class="p-error" v-if="errors.email">{{ errors.email }}</small>
                    <small class="block text-xs text-gray-500 mt-1">Actualmente: {{ currentEmail }}</small>
                </div>
                <div class="mb-4">
                    <label for="code" class="w-full mb-1 ">Código de doble factor (2FA)</label>
                    <InputText id="code" :disabled="!formLoaded || formBeingSent"
                        v-model="form.code" class="flex-auto w-full" placeholder="Código de doble factor"
                        type="text" />
                    <small class="p-error" v-if="errors.code">{{ errors.code }}</small>
                </div>
                <div class="mb-4">
                    <label for="otp" class="w-full mb-1 ">Clave enviada al correo</label>
                    <div class="flex">
                        <InputText id="otp" :disabled="!formLoaded || formBeingSent" v-model="form.otp"
                            class="flex-auto w-full" placeholder="Clave enviada al correo" type="text" />
                        <Button class="ml-2 w-auto flex-shrink-0 flex-grow-0" type="button" label="Enviar clave al correo" :disabled="!form.email || formBeingSent"
                            @click="sendEmailCode" />
                    </div>
                    <small class="p-error" v-if="errors.otp">{{ errors.otp }}</small>
                    <small class="block text-xs text-gray-500 mt-1">El código se enviará al correo actual: {{ currentEmail }}</small>
                </div>
                <Button :disabled="!formLoaded || formBeingSent" type="button" label="Actualizar datos de autenticación"
                    @click="validateStep()" />

            </div>
        </div>
    </div>
</template>


<script setup lang="ts">
import { onMounted, onUnmounted, ref } from 'vue';
import Button from 'primevue/button';
import InputText from "primevue/inputtext";
import * as Yup from "yup";
import axios from 'axios';
import { useToastService } from '@/components_central/services/useToastService';
import { useDashboardStore } from '@/stores/central/dashboard';

const toastService = useToastService()
const dashboardStore = useDashboardStore(); // Instanciar el store
const formLoaded = ref(false);//Nos permite desactivar los inputs y el botón de enviar mientras se carga la información antigua del usuario
const formBeingSent = ref(false);//Booleano que desactiva el botón para enviar y los inputs
const showPassword = ref(false);
const showNewPassword = ref(false);
const showConfirmNewPassword = ref(false);
const currentEmail = ref('');
const form = ref({
    old_password: '',
    password: '',
    password_confirmation: '',
    email: '',
    code: '',
    otp: '',
})
const errors = ref<Record<string, string>>({});

const getUserData = async () => {
    try {
        const response = await axios.get('/dashboard/central-profile/get');
        if (response.status == 200) {
            // console.log(response.data.user)
            // Guarda el correo actual y lo coloca en el input
            currentEmail.value = response.data.user.email;
            form.value.email = response.data.user.email;
            formLoaded.value = true;
        }
    } catch (error) {
        console.log(error);
        toastService.error('No se pudo obtener el contenido', 'Error');
    }
};

// Esquema de validación con Yup
const validationSchema = Yup.object().shape({
    old_password: Yup.string().min(6,'La contraseña debe tener minimo 6 caracteres de longitud').required('La contraseña actual es obligatoria.'),
    password: Yup.string().min(6,'La contraseña debe tener minimo 6 caracteres de longitud').required('La nueva contraseña es obligatoria.'),
    password_confirmation: Yup.string().min(6,'La contraseña debe tener minimo 6 caracteres de longitud')
        .oneOf([Yup.ref('password')], 'Las contraseñas no coinciden.')
        .required('Debes confirmar la nueva contraseña.'),
    email: Yup.string().email('El correo electrónico no es válido.').required('El correo electrónico es obligatorio.'),
    code: Yup.string().required('El código de doble factor es obligatorio.'),
    otp: Yup.string().required('La clave enviada al correo es obligatoria.'),
});

// Función enviar el formulario
const sendForm = async () => {
    //desactivamos los inputs  mientras se envía la información
    formBeingSent.value = true
    // console.log('data a enviar',form.value);
    //Actualizamos la info del usuario
    try {
        const res = await axios.put('/dashboard/central-profile/password/update', form.value);
        if (res.status == 200 || res.status == 201) {
            toastService.success('Se ha actualizado correctamente', 'Éxito');
            //re direccionamos al home
            console.log(res.data)
            
            window.location.href = '/#/dashboard';

        } else {
            toastService.error('Ah ocurrido un error al Actualizar los datos', 'Error');
        }
    } catch (e:any) {
        console.log(e)
        if(e.response.data?.message){
            toastService.error(e.response.data.message, 'Error');
        }else{
            toastService.error('Ah ocurrido un error al Actualizar los datos', 'Error');
        }
    }

    formBeingSent.value = false
};


// Validar el paso actual
const validateStep = async () => {
    try {
        errors.value = {}; // Limpiar errores previos

        // Campos a validar
        const fieldsToValidate: any = [
            'old_password',
            'password',
            'password_confirmation',
            'email',
            'code',
            'otp'
        ];

        // Crear un esquema parcial para el paso actual
        const stepSchema = validationSchema.pick(fieldsToValidate);
        // Validar los campos del paso actual
        await stepSchema.validate(form.value, { abortEarly: false });

        // Limpiar errores del paso actual
        fieldsToValidate.forEach((field: string | number) => {
            delete errors.value[field];
        });

        await sendForm();
    } catch (err: any) {
        // Capturar errores de validación
        if (err.inner) {
            err.inner.forEach((error: any) => {
                errors.value[error.path] = error.message;
            });
        }
    }
};

// Función para enviar la clave al correo
const sendEmailCode = async () => {
    try {
        formBeingSent.value = true;
        // Aquí deberías ajustar la URL según tu backend
        const res = await axios.post('/dashboard/send/email/otp-email', { email: form.value.email });
        if (res.status == 200) {
            toastService.success('Clave enviada al correo electrónico', 'Éxito');
        } else {
            toastService.error('No se pudo enviar la clave', 'Error');
        }
    } catch (e) {
        toastService.error('No se pudo enviar la clave', 'Error');
        console.log(e);
    }
    formBeingSent.value = false;
};

onMounted(async () => {
    dashboardStore.isLoaded = true;
    // await getCountriesIso();
    await getUserData();
})
onUnmounted(() => {
    dashboardStore.isLoaded = false;
})
</script>