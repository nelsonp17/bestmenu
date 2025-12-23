<template>
    <div class="p-4 sm:p-6 lg:p-8" v-tooltip>
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-2xl font-bold leading-6 text-gray-900">Mobile App Versions</h1>
                <p class="mt-2 text-sm text-gray-700">A list of all the mobile application versions for POS and Customer apps.</p>
            </div>
            <div class="mt-4 sm:ml-16 sm:mt-0 sm:flex-none">
                <Button label="Add App" class="mr-2" icon="pi pi-plus" @click="showAddAppModal = true" />
                <Button label="Add New Version" icon="pi pi-plus" @click="showAddVersionModal = true" />
            </div>
        </div>

        <div class="flex justify-between items-center mt-4">
            <div></div>
            <div class="flex items-center">
                <span class="mr-2">Rows per page:</span>
                <Dropdown v-model="rowsPerPage" :options="rowsPerPageOptions" @change="onRowsPerPageChange" />
            </div>
        </div>

        <div class="overflow-x-auto text-sm">
            <DataTable :value="versions" :loading="loading" class="mt-8"
                       paginator :rows="rowsPerPage" :totalRecords="totalRecords" lazy @page="onPageChange">
                <Column header="App Name" sortable field="app.name">
                    <template #body="{ data }">
                        {{ data.app.name }}
                    </template>
                </Column>
                <Column field="platform" header="Platform" sortable></Column>
                <Column field="version_name" header="Version Name" sortable></Column>
                <Column field="version_code" header="Version Code" sortable></Column>
                <Column field="release_date" header="Release Date" sortable>
                    <template #body="{ data }">
                        {{ moment(data.release_date).format('MMMM D YYYY, h:mm a') }}
                    </template>
                </Column>
                <Column field="force_update" header="Force Update">
                    <template #body="{ data }">
                        <Tag :value="data.force_update ? 'Yes' : 'No'" :severity="data.force_update ? 'danger' : 'success'" />
                    </template>
                </Column>
                <Column header="Actions" class="w-40">
                    <template #body="{ data }">
                        <div class="flex space-x-2">
                            <Button 
                                icon="pi pi-download" 
                                class="p-button-rounded p-button-success" 
                                @click="downloadVersion(data)"
                                :loading="downloadingVersion === data.id"
                                v-tooltip.top="'Descargar aplicación'"
                            />
                            <Button 
                                icon="pi pi-trash" 
                                class="p-button-rounded p-button-danger" 
                                @click="confirmDeleteVersion(data)"
                                v-tooltip.top="'Eliminar versión'"
                            />
                        </div>
                    </template>
                </Column>
            </DataTable>
        </div>

        <!-- Add/Edit Version Modal -->
        <Dialog v-model:visible="showAddVersionModal" header="Agregar Nueva Versión" :modal="true" class="p-fluid w-11/12 max-w-2xl">
            <div class="bg-gradient-to-br from-green-50 to-emerald-50 p-6 rounded-lg border border-green-100">
                <div class="flex items-center mb-6">
                    <div class="bg-green-100 p-3 rounded-full mr-4">
                        <i class="pi pi-code text-green-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Crear Nueva Versión</h3>
                        <p class="text-sm text-gray-600">Agregar una nueva versión para una aplicación móvil existente</p>
                    </div>
                </div>
                
                <div class="space-y-6">
                    <div class="field">
                        <label for="appSelect" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="pi pi-mobile mr-2 text-green-500"></i>
                            Aplicación
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <Dropdown 
                                id="appSelect" 
                                v-model="newVersion.app_id" 
                                :options="apps" 
                                optionLabel="name" 
                                optionValue="id"
                                placeholder="Selecciona una aplicación"
                                class="w-full"
                                required
                            />
                        </div>
                        <small class="text-gray-500 mt-1 block">Selecciona la aplicación para la cual crearás la versión</small>
                    </div>
                    
                    <div class="field">
                        <label for="platform" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="pi pi-tablet mr-2 text-green-500"></i>
                            Plataforma
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <Dropdown 
                                id="platform" 
                                v-model="newVersion.platform" 
                                :options="platformOptions" 
                                optionLabel="label"
                                optionValue="value"
                                placeholder="Selecciona la plataforma"
                                class="w-full"
                                required
                            />
                        </div>
                        <small class="text-gray-500 mt-1 block">Plataforma de la aplicación (iOS, Android, etc.)</small>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="field">
                            <label for="versionName" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="pi pi-tag mr-2 text-green-500"></i>
                                Nombre de Versión
                                <span class="text-red-500 ml-1">*</span>
                            </label>
                            <div class="relative">
                                <InputText 
                                    id="versionName" 
                                    v-model.trim="newVersion.version_name" 
                                    required 
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200"
                                    placeholder="Ej: 1.0.0, 2.1.3"
                                />
                            </div>
                            <small class="text-gray-500 mt-1 block">Versión semántica (ej: 1.0.0)</small>
                        </div>
                        
                        <div class="field">
                            <label for="versionCode" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="pi pi-hashtag mr-2 text-green-500"></i>
                                Código de Versión
                                <span class="text-red-500 ml-1">*</span>
                            </label>
                            <div class="relative">
                                <InputText 
                                    id="versionCode" 
                                    v-model.trim="newVersion.version_code" 
                                    required 
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200"
                                    placeholder="Ej: 100, 201"
                                />
                            </div>
                            <small class="text-gray-500 mt-1 block">Número entero para control interno</small>
                        </div>
                    </div>
                    
                    <div class="field">
                        <label for="releaseDate" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="pi pi-calendar mr-2 text-green-500"></i>
                            Fecha de Lanzamiento
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <Calendar 
                                id="releaseDate" 
                                v-model="newVersion.release_date" 
                                dateFormat="dd/mm/yy"
                                showTime
                                hourFormat="24"
                                class="w-full"
                                required
                            />
                        </div>
                        <small class="text-gray-500 mt-1 block">Fecha y hora del lanzamiento de la versión</small>
                    </div>
                    
                    <div class="field">
                        <label for="releaseNotes" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="pi pi-file-edit mr-2 text-green-500"></i>
                            Notas de Lanzamiento
                        </label>
                        <div class="relative">
                            <Textarea 
                                id="releaseNotes" 
                                v-model="newVersion.release_notes" 
                                rows="4" 
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200 resize-none"
                                placeholder="Describe las nuevas características, correcciones de errores y mejoras en esta versión..."
                            />
                        </div>
                        <small class="text-gray-500 mt-1 block">Opcional: Detalles sobre los cambios en esta versión</small>
                    </div>
                    
                    <!-- Campo dinámico para archivo o enlace según plataforma -->
                    <div class="field">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="pi pi-download mr-2 text-green-500"></i>
                            {{ getFileFieldLabel() }}
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        
                        <!-- Para Web: Campo de enlace -->
                        <div v-if="newVersion.platform === 'web'" class="relative">
                                                            <InputText 
                                    v-model="newVersion.store_url" 
                                    required 
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200"
                                    placeholder="https://ejemplo.com/app o https://play.google.com/store/apps/details?id=..."
                                />
                            <small class="text-gray-500 mt-1 block">URL de descarga o enlace a la tienda de aplicaciones</small>
                        </div>
                        
                        <!-- Para iOS: Opción de archivo IPA o enlace a App Store -->
                        <div v-else-if="newVersion.platform === 'ios'" class="relative">
                            <div class="mb-4">
                                <div class="flex space-x-4 mb-3">
                                    <div class="flex items-center">
                                        <RadioButton 
                                            v-model="newVersion.ios_download_type" 
                                            value="file" 
                                            inputId="ios_file" 
                                            name="ios_download_type"
                                        />
                                        <label for="ios_file" class="ml-2 text-sm font-medium text-gray-700">
                                            <i class="pi pi-upload mr-1 text-blue-500"></i>
                                            Subir archivo IPA
                                        </label>
                                    </div>
                                    <div class="flex items-center">
                                        <RadioButton 
                                            v-model="newVersion.ios_download_type" 
                                            value="store" 
                                            inputId="ios_store" 
                                            name="ios_download_type"
                                        />
                                        <label for="ios_store" class="ml-2 text-sm font-medium text-gray-700">
                                            <i class="pi pi-link mr-1 text-green-500"></i>
                                            Enlace a App Store
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Opción de archivo IPA -->
                            <div v-if="newVersion.ios_download_type === 'file'" class="space-y-3">
                                <div class="flex items-center space-x-3">
                                    <FileUpload 
                                        v-model="newVersion.app_file"
                                        :multiple="false"
                                        accept=".ipa"
                                        :maxFileSize="500000000"
                                        chooseLabel="Seleccionar archivo IPA"
                                        cancelLabel="Cancelar"
                                        class="flex-1"
                                        @select="onFileSelect"
                                    />
                                    <div v-if="newVersion.app_file" class="text-sm text-green-600">
                                        <i class="pi pi-check-circle mr-1"></i>
                                        Archivo IPA seleccionado
                                    </div>
                                </div>
                                <small class="text-gray-500 block">Formatos soportados: .ipa (máx. 500MB)</small>
                            </div>
                            
                            <!-- Opción de enlace a App Store -->
                            <div v-else-if="newVersion.ios_download_type === 'store'" class="space-y-3">
                                <InputText 
                                    v-model="newVersion.store_url" 
                                    required 
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200"
                                    placeholder="https://apps.apple.com/app/id123456789"
                                />
                                <small class="text-gray-500 block">Enlace directo a la App Store</small>
                            </div>
                        </div>
                        
                        <!-- Para Android: Opción de archivo APK o enlace a Google Play -->
                        <div v-else-if="newVersion.platform === 'android'" class="relative">
                            <div class="mb-4">
                                <div class="flex space-x-4 mb-3">
                                    <div class="flex items-center">
                                        <RadioButton 
                                            v-model="newVersion.android_download_type" 
                                            value="file" 
                                            inputId="android_file" 
                                            name="android_download_type"
                                        />
                                        <label for="android_file" class="ml-2 text-sm font-medium text-gray-700">
                                            <i class="pi pi-upload mr-1 text-blue-500"></i>
                                            Subir archivo APK
                                        </label>
                                    </div>
                                    <div class="flex items-center">
                                        <RadioButton 
                                            v-model="newVersion.android_download_type" 
                                            value="store" 
                                            inputId="android_store" 
                                            name="android_download_type"
                                        />
                                        <label for="android_store" class="ml-2 text-sm font-medium text-gray-700">
                                            <i class="pi pi-link mr-1 text-green-500"></i>
                                            Enlace a Google Play
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Opción de archivo APK -->
                            <div v-if="newVersion.android_download_type === 'file'" class="space-y-3">
                                <div class="flex items-center space-x-3">
                                    <FileUpload 
                                        v-model="newVersion.app_file"
                                        :multiple="false"
                                        accept=".apk"
                                        :maxFileSize="500000000"
                                        chooseLabel="Seleccionar archivo APK"
                                        cancelLabel="Cancelar"
                                        class="flex-1"
                                        @select="onFileSelect"
                                    />
                                    <div v-if="newVersion.app_file" class="text-sm text-green-600">
                                        <i class="pi pi-check-circle mr-1"></i>
                                        Archivo APK seleccionado
                                    </div>
                                </div>
                                <small class="text-gray-500 block">Formatos soportados: .apk (máx. 500MB)</small>
                            </div>
                            
                            <!-- Opción de enlace a Google Play -->
                            <div v-else-if="newVersion.android_download_type === 'store'" class="space-y-3">
                                <InputText 
                                    v-model="newVersion.store_url" 
                                    required 
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-200"
                                    placeholder="https://play.google.com/store/apps/details?id=com.ejemplo.app"
                                />
                                <small class="text-gray-500 block">Enlace directo a Google Play Store</small>
                            </div>
                        </div>
                        
                        
                        <!-- Para Linux: Subida de archivo -->
                        <div v-else-if="newVersion.platform === 'linux'" class="relative">
                            <div class="flex items-center space-x-3">
                                <FileUpload 
                                    v-model="newVersion.app_file"
                                    :multiple="false"
                                    accept=".deb,.rpm,.AppImage,.tar.gz,.zip"
                                    :maxFileSize="500000000"
                                    chooseLabel="Seleccionar Archivo"
                                    cancelLabel="Cancelar"
                                    class="flex-1"
                                    @select="onFileSelect"
                                />
                                <div v-if="newVersion.app_file" class="text-sm text-green-600">
                                    <i class="pi pi-check-circle mr-1"></i>
                                    Archivo seleccionado
                                </div>
                            </div>
                            <small class="text-gray-500 mt-1 block">Formatos soportados: .deb, .rpm, .AppImage, .tar.gz, .zip (máx. 500MB)</small>
                        </div>
                        
                        <!-- Para macOS: Subida de archivo -->
                        <div v-else-if="newVersion.platform === 'macos'" class="relative">
                            <div class="flex items-center space-x-3">
                                <FileUpload 
                                    v-model="newVersion.app_file"
                                    :multiple="false"
                                    accept=".dmg,.pkg,.zip"
                                    :maxFileSize="500000000"
                                    chooseLabel="Seleccionar Archivo"
                                    cancelLabel="Cancelar"
                                    class="flex-1"
                                    @select="onFileSelect"
                                />
                                <div v-if="newVersion.app_file" class="text-sm text-green-600">
                                    <i class="pi pi-check-circle mr-1"></i>
                                    Archivo seleccionado
                                </div>
                            </div>
                            <small class="text-gray-500 mt-1 block">Formatos soportados: .dmg, .pkg, .zip (máx. 500MB)</small>
                        </div>
                        
                        <!-- Para Windows: Subida de archivo -->
                        <div v-else-if="newVersion.platform === 'windows'" class="relative">
                            <div class="flex items-center space-x-3">
                                <FileUpload 
                                    v-model="newVersion.app_file"
                                    :multiple="false"
                                    accept=".exe,.msi,.zip"
                                    :maxFileSize="500000000"
                                    chooseLabel="Seleccionar Archivo"
                                    cancelLabel="Cancelar"
                                    class="flex-1"
                                    @select="onFileSelect"
                                />
                                <div v-if="newVersion.app_file" class="text-sm text-green-600">
                                    <i class="pi pi-check-circle mr-1"></i>
                                    Archivo seleccionado
                                </div>
                            </div>
                            <small class="text-gray-500 mt-1 block">Formatos soportados: .exe, .msi, .zip (máx. 500MB)</small>
                        </div>
                        
                        <!-- Mensaje cuando no hay plataforma seleccionada -->
                        <div v-else class="text-gray-400 italic">
                            Selecciona una plataforma para ver las opciones de descarga
                        </div>
                    </div>
                    
                    <div class="field">
                        <div class="flex items-center">
                            <Checkbox 
                                id="forceUpdate" 
                                v-model="newVersion.force_update" 
                                :binary="true"
                                class="mr-3"
                            />
                            <label for="forceUpdate" class="block text-sm font-medium text-gray-700">
                                <i class="pi pi-exclamation-triangle mr-2 text-orange-500"></i>
                                Forzar Actualización
                            </label>
                        </div>
                        <small class="text-gray-500 mt-1 block">Si está marcado, los usuarios deberán actualizar obligatoriamente</small>
                    </div>
                </div>
            </div>
            
            <template #footer>
                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                    <Button 
                        label="Cancelar" 
                        icon="pi pi-times" 
                        class="p-button-outlined p-button-secondary" 
                        @click="() => { showAddVersionModal = false; resetVersionForm(); }"
                    />
                    <Button 
                        label="Crear Versión" 
                        icon="pi pi-check" 
                        class="bg-gradient-to-r from-green-600 to-emerald-600 border-0 hover:from-green-700 hover:to-emerald-700"
                        @click="saveNewVersion"
                        :loading="savingVersion"
                    />
                </div>
            </template>
        </Dialog>

        <!-- Add App Modal -->
        <Dialog v-model:visible="showAddAppModal" header="Add New App" :modal="true" class="p-fluid w-11/12 max-w-2xl">
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-6 rounded-lg border border-blue-100">
                <div class="flex items-center mb-6">
                    <div class="bg-blue-100 p-3 rounded-full mr-4">
                        <i class="pi pi-mobile text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Create New Mobile App</h3>
                        <p class="text-sm text-gray-600">Add a new mobile application to your version management system</p>
                    </div>
                </div>
                
                <div class="space-y-6">
                    <div class="field">
                        <label for="appName" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="pi pi-tag mr-2 text-blue-500"></i>
                            App Name
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <InputText 
                                id="appName" 
                                v-model.trim="newAppName" 
                                required 
                                autofocus 
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                                placeholder="Enter app name (e.g., POS App, Customer App)"
                            />
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="pi pi-mobile text-gray-400"></i>
                            </div>
                        </div>
                        <small class="text-gray-500 mt-1 block">This will be the display name for your mobile application</small>
                    </div>
                    
                    <div class="field">
                        <label for="appDescription" class="block text-sm font-medium text-gray-700 mb-2">
                            <i class="pi pi-file-edit mr-2 text-blue-500"></i>
                            Description
                        </label>
                        <div class="relative">
                            <Textarea 
                                id="appDescription" 
                                v-model="newAppDescription" 
                                rows="4" 
                                class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200 resize-none"
                                placeholder="Describe the purpose and features of this mobile app..."
                            />
                        </div>
                        <small class="text-gray-500 mt-1 block">Optional: Provide a detailed description of the app's functionality</small>
                    </div>
                </div>
            </div>
            
            <template #footer>
                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                    <Button 
                        label="Cancel" 
                        icon="pi pi-times" 
                        class="p-button-outlined p-button-secondary" 
                        @click="showAddAppModal = false"
                    />
                    <Button 
                        label="Create App" 
                        icon="pi pi-check" 
                        class="bg-gradient-to-r from-blue-600 to-indigo-600 border-0 hover:from-blue-700 hover:to-indigo-700"
                        @click="saveNewApp"
                        :loading="savingApp"
                    />
                </div>
            </template>
        </Dialog>

        <!-- Delete Confirmation -->
        <ConfirmDialog></ConfirmDialog>
    </div>
