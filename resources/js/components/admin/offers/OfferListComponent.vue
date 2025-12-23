<script setup>
import LoadingComponent from "../components/LoadingComponent.vue";
import OfferCreateComponent from "./OfferCreateComponent.vue";
import alertService from "../../../services/alertService";
import { useOfferStore, useGlobalStateStore, useBranchStore } from "@/stores";
import PaginationTextComponent from "../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../components/pagination/PaginationSMBox.vue";
import appService from "../../../services/appService";
import statusEnum from "../../../enums/modules/statusEnum";
import TableLimitComponent from "../components/TableLimitComponent.vue";
import SmIconDeleteComponent from "../components/buttons/SmIconDeleteComponent.vue";
import SmIconSidebarModalEditComponent from "../components/buttons/SmIconSidebarModalEditComponent.vue";
import SmViewComponent from "../components/buttons/SmViewComponent.vue";
import SmSidebarModalEditComponent from "../components/buttons/SmSidebarModalEditComponent.vue";
import FilterComponent from "../components/buttons/collapse/FilterComponent.vue";
import ExportComponent from "../components/buttons/export/ExportComponent.vue";
// import print from "vue3-print-nb";
import PrintComponent from "../components/buttons/export/PrintComponent.vue";
import ExcelComponent from "../components/buttons/export/ExcelComponent.vue";
import Datepicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import SmIconViewComponent from "../components/buttons/SmIconViewComponent.vue";
import { roundNumber, formatDateMoreTime, formatDateWithTime } from "../../../tools/numbers";
import Select from "primevue/select";
import ModalConfirmDelete from "@/components/frontend/components/ModalConfirmDelete.vue";
import { reactive, computed, onMounted, ref, watch } from "vue";
import { useI18n } from "vue-i18n";

const { t: $t } = useI18n();
const offerStore = useOfferStore();
const globalState = useGlobalStateStore();
const branchStore = useBranchStore();


const offerId = ref(null);
const showDeleteModal = ref(false);

const loading = reactive({
  isActive: false,
});

const enums = reactive({
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: $t("label.active"),
    [statusEnum.INACTIVE]: $t("label.inactive"),
  },
});

const printLoading = ref(true);

const printObj = reactive({
  id: "print",
  popTitle: $t("menu.offers"),
});

const branchId = computed(() => {
  return branchStore.currentBranch?.id ?? 0;
});


const props = reactive({
  form: {
    category_id: null,
    offert_menu_id: null,
    offert_carta_id: null,
    name: "",
    amount: "",
    discount: "",
    start_date: "",
    end_date: "",
    start_time: "",
    end_time: "",
    status: statusEnum.ACTIVE,
  },
  search: {
    paginate: 1,
    page: 1,
    per_page: 10,
    order_column: "id",
    order_type: "desc",
    title: "",
    amount: "",
    start_date: "",
    end_date: "",
    status: null,
    branch_id: "",
  },
});

const offers = computed(() => {
  return offerStore.lists;
});

const pagination = computed(() => {
  return offerStore.pagination;
});

const paginationPage = computed(() => {
  return offerStore.page;
});

const offer = computed(() => {
  return offerStore.getShow;
});

const roundNumberLocal = (val) => {
  return roundNumber(val);
};

const permissionChecker = (e) => {
  return appService.permissionChecker(e);
};

const floatNumber = (e) => {
  return appService.floatNumber(e);
};

const statusClass = (status) => {
  return appService.statusClass(status);
};

const textShortener = (text, number = 30) => {
  return appService.textShortener(text, number);
};

const search = () => {
  list();
};

const list = async (page = 1) => {
  if (!props.search.branch_id) return;
  globalState.isLoading = true;
  try {
    loading.isActive = true;
    props.search.page = page;
    await offerStore.fetchLists(props.search);
  } catch (error) {
    console.log(error);
    alertService.error(error.response?.data?.message);
  } finally {
    loading.isActive = false;
    globalState.isLoading = false;
  }
};

const clear = () => {
  props.search.paginate = 1;
  props.search.page = 1;
  props.search.discount = "";
  props.search.title = "";
  props.search.amount = "";
  props.search.status = null;
  props.search.start_date = "";
  props.search.end_date = "";
  list();
};

watch(
  branchId,
  (newValue) => {
    props.search.branch_id = newValue;
    if (newValue !== undefined && newValue !== 0) {
      list();
    }
  },
  { immediate: true },
);

