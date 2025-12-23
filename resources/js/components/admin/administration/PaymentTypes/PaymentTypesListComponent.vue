<script setup>
import { ref, reactive, computed, onMounted, watch } from "vue";
import { useI18n } from "vue-i18n";
import LoadingComponent from "../../components/LoadingComponent.vue";
import PaymentTypesCreateComponent from "./PaymentTypesCreateComponent.vue";
import alertService from "../../../../services/alertService";
import PaginationTextComponent from "../../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../../components/pagination/PaginationSMBox.vue";
import appService from "../../../../services/appService";
import TableLimitComponent from "../../components/TableLimitComponent.vue";
import SmDeleteComponent from "../../components/buttons/SmDeleteComponent.vue";
import SmModalEditComponent from "../../components/buttons/SmModalEditComponent.vue";
import { usePaymentMethodStore } from "@/stores/paymentMethodStore";
import { useGlobalStateStore } from "@/stores";
import ModalConfirmDelete from "@/components/frontend/components/ModalConfirmDelete.vue";

const { t } = useI18n();

// Stores
const paymentMethodStore = usePaymentMethodStore();
const globalState = useGlobalStateStore();

// Reactive state
const loading = reactive({
  isActive: false,
});

const props = reactive({
  form: {
    name: [],
  },
  search: {
    paginate: 1,
    page: 1,
    status: true,
    per_page: 10,
    order_column: "id",
    order_type: "desc",
  },
});

// Computed properties from store
const paymentMethods = computed(() => paymentMethodStore.lists);
const pagination = computed(() => paymentMethodStore.pagination);
const paginationPage = computed(() => paymentMethodStore.page);

// Methods
const list = async (page = 1) => {
    globalState.isLoading = true;
    loading.isActive = true;
    props.search.page = page;
    try {
        await paymentMethodStore.fetchLists(props.search);
        props.form.name = paymentMethodStore.activePaymentMethods;
    } catch (error) {
        console.error(error);
    } finally {
        loading.isActive = false;
        globalState.isLoading = false;
    }
};

const openCreateModal = () => {
  props.form.name = paymentMethodStore.activePaymentMethods;
};

const edit = () => {
  appService.modalShow();
  loading.isActive = true;
  try {
    // Ensure the form has the latest active methods
    props.form.name = paymentMethodStore.activePaymentMethods;
    setTimeout(() => {
      if (paymentTypeCreateRef.value && paymentTypeCreateRef.value.initializeForEdit) {
        paymentTypeCreateRef.value.initializeForEdit();
      }
    }, 100);
  } catch (error) {
    console.error("Error in edit:", error);
  } finally {
    loading.isActive = false;
  }
};

// Delete confirmation modal logic
const itemAttributeIdToDelete = ref(null);
const showDeleteModal = ref(false);

const showConfirmDelete = (id) => {
  itemAttributeIdToDelete.value = id;
  showDeleteModal.value = true;
};

const hideDeleteModal = () => {
  itemAttributeIdToDelete.value = null;
  showDeleteModal.value = false;
};

const destroy = async () => {
  try {
    globalState.isLoading = true;
    loading.isActive = true;
    await paymentMethodStore.destroy({
      id: itemAttributeIdToDelete.value,
      search: props.search,
    });
    list();
    hideDeleteModal();
    alertService.successFlip(null, t("menu.payment_types"));
  } catch (err) {
    alertService.error(err.response?.data?.message || t("message.common_error"));
  } finally {
    loading.isActive = false;
    globalState.isLoading = false;
  }
};

// Ref for the create/edit component
const paymentTypeCreateRef = ref(null);

// Lifecycle hooks
onMounted(async () => {
  globalState.isLoading = true;
  await list();
  globalState.isLoading = false;
});
</script>

<template>
  <LoadingComponent :props="loading" />

  <div class="db-card db-tab-div active">
    <div class="db-card-header border-none">
      <h3 class="db-card-title">{{ $t("menu.payment_types") }}</h3>
      <div class="db-card-filter">
        <TableLimitComponent
          :method="list"
          :search="props.search"
          :page="paginationPage"
        />
        <PaymentTypesCreateComponent @click="openCreateModal" ref="paymentTypeCreateRef" :props="props" @paymentMethodSaved="list"/>
      </div>
    </div>

    <div class="db-table-responsive">
      <table class="db-table stripe">
        <thead class="db-table-head">
          <tr class="db-table-head-tr">
            <th class="db-table-head-th">{{ $t("label.name") }}</th>
            <th class="db-table-head-th">
              {{ $t("label.action") }}
            </th>
          </tr>
        </thead>
        <tbody class="db-table-body" v-if="paymentMethods.length > 0">
          <tr
            class="db-table-body-tr"
            v-for="method in paymentMethods"
            :key="method"
          >
            <td class="db-table-body-td">
              {{ method.name }}
            </td>
            <td class="db-table-body-td">
              <div
                class="flex items-center justify-start gap-1.5 sm:items-start sm:justify-start"
              >
                <SmDeleteComponent @click="showConfirmDelete(method.id)" />
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div
      class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-6"
    >
      <PaginationSMBox :pagination="pagination" :method="list" />
      <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
        <PaginationTextComponent :props="{ page: paginationPage }" />
        <PaginationBox :pagination="pagination" :method="list" />
      </div>
    </div>
  </div>

    <!-- Modal de confirmación de eliminación -->
    <ModalConfirmDelete
    :is-visible="showDeleteModal"
    :message="$t('label.confirm_delete_payment_type')"
    @confirm="destroy"
    @cancel="hideDeleteModal"
  />
</template>
