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
const taxRateInput = ref("");
const confirmService = useConfirm();

// Variable para el número de filas por página
const rows = ref(10);

interface Tax {
  id?: string;
  name: string;
  tax_rate: number;
  status: boolean;
  created_at?: string; // Añadimos created_at como opcional
}
const taxes = ref<Tax[]>([]);

const newTax = ref<Tax>({
  id: "",
  name: "",
  tax_rate: 0.0,
  status: true,
});

// Schema de validación con Yup
const validationSchema = Yup.object().shape({
  name: Yup.string().required("El nombre del impuesto es requerido"),
  tax_rate: Yup.number()
    .required("La tasa de impuesto es requerida")
    .min(0, "La tasa de impuesto no puede ser negativa")
    .max(100, "La tasa de impuesto no puede ser mayor a 100%")
    .typeError("La tasa de impuesto debe ser un número válido"),
  status: Yup.boolean(),
});

// Variable para controlar si estamos editando o añadiendo
const isEditing = ref(false);
const modalTitle = ref("Añadir impuesto");

// =======================
// Métodos y lógica de negocio
// =======================

// Abre el modal para añadir impuesto
const openModal = () => {
  // Resetear errores al abrir el modal
  errors.value = {};
  // Resetear datos del formulario
  newTax.value = { id: "", name: "", tax_rate: 0.0, status: true };
  taxRateInput.value = "0,00";
  isEditing.value = false;
  modalTitle.value = "Añadir impuesto";
  showModal.value = true;
};

// Maneja la entrada de tasa de impuesto para sustituir puntos por comas
const handleTaxRateInput = (event: Event) => {
  const input = event.target as HTMLInputElement;
  let value = input.value;

  // Reemplazar puntos por comas
  value = value.replace(/\./g, ",");

  // Filtrar cualquier carácter que no sea número o coma
  value = value.replace(/[^0-9,]/g, "");

  // Solo permitir una coma
  const comaIndex = value.indexOf(",");
  if (comaIndex !== -1) {
    // Si hay más de una coma, eliminar las adicionales
    value =
      value.substring(0, comaIndex + 1) +
      value.substring(comaIndex + 1).replace(/,/g, "");
  }

  // Eliminar ceros a la izquierda, excepto si es '0,'
  if (value.length > 1 && value[0] === "0" && value[1] !== ",") {
    // Reemplazar el primer 0 por el siguiente número
    value = value.replace(/^0+([1-9])/, "$1");
  }

  // Forzar el valor filtrado en el input del DOM
  input.value = value;
  taxRateInput.value = value;

  // Convertir a número para el modelo (reemplazando comas por puntos para el cálculo)
  const numericValue = value.replace(/,/g, ".");

  if (!isNaN(parseFloat(numericValue))) {
    newTax.value.tax_rate = parseFloat(numericValue);
  } else if (value === "" || value === ",") {
    newTax.value.tax_rate = 0;
  }
};

// Solo permite números, comas y puntos (el punto se transforma en coma), y solo una coma
const handleTaxRateKeypress = (event: KeyboardEvent) => {
  const key = event.key;
  const input = event.target as HTMLInputElement;
  const value = input.value;

  // Permitir números
  if (/^[0-9]$/.test(key)) {
    // No permitir ceros a la izquierda salvo que sea '0,'
    if (value === "0") {
      event.preventDefault();
      if (key !== "0") {
        // Reemplazar el 0 por el nuevo número
        input.value = key;
        input.setSelectionRange(1, 1);
        input.dispatchEvent(new Event("input"));
      }
    }
    return;
  }
  // Permitir coma solo si no hay otra coma
  if (key === ",") {
    if (value.includes(",")) {
      event.preventDefault();
    }
    return;
  }
  // Si es punto, lo transformamos en coma solo si no hay otra coma
  if (key === ".") {
    event.preventDefault();
    if (!value.includes(",")) {
      const start = input.selectionStart || 0;
      const end = input.selectionEnd || 0;
      input.value = value.slice(0, start) + "," + value.slice(end);
      input.setSelectionRange(start + 1, start + 1);
      input.dispatchEvent(new Event("input"));
    }
    return;
  }
  // Bloquear cualquier otro carácter
  event.preventDefault();
};

