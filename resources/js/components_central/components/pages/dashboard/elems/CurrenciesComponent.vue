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
const exchangeRateInput = ref("");
const confirmService = useConfirm();

// Variable para el número de filas por página
const rows = ref(10);

//definimos la estructura de cada moneda
interface Currency {
  id?: string;
  name: string;
  symbol: string;
  code: string;
  is_cryptocurrency: boolean;
  exchange_rate: number;
  created_at?: string; // Añadimos created_at como opcional
}

const currencies = ref<Currency[]>([]);

const newCurrency = ref<Currency>({
  name: "",
  symbol: "",
  code: "",
  is_cryptocurrency: false,
  exchange_rate: 1.0,
  id: undefined,
});

// Schema de validación con Yup
const validationSchema = Yup.object().shape({
  name: Yup.string().required("El nombre de la moneda es requerido"),
  symbol: Yup.string().required("El símbolo es requerido"),
  code: Yup.string()
    .required("El código es requerido")
    .matches(
      /^[A-Z]{3,5}$/,
      "El código debe ser de 3 a 5 letras mayúsculas (Ej: USD, USDT, EUR)",
    ),
  is_cryptocurrency: Yup.boolean(),
  exchange_rate: Yup.number()
    .required("La tasa de cambio es requerida")
    .positive("Debe ser un número positivo mayor que 0,00")
    .typeError("La tasa de cambio debe ser un número válido"),
});

// Variable para controlar si estamos editando o añadiendo
const isEditing = ref(false);
const modalTitle = ref("Añadir moneda");

// =======================
// Métodos y lógica de negocio
// =======================

// Abre el modal para añadir moneda
const openModal = () => {
  // Resetear errores al abrir el modal
  errors.value = {};
  // Resetear datos del formulario
  newCurrency.value = {
    id: undefined,
    name: "",
    symbol: "",
    code: "",
    is_cryptocurrency: false,
    exchange_rate: 1.0,
  };
  exchangeRateInput.value = "1,00";
  isEditing.value = false;
  modalTitle.value = "Añadir moneda";
  showModal.value = true;
};

// Maneja la entrada de tasa de cambio para sustituir puntos por comas
const handleExchangeRateInput = (event: Event) => {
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
  exchangeRateInput.value = value;

  // Convertir a número para el modelo (reemplazando comas por puntos para el cálculo)
  const numericValue = value.replace(/,/g, ".");

  if (!isNaN(parseFloat(numericValue))) {
    newCurrency.value.exchange_rate = parseFloat(numericValue);
  } else if (value === "" || value === ",") {
    newCurrency.value.exchange_rate = 0;
  }
};

