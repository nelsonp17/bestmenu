<script setup lang="ts">
// =======================
// Importaciones de librerías y componentes
// =======================
import { onMounted, ref } from "vue";
import DataTable from "primevue/datatable";
import Column from "primevue/column";
import Button from "primevue/button";
import Dialog from "primevue/dialog";
import ToggleButton from "primevue/togglebutton";
import InputText from "primevue/inputtext";
import Textarea from "primevue/textarea";
import * as Yup from "yup";
import { useToastService } from "@/components_central/services/useToastService";
import ConfirmDialog from "primevue/confirmdialog";
import { useConfirm } from "primevue/useconfirm";
import axios from "axios";

// =======================
// Variables reactivas (data)
// =======================
const showModal = ref(false); // Controla la visibilidad del modal
const errors = ref<Record<string, string>>({});
const toastService = useToastService();
const confirmService = useConfirm();

// Variable para el número de filas por página
const rows = ref(10);

// Definir interfaces para los tipos
interface KitchenType {
  id: string;
  name: string;
  status: boolean;
  image: any;
  thumb?: string;
  description?: string;
  fileName?: string;
  created_at?: string; // Añadimos created_at como opcional
}

// Lista de tipos de cocina
const kitchens = ref<KitchenType[]>([]);

// Nuevo tipo de cocina
const newKitchenType = ref<KitchenType>({
  id: "",
  name: "",
  status: true,
  image: null,
  description: "",
});

// Schema de validación con Yup
const validationSchema = Yup.object().shape({
  name: Yup.string().required("El nombre del tipo de cocina es requerido"),
  status: Yup.boolean(),
  image: Yup.mixed().when("$isEditing", {
    is: false,
    then: (schema) => schema.required("La imagen es requerida"),
    otherwise: (schema) => schema.notRequired(),
  }),
});

// Variable para controlar si estamos editando o añadiendo
const isEditing = ref(false);
const modalTitle = ref("Añadir tipo de cocina");

// Mostrar vista previa de la imagen seleccionada
const previewImage = ref<string | null>(null);

// Variables reactivas para el FileUpload
const fileUploadLabel = ref("Seleccionar imagen");
const fileUploadText = ref("No se ha seleccionado ninguna imagen");

// Referencia al input de archivo
const fileInput = ref<HTMLInputElement | null>(null);

// =======================
// Métodos y lógica de negocio
// =======================

// Abre el modal para añadir tipo de cocina
const openModal = () => {
  // Resetear errores al abrir el modal
  errors.value = {};

  // Resetear datos del formulario
  newKitchenType.value = {
    id: "",
    name: "",
    status: true,
    image: null,
    description: "",
    fileName: "",
  };

  // Resetear la vista previa de la imagen
  previewImage.value = null;

  // Resetear el texto del botón y el mensaje de archivo seleccionado
  fileUploadLabel.value = "Seleccionar imagen";
  fileUploadText.value = "No se ha seleccionado ninguna imagen";

  isEditing.value = false;
  modalTitle.value = "Añadir tipo de cocina";
  showModal.value = true;
};

// Editar tipo de cocina
const editKitchenType = (kitchenType: KitchenType) => {
  // Resetear errores
  errors.value = {};

  // Cargar datos del tipo de cocina seleccionado sin la imagen (para no enviarla si no cambia)
  newKitchenType.value = {
    ...kitchenType,
    image: null, // Importante: inicializamos image como null
  };

  // Si viene thumb del backend, mostrarlo en la vista previa
  if (kitchenType.thumb) {
    previewImage.value = kitchenType.thumb;
    fileUploadLabel.value = "Cambiar imagen";
    fileUploadText.value = "Imagen actual del tipo de cocina";
  } else {
    previewImage.value = null;
    fileUploadLabel.value = "Seleccionar imagen";
    fileUploadText.value = "No se ha seleccionado ninguna imagen";
  }

  // Indicar que estamos en modo edición
  isEditing.value = true;
  modalTitle.value = "Editar tipo de cocina";

  // Mostrar el modal
  showModal.value = true;
};