// Editar impuesto
const editTax = (tax: any) => {
  // Resetear errores
  errors.value = {};

  // Cargar datos del impuesto seleccionado
  newTax.value = { ...tax };

  // Formatear el valor de tax_rate para mostrarlo correctamente con comas y siempre con 2 decimales
  const taxRateNumber = parseFloat(tax.tax_rate.toString());
  taxRateInput.value = taxRateNumber
    .toLocaleString("es-ES", {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    })
    .replace(".", ",");

  // Indicar que estamos en modo edición
  isEditing.value = true;
  modalTitle.value = "Editar impuesto";

  // Mostrar el modal
  showModal.value = true;
};

// Añade o actualiza un impuesto en la lista
const addTax = async () => {
  try {
    // Convertir taxRateInput a número para la validación
    const taxRateNumber = parseFloat(taxRateInput.value.replace(",", "."));

    // Validar el formulario con Yup
    await validationSchema.validate(
      {
        name: newTax.value.name,
        tax_rate: taxRateNumber,
        status: newTax.value.status,
      },
      { abortEarly: false },
    );

    // Asignar el valor validado
    newTax.value.tax_rate = taxRateNumber;

    if (isEditing.value) {
      const res = await axios.put(
        "frontend/setting/tax/" + newTax.value.id,
        newTax.value,
      );
      console.log(res);
      // Actualizar el impuesto existente
      const index = taxes.value.findIndex((t) => t.id === newTax.value.id);
      if (index !== -1) {
        taxes.value[index] = { ...newTax.value };

        // Reordenar la lista después de actualizar
        taxes.value = [...taxes.value].sort((a, b) => {
          // Verificar si ambos objetos tienen created_at
          const dateA = a.created_at ? new Date(a.created_at).getTime() : 0;
          const dateB = b.created_at ? new Date(b.created_at).getTime() : 0;
          return dateB - dateA; // Orden descendente (más recientes primero)
        });

        toastService.success("Impuesto actualizado correctamente");
      }
    } else {
      // Agregar nuevo impuesto
      try {
        const res = await axios.post("frontend/setting/tax/", newTax.value);
        console.log(res);

        // Añadimos la moneda con el ID asignado por el servidor
        const newTaxWithId = {
          ...newTax.value,
          id: res.data.data.id, // Asumiendo que el servidor devuelve el ID en la respuesta
          created_at: new Date().toISOString(), // Agregamos la fecha actual
        };

        // Insertamos el nuevo impuesto al principio del array (más reciente primero)
        taxes.value.unshift(newTaxWithId);
        toastService.success("Impuesto añadido correctamente");
      } catch (error) {
        toastService.error("El registro fallo, intente de nuevo");
        console.log(error);
      }
    }

    // Limpiar el formulario
    newTax.value = { id: "", name: "", tax_rate: 0.0, status: true };
    taxRateInput.value = "0,00";

    // Cerrar el modal
    showModal.value = false;

    // Resetear errores
    errors.value = {};
  } catch (err: any) {
    // Capturar y formatear errores de validación
    const validationErrors: Record<string, string> = {};
    if (err.inner) {
      err.inner.forEach(
        (error: { path: string | number; message: string; type: string }) => {
          if (!validationErrors[error.path] || error.type === "required") {
            validationErrors[error.path] = error.message;
          }
        },
      );
    } else if (err.path && err.message) {
      validationErrors[err.path] = err.message;
    }
    errors.value = validationErrors;
  }
};

// Eliminar impuesto con confirmación
const confirmDeleteTax = (tax: any) => {
  confirmService.require({
    message: `¿Está seguro que desea eliminar el impuesto "${tax.name}"?`,
    header: "Confirmación de eliminación",
    icon: "pi pi-exclamation-triangle",
    acceptClass: "p-button-danger",
    acceptLabel: "Sí, eliminar",
    rejectLabel: "No",
    accept: () => deleteTax(tax),
    reject: () => {
      // No hacer nada si rechaza
    },
  });
};

// Función para eliminar el impuesto
const deleteTax = async (tax: any) => {
  try {
    const res = await axios.delete("frontend/setting/tax/" + tax.id);
    console.log(res);
    // Encontrar el índice de la moneda a eliminar por ID para mayor precisión
    const index = taxes.value.findIndex((t) => t.id === tax.id);
    if (index !== -1) {
      // Eliminar el impuesto del array
      taxes.value.splice(index, 1);

      // Mostrar mensaje de éxito
      toastService.success(
        `El impuesto ${tax.name} ha sido eliminado correctamente`,
      );
    }
  } catch (error) {
    toastService.error("El borrado fallo, intente de nuevo");
    console.log(error);
  }
};