</template>

<script setup lang="ts">
import { ref, onMounted, watch } from 'vue';
import DataTable from 'primevue/datatable';
import Column from 'primevue/column';
import Button from 'primevue/button';
import Tag from 'primevue/tag';
import Dialog from 'primevue/dialog';
import ConfirmDialog from 'primevue/confirmdialog';
import Dropdown from 'primevue/dropdown';
import InputText from 'primevue/inputtext';
import Textarea from 'primevue/textarea';
import Calendar from 'primevue/calendar';
import Checkbox from 'primevue/checkbox';
import { useConfirm } from "primevue/useconfirm";
import axios from 'axios';
import {useDashboardStore} from '@/stores/central/dashboard';
import { useToast } from "primevue/usetoast";
import moment from 'moment';
import FileUpload from 'primevue/fileupload';
import RadioButton from 'primevue/radiobutton';
import Tooltip from 'primevue/tooltip';

const confirm = useConfirm();
const toast = useToast();

const versions = ref([]);
const loading = ref(true);
const showAddVersionModal = ref(false);
const showAddAppModal = ref(false);
const newAppName = ref('');
const newAppDescription = ref('');
const savingApp = ref(false);
const dashboardStore = useDashboardStore();

// Variables para el formulario de versiones
const apps = ref([]);
const savingVersion = ref(false);
const downloadingVersion = ref(null);
const newVersion = ref({
    app_id: null,
    platform: null,
    version_name: '',
    version_code: '',
    release_date: null,
    release_notes: '',
    force_update: false,
    store_url: '', // Changed from download_url to store_url
    app_file: null, // Added for file upload
    ios_download_type: 'store', // Added for iOS download type
    android_download_type: 'store' // Added for Android download type
});