const edit = (offer) => {
  globalState.isLoading = true;
  try {
    appService.sideDrawerShow("#offerCreateComponent");
    offerStore.edit(offer.id);
    props.errors = {};

    // Formatear las fechas para el formulario
    let startDateFormatted, endDateFormatted;
    try {
      // Intentar con la nueva función más robusta
      startDateFormatted = formatDateWithTime(offer.start_date, offer.start_time);
      endDateFormatted = formatDateWithTime(offer.end_date, offer.end_time);

      // Si la nueva función falla, intentar con la original
      if (!startDateFormatted) {
        startDateFormatted = formatDateMoreTime(offer.start_date, offer.start_time || "00:00");
      }
      if (!endDateFormatted) {
        endDateFormatted = formatDateMoreTime(offer.end_date, offer.end_time || "00:00");
      }
    } catch (error) {
      console.error("Error al formatear fechas:", error);
      // Si hay error, crear formato básico con tiempo por defecto
      startDateFormatted = offer.start_date ? `${offer.start_date}, 00:00` : null;
      endDateFormatted = offer.end_date ? `${offer.end_date}, 00:00` : null;
    }

    // Establecer los datos del formulario correctamente
    props.form = {
      category_id: offer.category_id,
      offert_menu_id: offer.category_id == 2 ? offer.offert_menu_id : null,
      offert_carta_id: offer.category_id == 1 ? offer.offert_carta_id : null,
      name: offer.name,
      status: offer.status,
      discount: roundNumber(offer.discount).toString().replace(".", ","),
      amount: offer.flat_amount || offer.amount || "",
      start_date: startDateFormatted,
      end_date: endDateFormatted,
      start_time: offer.start_time,
      end_time: offer.end_time,
      service_id: offer.applies_to || "all",
    };

    // Disparar inmediatamente el evento para establecer el estado de edición
    setTimeout(() => {
      // Disparar un evento personalizado para notificar al componente hijo que se está editando
      window.dispatchEvent(
        new CustomEvent("offerEditData", {
          detail: {
            category_id: offer.category_id,
            offert_menu_id: offer.offert_menu_id,
            offert_carta_id: offer.offert_carta_id,
          },
        }),
      );
    }, 10);
  } catch (error) {
    console.log(error);
    alertService.error(error.response?.data.message);
  } finally {
    globalState.isLoading = false;
  }
};

const destroy = async (id) => {
  // Verificar si solo hay 1 elemento en la página actual antes de eliminar
  const currentPageHasOnlyOneItem = offers.value.length === 1;
  globalState.isLoading = true;

  try {
    loading.isActive = true;
    await offerStore.destroy({ id: id, search: props.search });
    loading.isActive = false;

    infoModalHide();

    // Si solo había 1 elemento en la página actual y no estamos en la página 1
    if (currentPageHasOnlyOneItem && props.search.page > 1) {
      // Ir a la página anterior
      props.search.page = props.search.page - 1;
      await list(props.search.page);
    }

    alertService.successFlip(null, $t("menu.offers"));
  } catch (error) {
    loading.isActive = false;
    console.log(error);
    alertService.error(error.response?.data.message);
  } finally {
    globalState.isLoading = false;
  }
};

const xls = async () => {
  globalState.isLoading = true;
  loading.isActive = true;
  let res = null;
  try {
    res = await offerStore.export(props.search);
    if (res && res.data) {
      // Check if response is successful and has data
      const blob = new Blob([res.data], {
        type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
      });
      const link = document.createElement("a");
      link.href = URL.createObjectURL(blob);
      link.download = $t("menu.offers");
      link.click();
      URL.revokeObjectURL(link.href);
    }
  } catch (error) {
    res = error;
    alertService.error(error.response?.data?.message);
  } finally {
    loading.isActive = false;
    globalState.isLoading = false;
  }
};

const infoModalShow = (offerIdLocal) => {
  offerId.value = offerIdLocal;
  showDeleteModal.value = true;
};

const infoModalHide = () => {
  offerId.value = null;
  showDeleteModal.value = false;
};

const confirmDestroy = () => {
  destroy(offerId.value);
};
</script>

