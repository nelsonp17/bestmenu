<template>
    <div class="mx-3 mt-5 pb-[10em]">
        <div class="mb-5">
            <h4 class="font-bold">Prefil de usuario</h4>
            <div class="flex py-5">
                <ToggleSwitch v-model="f2a" @change="change2fa" /> <span class="ml-5">{{ f2a ?  'Desactivar' : 'Activar' }} verificación de doble factor.</span>
            </div>
            <div class="ml-10" v-if="f2a">
                <h1>Probar verificación de doble factor</h1>
                <div class="flex">
                    <div class="flex flex-col w-full">
                        <div class="mb-4 mt-2">
                            <InputText id="code" :disabled="sendCode" v-model="code"
                                class="flex-auto w-full" placeholder="Código de verificación" @value-change="changeCode"/>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex py-5">
                <ToggleSwitch v-model="editingProfile" /> <span class="ml-5">Editar perfil.</span>
            </div>
        </div>

        <template v-if="editingProfile">
            <div class="mb-5">
                <h4 class="font-bold">Editar Datos de Usuario</h4>
                <span v-if="!formLoaded" class="mt-5">Espere un momento mientras obtenemos su información...</span>
            </div>
            <div class="flex justify-center">
                <div class="flex flex-col w-full">
                    <div class="mb-4">
                        <label for="name" class="w-full mb-1 required">Nombre de Usuario</label>
                        <InputText id="name" :disabled="!formLoaded || formBeingSent" v-model="form.name"
                            class="flex-auto w-full" placeholder="Nombre del Usuario" />
                        <small class="p-error" v-if="errors.name">{{ errors.name }}</small>
                    </div>
                    <div class="mb-4">
                        <label for="username" class="w-full mb-1 required">Username</label>
                        <InputText id="username" :disabled="!formLoaded || formBeingSent" v-model="form.username"
                            class="flex-auto w-full" placeholder="Username Único" />
                        <small class="p-error" v-if="errors.username">{{ errors.username }}</small>
                    </div>
                    <div class="mb-4">
                        <label for="dni " class="w-full mb-1 required">Dni del Usuario</label>
                        <InputText id="dni" :disabled="!formLoaded || formBeingSent" v-model="form.dni"
                            class="flex-auto w-full" placeholder="Dni del Usuario" />
                        <small class="p-error" v-if="errors.dni">{{ errors.dni }}</small>
                    </div>
                    <div class="mb-4 flex">
                        <div class="w-2/12 ">
                            <label for="country" class="w-full mb-1 required">País</label>

                            <!-- <Select id="country" v-model="form.country_code" :disabled="!formLoaded || formBeingSent"  :options="countries" filter
                                option-value="iso2" optionLabel="name_es" placeholder="País"
                                checkmark :highlightOnSelect="false" class="w-full db-field-control" /> -->
                            <InputText id="country" :disabled="!formLoaded || formBeingSent" v-model="form.country_code"
                                class="flex-auto w-full" placeholder="Teléfono del Usuario" />
                            <small class="p-error mt-1" v-if="errors.country_code">{{ errors.country_code }}</small>
                        </div>
                        <div class="w-10/12 ml-4">

                            <label for="id" class="w-full mb-1 required">Teléfono del usuario</label>
                            <InputText id="id" :disabled="!formLoaded || formBeingSent" v-model="form.phone"
                                class="flex-auto w-full" placeholder="Teléfono del Usuario" />
                            <small class="p-error" v-if="errors.phone">{{ errors.phone }}</small>
                        </div>
                    </div>
                    <Button :disabled="!formLoaded || formBeingSent" type="button" label="Actualizar Datos de Usuario"
                        @click="validateStep()" />

                </div>
            </div>
        </template>

        <Dialog v-model:visible="f2aModal" modal header="Escanear codigo QR" :style="{ width: '20rem' }">
            <div class="flex justify-center">
                <div class="flex flex-col">
                    <qrcode-vue :value="qrCode" :size="200" level="H" render-as="svg" />
                    <Button label="Acepar" class="mt-5" @click="f2aModal=false" />
                </div>
            </div>
        </Dialog>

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
import { Dialog, ToggleSwitch } from 'primevue';
import QrcodeVue from 'qrcode.vue'
import { useAuthStore } from '@/stores/central/auth';