// Opciones para el dropdown de plataformas
const platformOptions = ref([
    { label: 'iOS', value: 'ios' },
    { label: 'Android', value: 'android' },
    { label: 'Web', value: 'web' },
    { label: 'Windows', value: 'windows' },
    { label: 'Linux', value: 'linux' },
    { label: 'macOS', value: 'macos' },
]);

// Pagination state
const totalRecords = ref(0);
const currentPage = ref(1);
const rowsPerPage = ref(15);
const rowsPerPageOptions = ref([15, 30, 50, 100]);

const fetchVersions = async (page: number) => {
    loading.value = true;
    try {
        const response = await axios.get(`/dashboard/mobile-versions?page=${page}&per_page=${rowsPerPage.value}`);
        versions.value = response.data.data;
        totalRecords.value = response.data.total;
        currentPage.value = response.data.current_page;
    } catch (error) {
        console.error('Error fetching versions:', error);
        toast.add({ severity: 'error', summary: 'Error', detail: 'Failed to fetch versions', life: 3000 });
    } finally {
        loading.value = false;
        dashboardStore.isLoaded = true;
    }
};

const fetchApps = async () => {
    try {
        const response = await axios.get('/dashboard/app/get_list');
        console.log(response.data);
        apps.value = response.data;
    } catch (error) {
        console.error('Error fetching apps:', error);
        toast.add({ severity: 'error', summary: 'Error', detail: 'Failed to fetch apps', life: 3000 });
    }
};