// Función para pedir los impuestos y agregarlos a la lista
const getTaxes = async () => {
  try {
    // Realiza una solicitud GET a la API para obtener los impuestos
    const res = await axios.get("frontend/setting/tax/");

    // Asigna los datos obtenidos de la API al array reactivo `taxes`
    // Ordena los impuestos por fecha de creación en orden descendente (más recientes primero)
    taxes.value = [...res.data.data].sort((a, b) => {
      // Verificar si ambos objetos tienen created_at
      const dateA = a.created_at ? new Date(a.created_at).getTime() : 0;
      const dateB = b.created_at ? new Date(b.created_at).getTime() : 0;
      return dateB - dateA; // Orden descendente (más recientes primero)
    });
  } catch (error) {
    // Muestra un mensaje de error si la solicitud falla
    toastService.error("Error al obtener los impuestos");

    // Log para mostrar el error en la consola
    console.log(error);
  }
};

onMounted(async () => {
  await getTaxes();
});
</script>

<template>
  <div>
    <!-- Componente de confirmación -->
    <ConfirmDialog />

    <!-- Encabezado y botón para abrir el modal -->
    <div class="mb-4 flex items-center justify-between">
      <h2 class="text-xl font-bold">Impuestos</h2>
      <Button
        label="Añadir impuesto"
        icon="pi pi-plus"
        severity="info"
        @click="openModal"
      />
    </div>

    <!-- Tabla de impuestos -->
    <DataTable
      :value="taxes"
      responsiveLayout="scroll"
      :paginator="taxes.length > 0"
      :rows="rows"
      :rowsPerPageOptions="[10, 20, 50]"
      class="p-datatable-sm"
      currentPageReportTemplate="Mostrando {first} a {last} de {totalRecords} impuestos"
      paginatorTemplate="RowsPerPageDropdown FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport"
    >
      <Column field="name" header="Nombre"></Column>
      <Column field="tax_rate" header="Tasa de impuesto">
        <template #body="slotProps">
          {{
            Number(slotProps.data.tax_rate).toLocaleString("es-ES", {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2,
            })
          }}
          %
        </template>
      </Column>
      <Column field="status" header="Estado">
        <template #body="slotProps">
          {{ slotProps.data.status ? "Activo" : "Inactivo" }}
        </template>
      </Column>
      <Column header="Opciones">
        <template #body="slotProps">
          <div class="flex gap-2">
            <Button
              icon="pi pi-pencil"
              class="p-button-rounded p-button-sm"
              severity="info"
              @click="editTax(slotProps.data)"
            />
            <Button
              icon="pi pi-trash"
              class="p-button-rounded p-button-sm"
              severity="danger"
              @click="confirmDeleteTax(slotProps.data)"
            />
          </div>
        </template>
      </Column>
      <template #empty>
        <div class="p-2 text-center text-sm text-gray-400">
          No hay impuestos registrados
        </div>
      </template>
    </DataTable>

    <!-- Modal para añadir impuesto -->
    <Dialog
      v-model:visible="showModal"
      :modal="true"
      :closable="true"
      :style="{ width: '400px' }"
    >
      <template #header>
        <h3 class="text-lg font-medium">{{ modalTitle }}</h3>
      </template>
      <form @submit.prevent="addTax">
        <div class="flex flex-col gap-4">
          <div>
            <label
              for="name"
              class="required block text-sm font-medium text-gray-700"
              >Nombre</label
            >
            <InputText
              id="name"
              v-model="newTax.name"
              :class="{ 'p-invalid': errors.name }"
              class="mt-1 w-full"
            />
            <small class="p-error block" v-if="errors.name">{{
              errors.name
            }}</small>
          </div>
          <div>
            <label
              for="tax_rate"
              class="required block text-sm font-medium text-gray-700"
              >Tasa de impuesto (%)</label
            >
            <InputText
              id="tax_rate"
              v-model="taxRateInput"
              @input="handleTaxRateInput"
              @keypress="handleTaxRateKeypress"
              :class="{ 'p-invalid': errors.tax_rate }"
              class="mt-1 w-full"
            />
            <small class="p-error block" v-if="errors.tax_rate">{{
              errors.tax_rate
            }}</small>
          </div>
          <div>
            <label for="status" class="block text-sm font-medium text-gray-700"
              >Estado</label
            >
            <ToggleButton
              v-model="newTax.status"
              onLabel="Activo"
              offLabel="Inactivo"
              class="mt-1"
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