// Solo permite números, comas y puntos (el punto se transforma en coma), y solo una coma
const handleExchangeRateKeypress = (event: KeyboardEvent) => {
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

// Editar moneda
const editCurrency = (currency: any) => {
  // Resetear errores
  errors.value = {};

  // Cargar datos de la moneda seleccionada
  newCurrency.value = { ...currency };

  // Formatear el valor de exchange_rate para mostrarlo correctamente con comas y siempre con 2 decimales
  const exchangeRateNumber = parseFloat(currency.exchange_rate.toString());
  exchangeRateInput.value = exchangeRateNumber
    .toLocaleString("es-ES", {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    })
    .replace(".", ",");

  // Indicar que estamos en modo edición
  isEditing.value = true;
  modalTitle.value = "Editar moneda";

  // Mostrar el modal
  showModal.value = true;
};

// Añade o actualiza una moneda en la lista
const addCurrency = async () => {
  try {
    // Validar el formulario con Yup
    await validationSchema.validate(newCurrency.value, { abortEarly: false });

    if (isEditing.value) {
      // Actualizar la moneda existente
      try {
        const res = await axios.put(
          "frontend/setting/currency/" + newCurrency.value.id,
          newCurrency.value,
        );
        console.log(res);
        const index = currencies.value.findIndex(
          (c) => c.code === newCurrency.value.code,
        );
        if (index !== -1) {
          currencies.value[index] = { ...newCurrency.value };
          toastService.success("Moneda actualizada correctamente");

          // Reordenar la lista después de actualizar
          currencies.value = [...currencies.value].sort((a, b) => {
            // Verificar si ambos objetos tienen created_at
            const dateA = a.created_at ? new Date(a.created_at).getTime() : 0;
            const dateB = b.created_at ? new Date(b.created_at).getTime() : 0;
            return dateB - dateA; // Orden descendente (más recientes primero)
          });
        }
      } catch (error) {
        toastService.error("El registro fallo, intente de nuevo");
        console.log(error);
      }
    } else {
      // Agregar nueva moneda
      // Llamamos a la API para registrar la moneda
      try {
        const res = await axios.post(
          "frontend/setting/currency/",
          newCurrency.value,
        );
        console.log(res);

        // Añadimos la moneda con el ID asignado por el servidor
        const newCurrencyWithId = {
          ...newCurrency.value,
          id: res.data.data.id, // Asumiendo que el servidor devuelve el ID en la respuesta
          created_at: new Date().toISOString(), // Agregamos la fecha actual como created_at
        };

        // Insertamos la nueva moneda al principio del array para mostrarla primero (más reciente)
        currencies.value.unshift(newCurrencyWithId);
        toastService.success("Moneda añadida correctamente");
      } catch (error) {
        toastService.error("El registro fallo, intente de nuevo");
        console.log(error);
      }
    }

    // Limpiar el formulario
    newCurrency.value = {
      id: undefined,
      name: "",
      symbol: "",
      code: "",
      is_cryptocurrency: false,
      exchange_rate: 1.0,
    };

    // Cerrar el modal
    showModal.value = false;

    // Resetear errores
    errors.value = {};
  } catch (err: any) {
    // Capturar y formatear errores de validación
    const validationErrors: Record<string, string> = {};
    err.inner.forEach(
      (error: { path: string | number; message: string; type: string }) => {
        // Si ya hay un error de required, no sobrescribir
        if (!validationErrors[error.path] || error.type === "required") {
          validationErrors[error.path] = error.message;
        }
        errors.value = validationErrors;
      },
    );
  }
};

// Eliminar moneda con confirmación
const confirmDeleteCurrency = (currency: any) => {
  confirmService.require({
    message: `¿Está seguro que desea eliminar la moneda "${currency.name} (${currency.code})"?`,
    header: "Confirmación de eliminación",
    icon: "pi pi-exclamation-triangle",
    acceptClass: "p-button-danger",
    acceptLabel: "Sí, eliminar",
    rejectLabel: "No",
    accept: () => deleteCurrency(currency),
    reject: () => {
      // No hacer nada si rechaza
    },
  });
};

// Función para eliminar la moneda
const deleteCurrency = async (currency: any) => {
  try {
    const res = await axios.delete("frontend/setting/currency/" + currency.id);
    console.log(res);
    // Encontrar el índice de la moneda a eliminar por ID para mayor precisión
    const index = currencies.value.findIndex((c) => c.id === currency.id);

    if (index !== -1) {
      // Eliminar la moneda del array
      currencies.value.splice(index, 1);

      // Mostrar mensaje de éxito
      toastService.success(
        `La moneda ${currency.name} (${currency.code}) ha sido eliminada correctamente`,
      );
    }
  } catch (error) {
    toastService.error("El borrado fallo, intente de nuevo");
    console.log(error);
  }
};

const getCurrency = async () => {
  try {
    // Pedimos a la API las monedas
    const res = await axios.get("frontend/setting/currency/");

    // Agregamos las monedas al arreglo y las ordenamos por fecha de creación descendente (más recientes primero)
    currencies.value = [...res.data.data].sort((a, b) => {
      // Verificar si ambos objetos tienen created_at
      const dateA = a.created_at ? new Date(a.created_at).getTime() : 0;
      const dateB = b.created_at ? new Date(b.created_at).getTime() : 0;
      return dateB - dateA; // Orden descendente (más recientes primero)
    });
  } catch (error) {
    toastService.error("Hubo un error, intente de nuevo");
    console.log(error);
  }
};

onMounted(async () => {
  // await getCountriesIso();
  await getCurrency();
});
</script>

<template>
  <div>
    <!-- Componente de confirmación -->
    <ConfirmDialog />

    <!-- Encabezado y botón para abrir el modal -->
    <div class="mb-4 flex items-center justify-between">
      <h2 class="text-xl font-bold">Monedas</h2>
      <Button
        label="Añadir moneda"
        icon="pi pi-plus"
        severity="info"
        @click="openModal"
      />
    </div>

    <!-- Tabla de monedas -->
    <DataTable
      :value="currencies"
      responsiveLayout="scroll"
      :paginator="currencies.length > 0"
      :rows="rows"
      :rowsPerPageOptions="[10, 20, 50]"
      class="p-datatable-sm"
      currentPageReportTemplate="Mostrando {first} a {last} de {totalRecords} monedas"
      paginatorTemplate="RowsPerPageDropdown FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport"
    >
      <Column field="name" header="Nombre"></Column>
      <Column field="symbol" header="Símbolo"></Column>
      <Column field="code" header="Código"></Column>
      <Column field="is_cryptocurrency" header="Criptomoneda">
        <template #body="slotProps">
          {{ slotProps.data.is_cryptocurrency ? "Sí" : "No" }}
        </template>
      </Column>
      <Column field="exchange_rate" header="Tasa de cambio">
        <template #body="slotProps">
          {{
            Number(slotProps.data.exchange_rate).toLocaleString("es-ES", {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2,
            })
          }}
        </template>
      </Column>
      <Column header="Opciones">
        <template #body="slotProps">
          <div class="flex gap-2">
            <Button
              icon="pi pi-pencil"
              class="p-button-rounded p-button-sm"
              severity="info"
              @click="editCurrency(slotProps.data)"
            />
            <Button
              icon="pi pi-trash"
              class="p-button-rounded p-button-sm"
              severity="danger"
              @click="confirmDeleteCurrency(slotProps.data)"
            />
          </div>
        </template>
      </Column>
      <template #empty>
        <div class="p-2 text-center text-sm text-gray-400">
          No hay monedas registradas
        </div>
      </template>
    </DataTable>

    <!-- Modal para añadir moneda -->
    <Dialog
      v-model:visible="showModal"
      :modal="true"
      :closable="true"
      :style="{ width: '400px' }"
    >
      <template #header>
        <h3 class="text-lg font-medium">{{ modalTitle }}</h3>
      </template>
      <form @submit.prevent="addCurrency">
        <div class="flex flex-col gap-4">
          <div>
            <label
              for="name"
              class="required block text-sm font-medium text-gray-700"
              >Nombre</label
            >
            <InputText
              id="name"
              v-model="newCurrency.name"
              :class="{ 'p-invalid': errors.name }"
              class="mt-1 w-full"
            />
            <small class="p-error block" v-if="errors.name">{{
              errors.name
            }}</small>
          </div>
          <div>
            <label
              for="symbol"
              class="required block text-sm font-medium text-gray-700"
              >Símbolo</label
            >
            <InputText
              id="symbol"
              v-model="newCurrency.symbol"
              :class="{ 'p-invalid': errors.symbol }"
              class="mt-1 w-full"
            />
            <small class="p-error block" v-if="errors.symbol">{{
              errors.symbol
            }}</small>
          </div>
          <div>
            <label
              for="code"
              class="required block text-sm font-medium text-gray-700"
              >Código</label
            >
            <InputText
              id="code"
              v-model="newCurrency.code"
              :class="{ 'p-invalid': errors.code }"
              class="mt-1 w-full"
            />
            <small class="p-error block" v-if="errors.code">{{
              errors.code
            }}</small>
          </div>
          <div>
            <label for="code" class="block text-sm font-medium text-gray-700"
              >Es criptomoneda?</label
            >
            <ToggleButton
              v-model="newCurrency.is_cryptocurrency"
              onLabel="Sí"
              offLabel="No"
              class="mt-1"
            />
          </div>
          <div>
            <label
              for="exchange_rate"
              class="required block text-sm font-medium text-gray-700"
              >Tasa de cambio</label
            >
            <InputText
              id="exchange_rate"
              v-model="exchangeRateInput"
              @input="handleExchangeRateInput"
              @keypress="handleExchangeRateKeypress"
              :class="{ 'p-invalid': errors.exchange_rate }"
              class="mt-1 w-full"
            />
            <small class="p-error block" v-if="errors.exchange_rate">{{
              errors.exchange_rate
            }}</small>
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
