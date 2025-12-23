<template>
    <LoadingComponent :props="loading" />
    <vee-form :validation-schema="logoSchema" @submit="saveForm">
        <div class="flex flex-col">
            <div class="flex py-2 gap-4 items-center">
                <!-- Logo de la compañía-->
                <div class="w-full sm:w-1/2">
                    <label for="logo" class="db-field-title required">
                        Logo de la compañía
                    </label>
                    <!-- Input para seleccionar la imagen -->
                    <input type="file" id="logo" @change="handleFileUpload" class="db-field-control" accept="image/*"
                        :class="{ 'invalid': !!fileError }" />
                    <small class="db-field-alert mt-1">{{ $t('label.image_512') }}</small>
                    <small class="text-red-600" v-if="fileError">{{ fileError }}</small>
                </div>

                <!-- Previsualización de la imagen -->
                <div v-if="imagePreview" class="mb-4">
                    <img :src="imagePreview" alt="Logo Preview"
                        class="max-w-xs object-contain h-40 border rounded-md p-2" />
                </div>
            </div>

            <!-- Botón -->
            <div class="w-full py-2">
                <button type="submit" class="db-btn bg-primary text-white">
                    <i class="lab lab-save"></i>
                    <span>{{ $t("button.save") }}</span>
                </button>
            </div>
        </div>
    </vee-form>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import { Form as VeeForm } from 'vee-validate';
import LoadingComponent from "../../components/LoadingComponent.vue";
import alertService from "../../../../services/alertService";
import { useCompanyStore } from "../../../../stores/company";
import { useGlobalStateStore } from "../../../../stores";
import { getImage, uploadImage } from '@/api/company';

// Definir el esquema de validación
const logoSchema = {};

// Variables reactivas
const loading = ref({
    isActive: false
});
const imageFile = ref<File | null>(null);
const imagePreview = ref<string>('');
const fileError = ref<string>('');
const companyStore = useCompanyStore();
const globalState = useGlobalStateStore();

const firstCharCompanyName = computed(() => {
    const name = (companyStore.currentCompany as { name?: string })?.name;
    return name?.charAt(0) || 'C';
});

// Generar una imagen por defecto
const generateDefaultImage = (initial: string): string => {
    const canvas = document.createElement('canvas');
    const context = canvas.getContext('2d');
    const size = 200;
    canvas.width = size;
    canvas.height = size;

    if (context) {
        // Fondo circular de color marrón
        context.fillStyle = '#800000'; // Marrón
        context.beginPath();
        context.arc(size / 2, size / 2, size / 2, 0, 2 * Math.PI);
        context.fill();

        // Texto (inicial en mayúscula y blanco)
        context.fillStyle = '#FFFFFF'; // Blanco
        context.font = 'bold 100px Arial';
        context.textAlign = 'center';
        context.textBaseline = 'middle';
        context.fillText(initial.toUpperCase(), size / 2, size / 2);
    }

    return canvas.toDataURL();
};


// Manejar la subida de archivos
const handleFileUpload = (event: Event) => {
    const target = event.target as HTMLInputElement;
    const file = target.files?.[0] || null;

    if (file) {
        if (!file.type.startsWith('image/')) {
            fileError.value = 'El archivo debe ser una imagen';
            imageFile.value = null;
            return;
        }

        if (file.size > 1000000) { // 1MB
            fileError.value = 'La imagen no debe superar 1MB';
            imageFile.value = null;
            return;
        }

        fileError.value = '';
        imageFile.value = file;
        imagePreview.value = URL.createObjectURL(file);
    }
};

// Guardar el formulario
const saveForm = async () => {
    if (!imageFile.value) {
        fileError.value = 'Debes seleccionar una imagen';
        return;
    }

    globalState.isLoading = true;
    loading.value.isActive = true;

    try {
        await uploadImage(imageFile.value);
        alertService.success('Logo guardado correctamente');
    } catch (error) {
        console.error('Error al guardar logo', error);
        alertService.error('No se pudo guardar el logo');
    } finally {
        loading.value.isActive = false;
        globalState.isLoading = false;
    }
};

// Cargar logo existente o generar uno por defecto
onMounted(async () => {
    globalState.isLoading = true;
    loading.value.isActive = true;
    try {
        await companyStore.company(); // Asegurar que tenemos los datos de la compañía
        const imgData = await getImage();

        if (imgData?.data?.cover) {
            imagePreview.value = imgData.data.cover;
        } else {
            imagePreview.value = generateDefaultImage(firstCharCompanyName.value);
        }
    } catch (error) {
        console.error('Error al cargar el logo de la compañía:', error);
        imagePreview.value = generateDefaultImage(firstCharCompanyName.value);
    } finally {
        loading.value.isActive = false;
        globalState.isLoading = false;
    }
});
</script>