const onPageChange = (event: any) => {
    const newPage = event.page + 1;
    if (newPage !== currentPage.value) {
        fetchVersions(newPage);
    }
};

const onRowsPerPageChange = () => {
    fetchVersions(1);
};

onMounted(() => {
    fetchVersions(currentPage.value);
    fetchApps();
});

const saveNewApp = async () => {
    if (!newAppName.value) {
        toast.add({ severity: 'error', summary: 'Error', detail: 'App name is required', life: 3000 });
        return;
    }

    savingApp.value = true;
    try {
        // Assuming an endpoint to create an app, adjust if necessary
        await axios.post('/dashboard/app/new_app', {
            name: newAppName.value,
            description: newAppDescription.value
        });
        toast.add({ severity: 'success', summary: 'Success', detail: 'App created successfully', life: 3000 });
        showAddAppModal.value = false;
        newAppName.value = '';
        newAppDescription.value = '';
        // Optionally, refresh something if needed
    } catch (error) {
        console.error('Error creating app:', error);
        toast.add({ severity: 'error', summary: 'Error', detail: 'Failed to create app', life: 3000 });
    } finally {
        savingApp.value = false;
    }
};

const saveNewVersion = async () => {
    // Validación básica de campos requeridos
    if (!newVersion.value.app_id || !newVersion.value.platform || !newVersion.value.version_name || !newVersion.value.version_code || !newVersion.value.release_date) {
        toast.add({ severity: 'error', summary: 'Error', detail: 'Todos los campos son requeridos', life: 3000 });
        return;
    }

    // Validación específica según plataforma
    const platform = newVersion.value.platform;
    if (platform === 'web') {
        if (!newVersion.value.store_url) {
            toast.add({ severity: 'error', summary: 'Error', detail: 'El enlace de descarga es requerido para esta plataforma', life: 3000 });
            return;
        }
    } else if (platform === 'ios') {
        if (newVersion.value.ios_download_type === 'file' && !newVersion.value.app_file) {
            toast.add({ severity: 'error', summary: 'Error', detail: 'El archivo IPA es requerido cuando se selecciona subir archivo', life: 3000 });
            return;
        } else if (newVersion.value.ios_download_type === 'store' && !newVersion.value.store_url) {
            toast.add({ severity: 'error', summary: 'Error', detail: 'El enlace a App Store es requerido cuando se selecciona enlace a tienda', life: 3000 });
            return;
        }
    } else if (platform === 'android') {
        if (newVersion.value.android_download_type === 'file' && !newVersion.value.app_file) {
            toast.add({ severity: 'error', summary: 'Error', detail: 'El archivo APK es requerido cuando se selecciona subir archivo', life: 3000 });
            return;
        } else if (newVersion.value.android_download_type === 'store' && !newVersion.value.store_url) {
            toast.add({ severity: 'error', summary: 'Error', detail: 'El enlace a Google Play es requerido cuando se selecciona enlace a tienda', life: 3000 });
            return;
        }
    } else if (['linux', 'macos', 'windows'].includes(platform)) {
        if (!newVersion.value.app_file) {
            toast.add({ severity: 'error', summary: 'Error', detail: 'El archivo de la aplicación es requerido para esta plataforma', life: 3000 });
            return;
        }
    }

    savingVersion.value = true;
    try {
        // Crear FormData si hay archivo
        let dataToSend;
        const releaseDate = moment(newVersion.value.release_date).toISOString();
        
        if (newVersion.value.app_file) {
            dataToSend = new FormData();
            dataToSend.append('app_id', newVersion.value.app_id);
            dataToSend.append('platform', newVersion.value.platform);
            dataToSend.append('version_name', newVersion.value.version_name);
            dataToSend.append('version_code', newVersion.value.version_code);
            dataToSend.append('release_date', releaseDate);
            dataToSend.append('release_notes', newVersion.value.release_notes || '');
            dataToSend.append('force_update', newVersion.value.force_update);
            dataToSend.append('store_url', newVersion.value.app_file);
        } else {
            dataToSend = {
                app_id: newVersion.value.app_id,
                platform: newVersion.value.platform,
                version_name: newVersion.value.version_name,
                version_code: newVersion.value.version_code,
                release_date: releaseDate,
                release_notes: newVersion.value.release_notes,
                force_update: newVersion.value.force_update || false,
                store_url: newVersion.value.store_url
            };
        }

        await axios.post('/dashboard/mobile-versions', dataToSend, {
            headers: newVersion.value.app_file ? { 'Content-Type': 'multipart/form-data' } : { 'Content-Type': 'application/json' }
        });
        
        toast.add({ severity: 'success', summary: 'Éxito', detail: 'Versión creada exitosamente', life: 3000 });
        showAddVersionModal.value = false;
        resetVersionForm();
        fetchVersions(currentPage.value); // Refresh the table
    } catch (error) {
        console.error('Error creating version:', error);
        toast.add({ severity: 'error', summary: 'Error', detail: 'Error al crear la versión', life: 3000 });
    } finally {
        savingVersion.value = false;
    }
};

