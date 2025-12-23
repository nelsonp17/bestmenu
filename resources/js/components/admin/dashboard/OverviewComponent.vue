<script setup>
import { ref, reactive, onMounted } from "vue";
import LoadingComponent from "../components/LoadingComponent.vue";
import Datepicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import {
  endOfMonth,
  endOfYear,
  startOfMonth,
  startOfYear,
  subMonths,
  subYears,
} from "date-fns";
import { useDashboardStore } from "@/stores/dashboard"; // Asegúrate que la ruta y el nombre del store sean correctos
import { useDatepickerLocale } from "@/utils/composables/useDatepickerLocale";

const dashboardStore = useDashboardStore();
const { datepickerLocale } = useDatepickerLocale();

const loading = reactive({
  isActive: false,
});

const date = ref(null);
const first_date = ref(null);
const last_date = ref(null);
const total_sales = ref(null);
const total_orders = ref(null);
const total_customers = ref(null);
const total_menu_items = ref(null);

const presetRanges = ref([
  { label: "Today", range: [new Date(), new Date()] },
  {
    label: "This month",
    range: [startOfMonth(new Date()), endOfMonth(new Date())],
  },
  {
    label: "Last month",
    range: [
      startOfMonth(subMonths(new Date(), 1)),
      endOfMonth(subMonths(new Date(), 1)),
    ],
  },
  {
    label: "This year",
    range: [startOfYear(new Date()), endOfYear(new Date())],
  },
  {
    label: "Last year",
    range: [
      startOfYear(subYears(new Date(), 1)),
      endOfYear(subYears(new Date(), 1)),
    ],
  },
]);

const fetchAllDashboardData = () => {
  fetchTotalSales();
  fetchTotalOrders();
  fetchTotalCustomers();
  fetchTotalMenuItems();
};

const handleDate = (selectedDates) => {
  if (selectedDates) {
    first_date.value = selectedDates[0];
    last_date.value = selectedDates[1];
  } else {
    first_date.value = null;
    last_date.value = null;
  }
  fetchAllDashboardData();
};

const fetchTotalSales = async () => {
  loading.isActive = true;
  try {
    const res = await dashboardStore.fetchTotalSales({
      first_date: first_date.value,
      last_date: last_date.value,
    });
    total_sales.value = res?.data?.data?.total_sales;
  } catch (err) {
    console.error("Error fetching total sales:", err);
  } finally {
    loading.isActive = false;
  }
};

const fetchTotalOrders = async () => {
  loading.isActive = true;
  try {
    const res = await dashboardStore.fetchTotalOrders({
      first_date: first_date.value,
      last_date: last_date.value,
    });
    total_orders.value = res?.data?.data?.total_orders;
  } catch (err) {
    console.error("Error fetching total orders:", err);
  } finally {
    loading.isActive = false;
  }
};

const fetchTotalCustomers = async () => {
  loading.isActive = true;
  try {
    const res = await dashboardStore.fetchTotalCustomers({
      first_date: first_date.value,
      last_date: last_date.value,
    });
    total_customers.value = res?.data?.data?.total_customers;
  } catch (err) {
    console.error("Error fetching total customers:", err);
  } finally {
    loading.isActive = false;
  }
};

const fetchTotalMenuItems = async () => {
  loading.isActive = true;
  try {
    const res = await dashboardStore.fetchTotalMenuItems({
      first_date: first_date.value,
      last_date: last_date.value,
    });
    total_menu_items.value = res?.data?.data?.total_menu_items;
  } catch (err) {
    console.error("Error fetching total menu items:", err);
  } finally {
    loading.isActive = false;
  }
};

