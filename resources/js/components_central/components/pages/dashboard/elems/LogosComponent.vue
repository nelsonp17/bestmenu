<template>
    <h3 class="text-lg font-semibold mb-4">Logo Principal</h3>
    <div class="border rounded-lg p-5 shadow-sm">
        <div class="flex flex-col md:flex-row gap-6">
            <!-- Vista previa del logo actual -->
            <div class="flex-1 flex flex-col items-center justify-center border rounded-lg p-4 bg-gray-50">
                <div v-if="logoPreviewUrl" class="mb-4 flex flex-col items-center">
                    <img
                        :src="logoPreviewUrl"
                        alt="Vista previa del logo"
                        class="max-w-full max-h-48 object-contain mb-2"
                    />
                    <span class="text-sm text-gray-600 mt-2">Vista previa del logo</span>
                </div>
                <div v-else-if="logo?.image" class="mb-4 flex flex-col items-center">
                    <img
                        :src="logo.image"
                        alt="Logo principal"
                        class="max-w-full max-h-48 object-contain mb-2"
                    />
                    <span class="text-sm text-gray-600 mt-2">Logo actual</span>
                </div>
                <div v-else class="flex flex-col items-center justify-center h-48 w-full">
                    <span class="pi pi-image text-6xl text-gray-300 mb-2"></span>
                    <span class="text-gray-500">No hay logo cargado</span>
                </div>
            </div>

            <!-- Formulario de carga y configuración -->
            <div class="flex-1">
                <h4 class="font-medium text-base mb-4">Gestión del Logo</h4>

                <div class="flex flex-col gap-4">
                    <!-- Selector de archivo -->
                    <div class="flex flex-col gap-2">
                        <label class="font-medium">Subir nuevo logo</label>
                        <div class="flex items-center gap-2">
                            <input
                                type="file"
                                @change="handleLogoChange"
                                accept=".webp"
                                class="hidden"
                                ref="logoInput"
                            />
                            <Button
                                @click="logoInput?.click()"
                                icon="pi pi-upload"
                                label="Seleccionar archivo"
                                outlined
                                class="w-full md:w-auto"
                            />
                            <span v-if="newLogo" class="text-sm text-gray-600 truncate flex-1">
                                {{ newLogo.name }}
                            </span>
                        </div>
                        <small class="text-gray-500">Solo se acepta formato WebP (.webp)</small>
                    </div>

                    <!-- Recomendaciones -->
                    <div class="p-3 bg-blue-50 border border-blue-200 rounded-lg">
                        <h5 class="text-sm font-medium text-blue-800 mb-2">Recomendaciones</h5>
                        <ul class="text-xs text-blue-700 list-disc pl-4 space-y-1">
                            <li>Utilice una imagen WebP con fondo transparente</li>
                            <li>Tamaño recomendado: 160x24 píxeles o proporcional</li>
                            <li>Resolución óptima para visualización en pantallas de alta definición</li>
                            <li>Tamaño máximo: 1MB</li>
                        </ul>
                    </div>

                    <!-- Botones de acción -->
                    <div class="flex flex-wrap gap-2 mt-2">
                        <Button
                            label="Guardar cambios"
                            icon="pi pi-check"
                            :disabled="!newLogo"
                            class="w-full md:w-auto"
                            @click="saveLogo"
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>


<script setup lang="ts">
import { ref, onMounted } from 'vue';
import Button from 'primevue/button';
import axios from 'axios';
import { useToastService } from '@/components_central/services/useToastService';

const toastService = useToastService();

// Estado para el logo actual y el nuevo
const logo = ref<{ name: string, image: string } | null>({
    name: 'Logo Principal',
    image: ''
});

const newLogo = ref<File | null>(null);
const logoPreviewUrl = ref<string | null>(null);
const logoInput = ref<HTMLInputElement | null>(null);

// Manejador para la carga de un nuevo logo
const handleLogoChange = (event: Event) => {
    const file = (event.target as HTMLInputElement).files?.[0] || null;
    if (file) {
        // Validar que el archivo sea .webp
        if (file.type !== 'image/webp') {
            alert('Solo se permite subir archivos WebP (.webp)');
            (event.target as HTMLInputElement).value = '';
            return;
        }

        newLogo.value = file;

        // Generar vista previa
        if (logoPreviewUrl.value) {
            URL.revokeObjectURL(logoPreviewUrl.value);
        }
        logoPreviewUrl.value = URL.createObjectURL(file);
    } else {
        newLogo.value = null;
        if (logoPreviewUrl.value) {
            URL.revokeObjectURL(logoPreviewUrl.value);
            logoPreviewUrl.value = null;
        }
    }
};

const loadLogo = async () => {
    console.log('loadLogo');

    try {
        const res = await axios.get('/frontend/setting/theme/logo');
        logo.value!.image = res.data.data.logo_url;
        // Establecer la vista previa al logo actual al cargar
        logoPreviewUrl.value = logo.value!.image;
    } catch (error) {
        console.error('Error al cargar el logo:', error);
    }
};

const saveLogo = async () => {
    try {
        toastService.info('Guardando logo...');

        const formData = new FormData();
        if (newLogo.value) {
            formData.append('logo', newLogo.value);
        }
        // Este endpoint de backend maneja tanto la creación (si no existe) como la actualización (si ya existe) del logo
        await axios.post('/frontend/setting/theme/logo', formData, {
            headers: {
                'Content-Type': 'multipart/form-data'
            }
        });

        toastService.success('Logo guardado correctamente');

        // Limpiar la vista previa después de guardar
        if (logoPreviewUrl.value && logoPreviewUrl.value.startsWith('blob:')) {
            URL.revokeObjectURL(logoPreviewUrl.value);
        }

        newLogo.value = null; // Limpiar el archivo seleccionado también

        // Volver a cargar el logo actual para reflejar el cambio
        // loadLogo();

    } catch (error) {
        toastService.error(`Error al guardar el logo. ${error}`);
    }
};

onMounted(() => {
    loadLogo();
});
</script>