const auth = useAuthStore()
const editingProfile = ref(false)
const f2a = ref(false)
const f2aModal = ref(false)
const toastService = useToastService()
const dashboardStore = useDashboardStore(); // Instanciar el store
const formLoaded = ref(false);//Nos permite desactivar los inputs y el botón de enviar mientras se carga la información antigua del usuario
const formBeingSent = ref(false);//Booleano que desactiva el botón para enviar y los inputs
const qrCode = ref('')

const code = ref('')
const sendCode = ref(false)

// const countries = ref([]);
const form = ref({
    name: '',
    username: '',
    dni: '',
    phone: '',
    country_code: '',
})
const errors = ref<Record<string, string>>({});

// const getCountriesIso = async () => {
//     // aquí vamos a obtener los Iso2 de los países para cargar el codigo para el numero de teléfono
//     // console.log('obteniendo info de los países');
//     try {
//         const response = await axios.get('/admin/country/iso2');
//         if (response.status == 200) {
//             countries.value = response.data;
//             // console.log('países cargados',response.data);
//         }
//     } catch (error) {
//         console.log(error);
//     }
// }
const changeCode = ()=> {
    if(code.value.length == 6){
        handleSendCode()
    }
}
const handleSendCode = async () => {
    try {
        sendCode.value = true
        const res = await axios.post("/dashboard/central-profile/security/2fa/test_code", {code: code.value})
        if (res.status == 200) {
            toastService.success("Código funciona", "Verificación Existosa")
        }
        // console.log(res)
    } catch (e) {
        // console.log(e)
        toastService.error("Código no funciona", "Verificación Fallida")
    }
    code.value = ""
    sendCode.value = false
}
const change2fa = async () => {
    try {
        if(f2a.value == true){
            const res = await axios.get("/dashboard/central-profile/security/2fa/get_qr")
            if (res.status == 200) {
                f2aModal.value = true
                qrCode.value = res.data.qr_code_url
                auth.authInfo.enable_f2a = true;
            }
            // console.log(res)
        }else{
            await axios.get("/dashboard/central-profile/security/2fa/disable")
        }
        
    } catch (e) {
        //console.log(e)
        f2aModal.value = false
        f2a.value = !f2a.value
        toastService.error("Ah ocurrido un error", "Grave error")
    }
}


const getUserData = async () => {
    try {
        //obtenemos la información del usuario logueado
        const response = await axios.get('/dashboard/central-profile/get');

        if (response.status == 200) {
            //cargamos la información antigua del usuario a los forms de la pagina
            form.value.dni = response.data.user.dni;
            form.value.name = response.data.user.name;
            form.value.username = response.data.user.username;
            form.value.phone = response.data.user.phone;
            form.value.country_code = response.data.user.country_code
            formLoaded.value = true;

            f2a.value = response.data.user.enable_f2a;
            auth.authInfo.enable_f2a = response.data.user.enable_f2a;

        }
        // console.log('form',form.value);
    } catch (error) {
        console.log(error);
        toastService.error('No se pudo obtener el contenido', 'Error');

    }
}

// Esquema de validación con Yup
const validationSchema = Yup.object().shape({
    name: Yup.string().required('El nombre del restaurante es obligatorio.'),
    dni: Yup.string().required('El DNI/NIF es obligatorio.'),
    phone: Yup.string().required('El teléfono es obligatorio.'),
    username: Yup.string().required('El Username debe ser válido.'),
    country_code: Yup.string().required('El País debe ser seleccionado.'),
});





// Función enviar el formulario
const sendForm = async () => {
    //desactivamos los inputs  mientras se envía la información
    formBeingSent.value = true
    // console.log('data a enviar',form.value);
    //Actualizamos la info del usuario
    try {
        const res = await axios.put('/dashboard/central-profile/update', form.value);
        if (res.status == 200 || res.status == 201) {
            toastService.success('Los datos se han Actualizado correctamente', 'Proceso en cola');
            //re direccionamos al home
            window.location.href = '/#/dashboard';

        } else {
            toastService.error('Ah ocurrido un error al Actualizar los datos', 'Error');
        }
    } catch (e) {
        console.log(e)
    }

    formBeingSent.value = false
};

// Validar el paso actual
const validateStep = async () => {
    try {
        errors.value = {}; // Limpiar errores previos

        // Campos a validar según el paso
        const fieldsToValidate: any = ['name','username','dni','country_code','phone'];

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




onMounted(async ()=>{
    dashboardStore.isLoaded = true;
    // await getCountriesIso();
    await getUserData();
})
onUnmounted(()=>{
    dashboardStore.isLoaded = false;
})



</script>