onMounted(() => {
  const today = new Date();
  const startDate = startOfMonth(today);
  const endDate = endOfMonth(today);
  date.value = [startDate, endDate];
  first_date.value = startDate;
  last_date.value = endDate;
  fetchAllDashboardData();
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <div class="mb-9">
    <div class="mb-4 items-center justify-between">
      <h4 class="mb-3 text-[22px] font-semibold capitalize leading-[34px]">
        {{ $t("menu.overview") }}
      </h4>
      <div class="w-full sm:w-64">
        <Datepicker
          hideInputIcon
          autoApply
          :enableTimePicker="false"
          utc="false"
          :locale="datepickerLocale"
          @update:modelValue="handleDate"
          v-model="date"
          range
          :preset-ranges="presetRanges"
        >
          <template #yearly="{ label, range, presetDateRange }">
            <span @click="presetDateRange(range)">{{ label }}</span>
          </template>
        </Datepicker>
      </div>
    </div>
    <div class="row">
      <div class="col-12 sm:col-6 xl:col-3">
        <div class="flex items-center gap-4 rounded-lg bg-[#FF4F99] p-4">
          <div
            class="flex h-12 w-12 items-center justify-center rounded-full bg-white"
          >
            <i class="lab lab-total-sale lab-font-size-24 lab-color-pink"></i>
          </div>
          <div>
            <h3 class="font-medium text-white">
              {{ $t("label.total_sales") }}
            </h3>
            <h4 class="text-[22px] font-semibold leading-[34px] text-white">
              {{ total_sales }}
            </h4>
          </div>
        </div>
      </div>
      <div class="col-12 sm:col-6 xl:col-3">
        <div class="flex items-center gap-4 rounded-lg bg-[#8262FE] p-4">
          <div
            class="flex h-12 w-12 items-center justify-center rounded-full bg-white"
          >
            <i
              class="lab lab-total-orders lab-font-size-24 lab-color-portage"
            ></i>
          </div>
          <div>
            <h3 class="font-medium text-white">
              {{ $t("label.total_orders") }}
            </h3>
            <h4 class="text-[22px] font-semibold leading-[34px] text-white">
              {{ total_orders }}
            </h4>
          </div>
        </div>
      </div>

      <div class="col-12 sm:col-6 xl:col-3">
        <div class="flex items-center gap-4 rounded-lg bg-[#ff8600] p-4">
          <div
            class="flex h-12 w-12 items-center justify-center rounded-full bg-white"
          >
            <i
              class="lab lab-total-orders lab-font-size-24 lab-color-orange"
            ></i>
          </div>
          <div>
            <h3 class="font-medium text-white">
              {{ $t("label.total_reservations") }}
            </h3>
            <h4 class="text-[22px] font-semibold leading-[34px] text-white">
              {{ total_orders }}
            </h4>
          </div>
        </div>
      </div>

      <div class="col-12 sm:col-6 xl:col-3">
        <div class="flex items-center gap-4 rounded-lg bg-primary p-4">
          <div
            class="flex h-12 w-12 items-center justify-center rounded-full bg-white"
          >
            <i
              class="lab lab-total-orders lab-font-size-24 lab-color-primary"
            ></i>
          </div>
          <div>
            <h3 class="font-medium text-white">
              {{ $t("label.total_offers") }}
            </h3>
            <h4 class="text-[22px] font-semibold leading-[34px] text-white">
              {{ total_orders }}
            </h4>
          </div>
        </div>
      </div>
      <!-- <div class="col-12 sm:col-6 xl:col-3">
        <div class="flex items-center gap-4 rounded-lg bg-[#567DFF] p-4">
          <div
            class="flex h-12 w-12 items-center justify-center rounded-full bg-white"
          >
            <i
              class="lab lab-total-customers lab-font-size-24 lab-color-cornflower-blue"
            ></i>
          </div>
          <div>
            <h3 class="font-medium text-white">
              {{ $t("label.total_customers") }}
            </h3>
            <h4 class="text-[22px] font-semibold leading-[34px] text-white">
              {{ total_customers }}
            </h4>
          </div>
        </div>
      </div>
      <div class="col-12 sm:col-6 xl:col-3">
        <div class="flex items-center gap-4 rounded-lg bg-[#A953FF] p-4">
          <div
            class="flex h-12 w-12 items-center justify-center rounded-full bg-white"
          >
            <i
              class="lab lab-total-menu-items lab-font-size-24 lab-color-heliotrope"
            ></i>
          </div>
          <div>
            <h3 class="font-medium text-white">
              {{ $t("label.total_menu_items") }}
            </h3>
            <h4 class="text-[22px] font-semibold leading-[34px] text-white">
              {{ total_menu_items }}
            </h4>
          </div>
        </div>
      </div> -->
    </div>
  </div>
</template>
