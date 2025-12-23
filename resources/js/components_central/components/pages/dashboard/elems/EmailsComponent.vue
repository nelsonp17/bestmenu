<template>
    <div class="p-4">
        <h2 class="text-2xl font-semibold mb-4">Correos de contacto</h2>
        <form @submit.prevent="submitForm" class="space-y-4">
            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label for="support" class="block text-sm font-medium text-gray-700">Correo de soporte técnico</label>
                    <InputText id="support" v-model="formData.support" :class="{ 'p-invalid': errors.support }" class="mt-1 w-full" />
                    <small class="text-gray-500">Para soporte técnico y ayuda a los usuarios.</small>
                    <small class="p-error block" v-if="errors.support">{{ errors.support }}</small>
                </div>
                <div>
                    <label for="billing" class="block text-sm font-medium text-gray-700">Correo de administración de pago, devoluciones o facturación</label>
                    <InputText id="billing" v-model="formData.billing" :class="{ 'p-invalid': errors.billing }" class="mt-1 w-full" />
                    <small class="text-gray-500">Para consultas relacionadas con pagos, devoluciones o facturación.</small>
                    <small class="p-error block" v-if="errors.billing">{{ errors.billing }}</small>
                </div>
                <div>
                    <label for="sales" class="block text-sm font-medium text-gray-700">Correo de ventas</label>
                    <InputText id="sales" v-model="formData.sales" :class="{ 'p-invalid': errors.sales }" class="mt-1 w-full" />
                    <small class="text-gray-500">Para consultas comerciales y de ventas.</small>
                    <small class="p-error block" v-if="errors.sales">{{ errors.sales }}</small>
                </div>
            </div>
            <Button label="Guardar" type="submit" class="w-full py-2" />
        </form>
    </div>
</template>


<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { InputText, Button } from 'primevue';
import * as Yup from 'yup';
import { useToastService } from '@/components_central/services/useToastService';
import axios from 'axios';


const validationSchema = Yup.object().shape({
    support: Yup.string().email('Ingrese un correo electrónico válido para soporte.').required('El correo de soporte es requerido.'),
    billing: Yup.string().email('Ingrese un correo electrónico válido para facturación.').required('El correo de facturación es requerido.'),
    sales: Yup.string().email('Ingrese un correo electrónico válido para ventas.').required('El correo de ventas es requerido.'),
});

const formData = ref({
    support: '',
    billing: '',
    sales: '',
});

const errors = ref<Record<string, string>>({});
const toastService = useToastService();

const submitForm = async () => {
    try {
        await validationSchema.validate(formData.value, { abortEarly: false });

        await axios.post('/dashboard/customer_support/emails', formData.value);

        toastService.success('Correos actualizados correctamente');
        errors.value = {};

    } catch (err: any) {
        if (err.inner) {
            const validationErrors: Record<string, string> = {};
            err.inner.forEach((error: { path: string | number; message: string }) => {
                validationErrors[error.path] = error.message;
            });
            errors.value = validationErrors;
        } else {
            toastService.error('Error al guardar los correos: ' + err.message);
        }
    }
};

const getEmails = async () => {
    try {
        const res = await axios.get('/dashboard/customer_support/emails');
        if (res?.data) {
            formData.value.support = res.data.support || '';
            formData.value.billing = res.data.billing || '';
            formData.value.sales = res.data.sales || '';
            errors.value = {};
        }
    } catch (err: any) {
        toastService.error('Error al obtener los correos: ' + (err?.message || 'Error desconocido'));
    }
};

onMounted(async () => {
    await getEmails();
});
</script>