const resetVersionForm = () => {
    newVersion.value = {
        app_id: null,
        platform: null,
        version_name: '',
        version_code: '',
        release_date: null,
        release_notes: '',
        force_update: false,
        store_url: '', // Reset store_url
        app_file: null, // Reset file upload
        ios_download_type: 'store', // Reset iOS download type
        android_download_type: 'store' // Reset Android download type
    };
};

const deleteVersion = async (versionId: number) => {
    try {
        await axios.delete(`/dashboard/mobile-versions/${versionId}`);
        toast.add({ severity: 'success', summary: 'Success', detail: 'Version deleted successfully', life: 3000 });

        if (versions.value.length === 1 && currentPage.value > 1) {
            await fetchVersions(currentPage.value - 1);
        } else {
            await fetchVersions(currentPage.value);
        }
    } catch (error) {
        console.error('Error deleting version:', error);
        toast.add({ severity: 'error', summary: 'Error', detail: 'Failed to delete version', life: 3000 });
    }
};

const confirmDeleteVersion = (version: any) => {
    confirm.require({
        message: `Are you sure you want to delete version "${version.version_name}" for ${version.app.name}?`,
        header: 'Delete Confirmation',
        icon: 'pi pi-info-circle',
        acceptClass: 'p-button-danger',
        accept: () => {
            deleteVersion(version.id);
        },
        reject: () => {
            toast.add({ severity: 'info', summary: 'Cancelled', detail: 'Delete operation cancelled', life: 3000 });
        }
    });
};