// Añade o actualiza un tipo de cocina en la lista
const addKitchenType = async () => {
  try {
    // Validar el formulario con Yup
    await validationSchema.validate(newKitchenType.value, {
      abortEarly: false,
      context: { isEditing: isEditing.value },
    });

    // Mostrar mensaje inmediato y cerrar el modal
    toastService.info(
      isEditing.value
        ? "Editando tipo de cocina..."
        : "Creando nuevo tipo de cocina...",
    );

    // Cerrar el modal inmediatamente para mejor UX
    showModal.value = false;

    // Preparar los datos a enviar
    const formData = new FormData();
    formData.append("name", newKitchenType.value.name);
    formData.append("status", newKitchenType.value.status ? "1" : "0");
    formData.append("description", newKitchenType.value.description || "");

    // Solo agrega la imagen si el usuario seleccionó una nueva
    if (
      newKitchenType.value.image &&
      typeof newKitchenType.value.image === "object"
    ) {
      formData.append("image", newKitchenType.value.image);
    }

    // Guardar una copia de los datos actuales antes de limpiar el formulario
    const kitchenTypeData = { ...newKitchenType.value };
    const currentPreviewImage = previewImage.value;

    // Limpiar el formulario inmediatamente para mejor UX
    newKitchenType.value = {
      id: "",
      name: "",
      status: true,
      image: null,
      description: "",
      fileName: "",
    };
    previewImage.value = null;

    try {
      let res;

      if (isEditing.value) {
        res = await axios.post(
          "frontend/setting/type-restaurant/" + kitchenTypeData.id,
          formData,
          { headers: { "Content-Type": "multipart/form-data" } },
        );

        // Actualizar la lista con los datos del backend
        const index = kitchens.value.findIndex(
          (c) => c.id === kitchenTypeData.id,
        );
        if (index !== -1) {
          // Preparar el objeto actualizado
          const updatedKitchen = {
            ...kitchenTypeData,
            image: null, // No guardar el archivo en el estado
          };

          // Si la respuesta del backend tiene datos completos, usarlos
          if (res.data && res.data.data) {
            // Si el backend envió un thumb, usarlo
            if (res.data.data.thumb) {
              updatedKitchen.thumb = res.data.data.thumb;
            }
            // Si no envió thumb pero tenemos uno en previewImage, mantenerlo
            else if (currentPreviewImage) {
              updatedKitchen.thumb = currentPreviewImage;
            }
          }
          // Si no hay respuesta del backend, mantener el thumb actual
          else if (currentPreviewImage) {
            updatedKitchen.thumb = currentPreviewImage;
          }

          // Actualizar en la lista
          kitchens.value[index] = updatedKitchen;

          // Reordenar la lista después de actualizar
          kitchens.value = [...kitchens.value].sort((a, b) => {
            // Verificar si ambos objetos tienen created_at
            const dateA = a.created_at ? new Date(a.created_at).getTime() : 0;
            const dateB = b.created_at ? new Date(b.created_at).getTime() : 0;
            return dateB - dateA; // Orden descendente (más recientes primero)
          });

          toastService.success("Tipo de cocina actualizado correctamente");
        }
      } else {
        // Caso de creación - siempre requerimos imagen
        res = await axios.post("frontend/setting/type-restaurant/", formData, {
          headers: { "Content-Type": "multipart/form-data" },
        });

        // Agregar el nuevo tipo de cocina a la lista con los datos del backend
        if (res.data && res.data.data) {
          // Insertamos al inicio para que aparezca como el más reciente
          kitchens.value.unshift(res.data.data);
          toastService.success("Tipo de cocina añadido correctamente");
        }
      }
    } catch (error: any) {
      // Verificar si hay error de nombre duplicado
      if (
        error.response &&
        error.response.data &&
        error.response.data.message === "The name has already been taken."
      ) {
        toastService.error(
          `El nombre "${kitchenTypeData.name}" ya está en uso. Por favor, elija otro nombre.`,
        );
        return;
      }

      // Mensaje de error genérico para otros casos
      toastService.error(
        isEditing.value ? "La actualización falló" : "El registro falló",
      );
      console.log(error);
    }

    // Resetear errores
    errors.value = {};
  } catch (err: any) {
    // Capturar y formatear errores de validación
    const validationErrors: Record<string, string> = {};
    err.inner.forEach(
      (error: { path: string | number; message: string; type: string }) => {
        if (!validationErrors[error.path] || error.type === "required") {
          validationErrors[error.path] = error.message;
        }
        errors.value = validationErrors;
      },
    );
  }
};