<template>
  <LoadingComponent :props="loading" />
  <div class="col-12">
    <div class="db-card db-tab-div active">
      <div class="db-card-header border-none">
        <h3 class="db-card-title">{{ $t("menu.offers") }}</h3>
        <div class="db-card-filter">
          <TableLimitComponent
            :method="list"
            :search="props.search"
            :page="paginationPage"
          />
          <FilterComponent />
          <div class="dropdown-group">
            <ExportComponent />
            <div class="dropdown-list db-card-filter-dropdown-list">
              <PrintComponent :props="printObj" />
              <ExcelComponent :method="xls" />
            </div>
          </div>
          <OfferCreateComponent
            :props="props"
            v-if="permissionChecker('offers_create')"
          />
        </div>
      </div>
      <div class="table-filter-div">
        <form class="mb-5 p-4 sm:p-5" @submit.prevent="search">
          <div class="row">
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="searchTitle" class="db-field-title after:hidden">{{
                $t("label.title")
              }}</label>
              <input
                id="searchTitle"
                v-model="props.search.title"
                type="text"
                class="db-field-control"
              />
            </div>
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="searchAmount" class="db-field-title after:hidden">{{
                $t("label.amount")
              }}</label>
              <input
                id="searchAmount"
                v-model="props.search.amount"
                v-on:keypress="floatNumber($event)"
                type="text"
                class="db-field-control"
              />
            </div>
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label
                for="searchStartDate"
                class="db-field-title after:hidden"
                >{{ $t("label.start_date") }}</label
              >
              <Datepicker
                hideInputIcon
                autoApply
                v-model="props.search.start_date"
                :enableTimePicker="true"
                :is24="false"
                :monthChangeOnScroll="false"
                utc="false"
              >
                <template #am-pm-button="{ toggle, value }">
                  <button @click="toggle">{{ value }}</button>
                </template>
              </Datepicker>
            </div>
            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="searchEndDate" class="db-field-title after:hidden">{{
                $t("label.end_date")
              }}</label>
              <Datepicker
                hideInputIcon
                autoApply
                v-model="props.search.end_date"
                :enableTimePicker="true"
                :is24="false"
                :monthChangeOnScroll="false"
                utc="false"
              >
                <template #am-pm-button="{ toggle, value }">
                  <button @click="toggle">{{ value }}</button>
                </template>
              </Datepicker>
            </div>

            <div class="col-12 sm:col-6 md:col-4 xl:col-3">
              <label for="searchStatus" class="db-field-title after:hidden">{{
                $t("label.status")
              }}</label>
              <Select
                v-model="props.search.status"
                :options="[
                  { id: enums.statusEnum.ACTIVE, name: $t('label.active') },
                  { id: enums.statusEnum.INACTIVE, name: $t('label.inactive') },
                ]"
                optionLabel="name"
                optionValue="id"
                placeholder="--"
                class="db-field-control"
              />
            </div>
            <div class="col-12">
              <div class="mt-4 flex flex-wrap gap-3">
                <button class="db-btn bg-primary py-2 text-white">
                  <i class="lab lab-search-line lab-font-size-16"></i>
                  <span>{{ $t("button.search") }}</span>
                </button>
                <button
                  class="db-btn bg-gray-600 py-2 text-white"
                  @click="clear"
                >
                  <i class="lab lab-cross-line-2 lab-font-size-22"></i>
                  <span>{{ $t("button.clear") }}</span>
                </button>
              </div>
            </div>
          </div>
        </form>
      </div>
      <div class="db-table-responsive">
        <table class="db-table stripe" id="print">
          <thead class="db-table-head">
            <tr class="db-table-head-tr">
              <th class="db-table-head-th">{{ $t("label.category") }}</th>
              <th class="db-table-head-th">{{ $t("label.offert_name") }}</th>
              <th class="db-table-head-th">{{ $t("label.amount") }}</th>
              <th class="db-table-head-th">
                {{ $t("label.offert_discount") }}
              </th>
              <th class="db-table-head-th">{{ $t("label.start_date") }}</th>
              <th class="db-table-head-th">{{ $t("label.end_date") }}</th>
              <th class="db-table-head-th">{{ $t("label.status") }}</th>
              <th
                class="db-table-head-th hidden-print"
                v-if="
                  permissionChecker('offers_show') ||
                  permissionChecker('offers_edit') ||
                  permissionChecker('offers_delete')
                "
              >
                {{ $t("label.action") }}
              </th>
            </tr>
          </thead>
          <tbody class="db-table-body" v-if="offers.length > 0">
            <tr class="db-table-body-tr" v-for="offer in offers" :key="offer">
              <td class="db-table-body-td">
                <span v-if="offer.menu_food_id">{{ $t("label.menu") }}</span>
                <span v-else-if="offer.item_id">{{ $t("label.item") }}</span>
                <span v-else>--</span>
              </td>
              <td class="db-table-body-td">{{ offer.name }}</td>
              <td class="db-table-body-td">{{ offer.flat_amount }}</td>
              <td class="db-table-body-td">
                {{ roundNumber(offer.discount) }}%
              </td>
              <td class="db-table-body-td">{{ offer.convert_start_date }}</td>
              <td class="db-table-body-td">{{ offer.convert_end_date }}</td>
              <td class="db-table-body-td">
                <span :class="statusClass(offer.status)">
                  {{ enums.statusEnumArray[offer.status] }}
                </span>
              </td>
              <td
                class="db-table-body-td hidden-print"
                v-if="
                  permissionChecker('offers_show') ||
                  permissionChecker('offers_edit') ||
                  permissionChecker('offers_delete')
                "
              >
                <div
                  class="flex items-center justify-start gap-1.5 sm:items-start sm:justify-start"
                >
                  <SmIconViewComponent
                    :link="'admin.offer.show'"
                    :id="offer.id"
                    v-if="permissionChecker('offers_show')"
                  />
                  <SmIconSidebarModalEditComponent
                    @click="edit(offer)"
                    v-if="permissionChecker('offers_edit')"
                  />
                  <SmIconDeleteComponent
                    @click.stop="infoModalShow(offer.id)"
                    v-if="permissionChecker('offers_delete')"
                  />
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
        <div
          class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between"
        >
          <PaginationTextComponent :props="{ page: paginationPage }" />
          <PaginationBox :pagination="pagination" :method="list" />
        </div>
      </div>
    </div>
  </div>

  <!-- Modal para confirmar eliminación -->
  <ModalConfirmDelete
    :is-visible="showDeleteModal"
    :message="$t('message.safe_to_delete_the_offer')"
    @confirm="confirmDestroy"
    @cancel="infoModalHide"
  />
</template>

<style scoped>
@media print {
  .hidden-print {
    display: none !important;
  }
}
</style>