const downloadVersion = async (version: any) => {
    downloadingVersion.value = version.id;
    try {
        const response = await axios.get(`/dashboard/mobile-versions/download/${version.id}`, {
            responseType: 'blob'
        });
        
        // Verificar si la respuesta es JSON (redirección a URL)
        const contentType = response.headers['content-type'];
        if (contentType && contentType.includes('application/json')) {
            // Es una redirección a URL
            const reader = new FileReader();
            reader.onload = () => {
                try {
                    const data = JSON.parse(reader.result as string);
                    if (data.type === 'redirect') {
                        // Abrir URL en nueva pestaña
                        window.open(data.url, '_blank');
                    }
                } catch (e) {
                    console.error('Error parsing JSON response:', e);
                }
            };
            reader.readAsText(response.data);
        } else {
            // Es un archivo para descargar
            const url = window.URL.createObjectURL(new Blob([response.data]));
            const link = document.createElement('a');
            link.href = url;
            
            // Obtener el nombre del archivo del header Content-Disposition o usar un nombre por defecto
            const contentDisposition = response.headers['content-disposition'];
            let fileName = `${version.app.name}_${version.version_name}.${getFileExtension(version.platform)}`;
            
            if (contentDisposition) {
                const fileNameMatch = contentDisposition.match(/filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/);
                if (fileNameMatch && fileNameMatch[1]) {
                    fileName = fileNameMatch[1].replace(/['"]/g, '');
                }
            }
            
            link.setAttribute('download', fileName);
            document.body.appendChild(link);
            link.click();
            link.remove();
            window.URL.revokeObjectURL(url);
        }
    } catch (error) {
    } finally {
        downloadingVersion.value = null;
    }
};

const getFileExtension = (platform: string) => {
    switch (platform) {
        case 'android':
            return 'apk';
        case 'ios':
            return 'ipa';
        case 'windows':
            return 'exe';
        case 'macos':
            return 'dmg';
        case 'linux':
            return 'AppImage';
        default:
            return 'zip';
    }
};

const onFileSelect = (event: any) => {
    newVersion.value.app_file = event.files[0];
};

const clearDownloadFields = () => {
    newVersion.value.app_file = null;
    newVersion.value.store_url = '';
};

const getFileFieldLabel = () => {
    if (!newVersion.value.platform) {
        return 'Descarga de Aplicación';
    }
    switch (newVersion.value.platform) {
        case 'web':
            return 'Descarga de Aplicación (URL)';
        case 'ios':
            return 'Descarga de Aplicación (iOS)';
        case 'Android':
            return 'Descarga de Aplicación (Android)';
        case 'linux':
            return 'Descarga de Aplicación (Archivo)';
        case 'macos':
            return 'Descarga de Aplicación (Archivo)';
        case 'windows':
            return 'Descarga de Aplicación (Archivo)';
        default:
            return 'Descarga de Aplicación';
    }
};

// Watchers para limpiar campos cuando cambie el tipo de descarga
watch(() => newVersion.value.ios_download_type, () => {
    clearDownloadFields();
});

watch(() => newVersion.value.android_download_type, () => {
    clearDownloadFields();
});

// Directiva para tooltips
const vTooltip = Tooltip;
</script>