// Eliminar tipo de cocina con confirmación
const confirmDeleteKitchenType = (kitchenType: any) => {
  confirmService.require({
    message: `¿Está seguro que desea eliminar el tipo de cocina "${kitchenType.name}"?`,
    header: "Confirmación de eliminación",
    icon: "pi pi-exclamation-triangle",
    acceptClass: "p-button-danger",
    acceptLabel: "Sí, eliminar",
    rejectLabel: "No",
    accept: () => deleteKitchenType(kitchenType),
    reject: () => {
      // No hacer nada si rechaza
    },
  });
};

// Función para eliminar el tipo de cocina
const deleteKitchenType = async (kitchenType: any) => {
  try {
    const res = await axios.delete(
      "frontend/setting/type-restaurant/" + kitchenType.id,
    );
    console.log(res);
    // Encontrar el índice de la moneda a eliminar por ID para mayor precisión
    const index = kitchens.value.findIndex((t) => t.id === kitchenType.id);
    if (index !== -1) {
      // Eliminar el impuesto del array
      kitchens.value.splice(index, 1);

      // Mostrar mensaje de éxito
      toastService.success(
        `El tipo de cocina ${kitchenType.name} ha sido eliminado correctamente`,
      );
    }
  } catch (error) {
    toastService.error("El borrado fallo, intente de nuevo");
    console.log(error);
  }
};

// Función para activar el input de archivo al hacer clic en el botón
const triggerFileInput = () => {
  fileInput.value?.click();
};

// Función para manejar la selección de archivos
const handleFileSelect = (event: Event) => {
  const input = event.target as HTMLInputElement;
  const file = input.files?.[0];

  if (file) {
    // Comprobar tamaño máximo (1MB = 1000000 bytes)
    if (file.size > 1000000) {
      errors.value.image = "La imagen no debe superar 1MB";
      return;
    }

    // Comprobar que es una imagen
    if (!file.type.startsWith("image/")) {
      errors.value.image = "El archivo debe ser una imagen";
      return;
    }

    // Asignar el archivo al modelo
    newKitchenType.value.image = file;
    newKitchenType.value.fileName = file.name; // Guardar el nombre del archivo

    // Generar URL para vista previa
    previewImage.value = URL.createObjectURL(file);

    // Actualizar texto del botón
    fileUploadLabel.value = "Cambiar imagen";
    fileUploadText.value = file.name;

    // Limpiar error si existe
    errors.value.image = "";
  }
};

// Función para pedir los tipos de cocina y agregarlos a la lista
const getKitchens = async () => {
  try {
    // Realiza una solicitud GET a la API para obtener los tipos de cocina
    const res = await axios.get("frontend/setting/type-restaurant/");
    // Asigna los datos obtenidos de la API al array reactivo `kitchens`
    // Ordena los tipos de cocina por fecha de creación en orden descendente (más recientes primero)
    kitchens.value = [...res.data.data].sort((a, b) => {
      // Verificar si ambos objetos tienen created_at
      const dateA = a.created_at ? new Date(a.created_at).getTime() : 0;
      const dateB = b.created_at ? new Date(b.created_at).getTime() : 0;
      return dateB - dateA; // Orden descendente (más recientes primero)
    });
  } catch (error) {
    // Muestra un mensaje de error si la solicitud falla
    toastService.error("Error al obtener los tipos de cocina");
    console.log(error);
  }
};

onMounted(async () => {
  await getKitchens();
});
</script>

