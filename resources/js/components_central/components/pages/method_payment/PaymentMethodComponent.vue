<template>
  <div>
    <Toast />
    <ConfirmDialog />

    <div v-if="loading" class="flex h-[300px] items-center justify-center">
      <i class="pi pi-spin pi-spinner text-3xl"></i>
    </div>

    <div v-else class="card">
      <Button
        label="Nuevo método de pago"
        icon="pi pi-plus"
        class="p-button-success mb-10 mr-2"
        @click="openNew"
      />

      <DataTable
        ref="dt"
        :value="paymentMethods"
        dataKey="id"
        :paginator="true"
        :rows="10"
        paginatorTemplate="FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport RowsPerPageDropdown"
        :rowsPerPageOptions="[5, 10, 25]"
        currentPageReportTemplate="Mostrando {first} a {last} de {totalRecords} métodos de pago"
        emptyMessage="No hay métodos de pago disponibles"
        responsiveLayout="scroll"
      >
        <template #header>
          <div
            class="flex flex-col md:flex-row md:items-center md:justify-between"
          >
            <h5 class="m-0">Administrar métodos de pago</h5>
            <!-- Optional: Global search can be added here -->
          </div>
        </template>

        <Column
          field="provider"
          header="Proveedor"
          :sortable="true"
          style="min-width: 12rem"
        ></Column>
        <Column
          field="method_type"
          header="Tipo de método"
          :sortable="true"
          style="min-width: 16rem"
        ></Column>
        <Column
          field="provider_customer_id"
          header="ID personalizado del Proveedor"
          :sortable="true"
          style="min-width: 16rem"
        ></Column>
        <!-- Add more columns as needed, e.g., Type, Status -->

        <Column headerStyle="min-width:10rem;" header="Actions">
          <template #body="slotProps">
            <Button
              icon="pi pi-pencil"
              class="p-button-rounded p-button-success mr-2"
              @click="editPaymentMethod(slotProps.data)"
            />
            <Button
              icon="pi pi-trash"
              class="p-button-rounded p-button-danger"
              @click="confirmDeletePaymentMethod(slotProps.data)"
            />
          </template>
        </Column>
      </DataTable>
    </div>

    <Dialog
      v-model:visible="paymentMethodDialog"
      :style="{ width: '450px' }"
      header="Payment Method Details"
      :modal="true"
      class="p-fluid"
    >
      <div class="mb-4 flex flex-col gap-1">
        <label for="name">Proveedor</label>
        <InputText
          id="name"
          v-model.trim="paymentMethod.provider"
          required="true"
          autofocus
          :class="{
            'p-invalid': submitted && !paymentMethod.provider,
          }"
        />
        <small class="p-error" v-if="submitted && !paymentMethod.provider"
          >Proveedor es requerido.</small
        >
      </div>
      <div class="mb-4 flex flex-col gap-1">
        <label for="details">ID personalizado del Proveedor</label>
        <Textarea
          id="details"
          v-model="paymentMethod.provider_customer_id"
          rows="3"
          cols="20"
        />
      </div>
      <div class="mb-4 flex flex-col gap-1">
        <label for="name">Tipo de método</label>
        <InputText
          id="name"
          v-model.trim="paymentMethod.method_type"
          required="true"
          autofocus
          :class="{
            'p-invalid': submitted && !paymentMethod.method_type,
          }"
        />
        <small class="p-error" v-if="submitted && !paymentMethod.method_type"
          >Tipo de método es requerido.</small
        >
      </div>

      <template #footer>
        <Button
          label="Cancelar"
          icon="pi pi-times"
          severity="warn"
          raised
          @click="hideDialog"
        />
        <Button
          label="Guardar"
          icon="pi pi-check"
          severity="success"
          raised
          @click="savePaymentMethod"
        />
      </template>
    </Dialog>
  </div>
</template>

<script setup lang="ts">
import { computed, onMounted, ref } from "vue";
import { useConfirm } from "primevue/useconfirm";

import DataTable from "primevue/datatable";
import Column from "primevue/column";
import Button from "primevue/button";
import Dialog from "primevue/dialog";
import InputText from "primevue/inputtext";
import Textarea from "primevue/textarea";
import Toast from "primevue/toast";
import ConfirmDialog from "primevue/confirmdialog";
import { useDashboardStore } from "@/stores/central/dashboard";
import {
  PaymentMethod,
  useMethodPaymentStore,
} from "@/stores/central/method_payment";
import { useToastService } from "@/components_central/services/useToastService";
import { useToastHandlerStore } from "@/stores/central/toast_handler";

const loading = ref(true);
const paymentMethodDialog = ref(false);
const paymentMethod = ref({} as PaymentMethod);
const submitted = ref(false);
const dt = ref(); // Optional: for accessing DataTable methods like exportCSV
const dashboardStore = useDashboardStore();
const confirm = useConfirm();
const methodPayment = useMethodPaymentStore();
const paymentMethods = computed(
  () => methodPayment.method_payments as PaymentMethod[],
);
const toastService = useToastService();
const toastHandlerStore = useToastHandlerStore();

onMounted(async () => {
  dashboardStore.isLoaded = false;
  loading.value = true;
  await methodPayment.fetchMethodPayments();
  loading.value = false;
  dashboardStore.isLoaded = true;
  toastHandlerStore.toastService = toastService;
});

const openNew = () => {
  paymentMethod.value = {} as PaymentMethod;
  submitted.value = false;
  paymentMethodDialog.value = true;
};

const hideDialog = () => {
  paymentMethodDialog.value = false;
  submitted.value = false;
};
const savePaymentMethod = async () => {
  submitted.value = true;
  if (
    !paymentMethod.value.provider?.trim() ||
    !paymentMethod.value.method_type?.trim()
  ) {
    return;
  }

  let res: any;
  if (paymentMethod.value.id) {
    // Update existing
    try {
      res = await methodPayment.updateMethodPayment(
        paymentMethod.value.id,
        paymentMethod.value,
      );
    } catch (e) {
      res = e;
    }
  } else {
    try {
      res = await methodPayment.createMethodPayment(paymentMethod.value);
    } catch (e) {
      res = e;
    }
  }
  toastHandlerStore.handleAlertRes(res);

  paymentMethodDialog.value = false;
  paymentMethod.value = {} as PaymentMethod;
};
const deletePaymentMethod = async () => {
  submitted.value = true;
  if (
    !paymentMethod.value.provider?.trim() ||
    !paymentMethod.value.method_type?.trim()
  ) {
    return;
  }

  let res: any;

  if (paymentMethod.value.id) {
    // Update existing
    try {
      res = await methodPayment.deleteMethodPayment(paymentMethod.value.id);
    } catch (e) {
      res = e;
    }
  } else {
    toastService.error("El id es querido", "Error");
    return;
  }

  toastHandlerStore.handleAlertRes(res);

  paymentMethodDialog.value = false;
  paymentMethod.value = {} as PaymentMethod;
};
const editPaymentMethod = (prod: PaymentMethod) => {
  paymentMethod.value = { ...prod };
  paymentMethodDialog.value = true;
};
const confirmDeletePaymentMethod = (prod: PaymentMethod) => {
  paymentMethod.value = prod;
  confirm.require({
    message:
      "¿Estas seguro de quere eliminar el registro, " + prod.provider + "?",
    header: "Confirmación de eliminación",
    icon: "pi pi-exclamation-triangle",
    acceptClass: "p-button-danger",
    accept: async () => {
      await deletePaymentMethod();
    },
  });
};
</script>

<style scoped>
.p-button-success.mr-2 {
  margin-right: 0.5rem;
}
</style>
