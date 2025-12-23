<template>
    <div class="p-4">
        <h2 class="text-2xl font-semibold mb-4">Agregar una página</h2>
        <form @submit.prevent="submitForm" class="space-y-4">
            <div class="grid grid-cols-1">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 required">Nombre</label>
                    <InputText id="title" v-model="formData.title" :class="{ 'p-invalid': errors.title }"
                        class="mt-1 w-full" />
                    <small class="p-error block" v-if="errors.title">{{ errors.title }}</small>
                </div>
            </div>
            <Button label="Guardar" type="submit" class="w-full py-2" />
        </form>
    </div>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { InputText, Button } from 'primevue';
import * as Yup from 'yup';
import { useToastService } from '@/components_central/services/useToastService';
import axios from 'axios';

const validationSchema = Yup.object().shape({
    title: Yup.string().min(3, "Debe tener un minimo de 3 caracteres").required('El nombre es requerido.'),
});


const formData = ref({
    id: 0,
    title: '',
    description: 'Descripción',
    status: 'Active',
});

const errors = ref<Record<string, string>>({});
const toastService = useToastService()
const emit = defineEmits(['success']);

const submitForm = async () => {
    try {
        await validationSchema.validate(formData.value, { abortEarly: false });
        const res = await axios.post('/dashboard/page', formData.value);


        if (res.status === 200 || res.status === 201) {
            toastService.success('Datos actualizados correctamente','Éxito');
            emit('success');
        } else {
            toastService.error('Error processing response', 'Error');
        }

    } catch (err: any) {
        toastService.error('No se pudo crear la página', 'Error');
    }
};

</script>