<template>
  <div>
    <!-- Componente de confirmación -->
    <ConfirmDialog />

    <!-- Encabezado y botón para abrir el modal -->
    <div class="mb-4 flex items-center justify-between">
      <h2 class="text-xl font-bold">Tipos de cocina</h2>
      <Button
        label="Añadir tipo de cocina"
        icon="pi pi-plus"
        severity="info"
        @click="openModal"
      />
    </div>

    <!-- Tabla de cocinas -->

    <DataTable
      :value="kitchens"
      responsiveLayout="scroll"
      :paginator="kitchens.length > 0"
      :rows="rows"
      :rowsPerPageOptions="[10, 20, 50]"
      class="p-datatable-sm"
      currentPageReportTemplate="Mostrando {first} a {last} de {totalRecords} tipos de cocina"
      paginatorTemplate="RowsPerPageDropdown FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport"
    >
      <Column field="name" header="Nombre"></Column>
      <Column field="image" header="Imagen">
        <template #body="slotProps">
          <div class="flex flex-col items-center gap-1">
            <img
              v-if="slotProps.data.image || slotProps.data.thumb"
              :src="slotProps.data.thumb || slotProps.data.image"
              alt="Imagen de tipo de cocina"
              class="h-10 w-10 rounded-md border border-gray-300 object-cover"
            />
            <span v-else class="text-center text-xs text-gray-400"
              >Sin imagen</span
            >
          </div>
        </template>
      </Column>
      <Column field="description" header="Descripción">
        <template #body="slotProps">
          <span v-if="slotProps.data.description">{{
            slotProps.data.description
          }}</span>
          <span v-else class="text-center text-xs text-gray-400"
            >Sin descripción</span
          >
        </template>
      </Column>
      <Column field="status" header="Estado">
        <template #body="slotProps">
          {{ slotProps.data.status ? "Activa" : "Inactiva" }}
        </template>
      </Column>
      <Column header="Opciones">
        <template #body="slotProps">
          <div class="flex gap-2">
            <Button
              icon="pi pi-pencil"
              class="p-button-rounded p-button-sm"
              severity="info"
              @click="editKitchenType(slotProps.data)"
            />
            <Button
              icon="pi pi-trash"
              class="p-button-rounded p-button-sm"
              severity="danger"
              @click="confirmDeleteKitchenType(slotProps.data)"
            />
          </div>
        </template>
      </Column>
      <template #empty>
        <div class="p-2 text-center text-sm text-gray-400">
          No hay tipos de cocina registrados
        </div>
      </template>
    </DataTable>

    <!-- Modal para añadir tipo de cocina -->
    <Dialog
      v-model:visible="showModal"
      :modal="true"
      :closable="true"
      :style="{ width: '400px' }"
    >
      <template #header>
        <h3 class="text-lg font-medium">{{ modalTitle }}</h3>
      </template>
      <form @submit.prevent="addKitchenType">
        <div class="flex flex-col gap-4">
          <!-- Nombre de la cocina  -->
          <div>
            <label
              for="name"
              class="required block text-sm font-medium text-gray-700"
              >Nombre</label
            >
            <InputText
              id="name"
              v-model="newKitchenType.name"
              :class="{ 'p-invalid': errors.name }"
              class="mt-1 w-full"
            />
            <small class="p-error block" v-if="errors.name">{{
              errors.name
            }}</small>
          </div>

          <!-- Estado activa o inactiva -->
          <div>
            <label
              for="status"
              class="required block text-sm font-medium text-gray-700"
            >
              Estado
            </label>
            <ToggleButton
              v-model="newKitchenType.status"
              onLabel="Activa"
              offLabel="Inactiva"
              class="mt-1"
            />
          </div>

          <!-- Imagen -->
          <div>
            <label
              for="image"
              class="required block text-sm font-medium text-gray-700"
              >Imagen</label
            >
            <div class="mt-1">
              <div class="custom-file-upload">
                <Button
                  :label="fileUploadLabel"
                  icon="pi pi-plus"
                  class="p-button-success w-full"
                  @click="triggerFileInput"
                />
                <input
                  type="file"
                  ref="fileInput"
                  accept="image/*"
                  style="display: none"
                  @change="handleFileSelect"
                />
              </div>
              <small class="p-error block" v-if="errors.image">{{
                errors.image
              }}</small>
            </div>

            <!-- Vista previa de la imagen -->
            <div
              v-if="previewImage || newKitchenType.image"
              class="mt-2 flex w-full flex-col items-center"
            >
              <img
                :src="previewImage || newKitchenType.image"
                alt="Vista previa"
                class="h-20 w-20 rounded-md border border-gray-300 object-cover"
              />
            </div>
          </div>

          <!-- Descripción -->
          <div>
            <label
              for="description"
              class="block text-sm font-medium text-gray-700"
              >Descripción</label
            >
            <Textarea
              id="description"
              v-model="newKitchenType.description"
              class="mt-1 w-full"
              :autoResize="false"
              style="resize: none"
              rows="3"
            />
          </div>
          <div class="flex justify-end gap-2">
            <Button
              label="Cancelar"
              severity="secondary"
              @click="showModal = false"
              type="button"
            />
            <Button
              :label="isEditing ? 'Actualizar' : 'Guardar'"
              severity="success"
              type="submit"
            />
          </div>
        </div>
      </form>
    </Dialog>
  </div>
</template>
