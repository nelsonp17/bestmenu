<template>
    <div class="p-4">
        <h2 class="text-2xl font-semibold mb-4">Redes sociales</h2>
        <form @submit.prevent="submitForm" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="facebook" class="block text-sm font-medium text-gray-700">Facebook</label>
                    <InputText id="facebook" v-model="formData.facebook" :class="{ 'p-invalid': errors.facebook }" class="mt-1 w-full" />
                    <small class="p-error block" v-if="errors.facebook">{{ errors.facebook }}</small>
                </div>
                <div>
                    <label for="x" class="block text-sm font-medium text-gray-700">X (Twitter)</label>
                    <InputText id="x" v-model="formData.x" :class="{ 'p-invalid': errors.x }" class="mt-1 w-full" />
                    <small class="p-error block" v-if="errors.x">{{ errors.x }}</small>
                </div>
                <div>
                    <label for="youtube" class="block text-sm font-medium text-gray-700">YouTube</label>
                    <InputText id="youtube" v-model="formData.youtube" :class="{ 'p-invalid': errors.youtube }" class="mt-1 w-full" />
                    <small class="p-error block" v-if="errors.youtube">{{ errors.youtube }}</small>
                </div>
                <div>
                    <label for="instagram" class="block text-sm font-medium text-gray-700">Instagram</label>
                    <InputText id="instagram" v-model="formData.instagram" :class="{ 'p-invalid': errors.instagram }" class="mt-1 w-full" />
                    <small class="p-error block" v-if="errors.instagram">{{ errors.instagram }}</small>
                </div>
                <div>
                    <label for="linkedin" class="block text-sm font-medium text-gray-700">LinkedIn</label>
                    <InputText id="linkedin" v-model="formData.linkedin" :class="{ 'p-invalid': errors.linkedin }" class="mt-1 w-full" />
                    <small class="p-error block" v-if="errors.linkedin">{{ errors.linkedin }}</small>
                </div>
                <div>
                    <label for="tiktok" class="block text-sm font-medium text-gray-700">TikTok</label>
                    <InputText id="tiktok" v-model="formData.tiktok" :class="{ 'p-invalid': errors.tiktok }" class="mt-1 w-full" />
                    <small class="p-error block" v-if="errors.tiktok">{{ errors.tiktok }}</small>
                </div>
            </div>
            <Button label="Guardar" type="submit" class="w-full py-2" />
        </form>
    </div>
</template>

<script setup lang="ts">
import { onMounted, ref } from 'vue';
import { InputText, Button } from 'primevue';
import * as Yup from 'yup';
import { useToastService } from '@/components_central/services/useToastService';
import axios from 'axios';

const validationSchema = Yup.object().shape({
    facebook: Yup.string().url('Ingrese una URL válida para Facebook.'),
    x: Yup.string().url('Ingrese una URL válida para X (Twitter).'),
    youtube: Yup.string().url('Ingrese una URL válida para YouTube.'),
    instagram: Yup.string().url('Ingrese una URL válida para Instagram.'),
    linkedin: Yup.string().url('Ingrese una URL válida para LinkedIn.'),
    tiktok: Yup.string().url('Ingrese una URL válida para TikTok.'),
});

const formData = ref({
    facebook: '',
    x: '',
    youtube: '',
    instagram: '',
    linkedin: '',
    tiktok: '',
});

const errors = ref<Record<string, string>>({});
const toastService = useToastService();

const submitForm = async () => {
    try {
        await validationSchema.validate(formData.value, { abortEarly: false });

        const res = await axios.post('/admin/social_all', formData.value);

        if (res?.status === 200) {
            toastService.success('Datos actualizados correctamente');
        } else {
            toastService.error('Error processing response');
        }
    } catch (err: any) {
        const validationErrors: Record<string, string> = {};
        err.inner.forEach((error: { path: string | number; message: string }) => {
            validationErrors[error.path] = error.message;
        });
        errors.value = validationErrors;
    }
};

const getSocial = async () => {
    try {
        const res = await axios.get('/admin/social_media');
        if (res?.status === 200) {
            const listSocialMedia = res.data; // La respuesta ya es un array
            listSocialMedia.forEach((item: any) => {
                if (item.name && item.url) {
                    if (item.name in formData.value) {
                        formData.value[item.name as keyof typeof formData.value] = item.url; // Asigna dinámicamente según el nombre
                    }
                }
            });
        } else {
            toastService.error('Error processing response');
        }
    } catch (error) {
        toastService.error('Error fetching social data');
    }
};

onMounted(async () => {
    await getSocial();
});
</script>
