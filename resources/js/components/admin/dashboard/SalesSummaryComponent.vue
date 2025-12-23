<script setup>
import { ref, onMounted, onBeforeUnmount, computed } from "vue";
import { useI18n } from "vue-i18n";
// import { endOfMonth, startOfMonth, subMonths } from "date-fns"; // Ya no necesario
// import ApexCharts from 'apexcharts'; // Eliminamos esta importación

import LoadingComponent from "../components/LoadingComponent.vue";
import Datepicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";

// Asegúrate de que la ruta al store de Pinia sea correcta
import { useDashboardStore } from "@/stores/dashboard"; // O la ruta correcta a tu store
import { useDatepickerLocale } from "@/utils/composables/useDatepickerLocale";

const { t } = useI18n();
const dashboardStore = useDashboardStore();
const { datepickerLocale } = useDatepickerLocale();

const loading = ref({ isActive: false });
const selectedDate = ref(null);
const totalSales = ref(null);
const avgSalesPerDay = ref(null);
const chartElementRef = ref(null);
const chartInstance = ref(null);

const totalSalesDisplay = computed(() => totalSales.value ?? "...");
const avgSalesPerDayDisplay = computed(() => avgSalesPerDay.value ?? "...");

const fetchAndRenderSalesSummary = async (selectedMonth) => {
  let datePayload = {
    first_date: "",
    last_date: "",
  };

  if (selectedMonth) {
    // Calculamos el primer y último día del mes seleccionado
    const year = selectedMonth.getFullYear();
    const month = selectedMonth.getMonth();
    datePayload.first_date = new Date(year, month, 1);
    datePayload.last_date = new Date(year, month + 1, 0); // Último día del mes
  } else if (selectedDate.value) {
    const year = selectedDate.value.getFullYear();
    const month = selectedDate.value.getMonth();
    datePayload.first_date = new Date(year, month, 1);
    datePayload.last_date = new Date(year, month + 1, 0);
  }

  loading.value.isActive = true;
  try {
    const res = await dashboardStore.fetchSalesSummary(datePayload);
    totalSales.value = res?.data?.data?.total_sales;
    avgSalesPerDay.value = res?.data?.data?.avg_per_day;

    const chartOptions = {
      series: [
        {
          name: t("label.sales"),
          data: res?.data?.data?.per_day_sales || [],
        },
      ],
      chart: {
        type: "area",
        height: 250,
        fontFamily: "inherit",
        parentHeightOffset: 0,
        zoom: { enabled: false },
        toolbar: { show: false },
      },
      xaxis: {
        tooltip: { enabled: false },
        axisBorder: { show: false },
      },
      stroke: {
        width: 3,
        lineCap: "round",
        curve: "smooth",
      },
      colors: ["#FF4F99"],
      grid: { show: false },
      yaxis: { show: false },
      dataLabels: { enabled: false },
      tooltip: {
        theme: "dark",
      },
    };

    if (chartInstance.value) {
      // Destruir el gráfico anterior si existe para evitar problemas de renderizado
      chartInstance.value.destroy();
      chartInstance.value = null;
    }

    if (chartElementRef.value) {
      // Asumimos que ApexCharts está disponible globalmente
      // eslint-disable-next-line no-undef
      chartInstance.value = new ApexCharts(chartElementRef.value, chartOptions);
      await chartInstance.value.render();
    }
  } catch (error) {
    console.error("Error fetching or rendering sales summary:", error);
    totalSales.value = t("error.loading");
    avgSalesPerDay.value = t("error.loading");
    if (chartInstance.value) {
      // Intenta limpiar las series en caso de error, aunque el gráfico podría no estar inicializado
      try {
        await chartInstance.value.updateOptions({ series: [{ data: [] }] });
      } catch (e) {
        console.warn("Could not clear chart series on error:", e);
      }
    }
  } finally {
    loading.value.isActive = false;
  }
};

const handleDateUpdate = (newDate) => {
  selectedDate.value = newDate;
  fetchAndRenderSalesSummary(newDate);
};

onMounted(async () => {
  // Inicializamos con el mes actual
  const today = new Date();
  selectedDate.value = new Date(today.getFullYear(), today.getMonth(), 1);
  await fetchAndRenderSalesSummary(selectedDate.value);
});

onBeforeUnmount(() => {
  if (chartInstance.value) {
    chartInstance.value.destroy();
    chartInstance.value = null;
  }
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <div class="col-12 xl:col-6">
    <div class="db-card">
      <div class="db-card-header">
        <h3 class="db-card-title">
          {{ t("label.total_sales_per_month_year") }}
        </h3>
        <div id="sales-range" class="flex cursor-pointer items-center gap-3">
          <Datepicker
            hideInputIcon
            autoApply
            :enableTimePicker="false"
            :utc="false"
            monthPicker
            :locale="datepickerLocale"
            @update:modelValue="handleDateUpdate"
            v-model="selectedDate"
          />
          <i class="lab lab-calendar lab-font-size-24 lab-color-pink"></i>
        </div>
      </div>
      <div class="db-card-body">
        <ul class="flex gap-11">
          <li>
            <div class="flex items-center gap-2.5">
              <i
                class="lab lab-sale-summary lab-font-size-20 lab-font-color-2"
              ></i>
              <h3 class="text-[22px] font-bold leading-[34px]">
                {{ totalSalesDisplay }}
              </h3>
            </div>
            <p class="text-xs capitalize">{{ t("label.total_sales") }}</p>
          </li>
          <li>
            <div class="flex items-center gap-2.5">
              <i
                class="lab lab-sale-summary lab-font-size-20 lab-font-color-2"
              ></i>
              <h3 class="text-[22px] font-bold leading-[34px]">
                {{ avgSalesPerDayDisplay }}
              </h3>
            </div>
            <p class="text-xs capitalize">{{ t("label.avg_sales_per_day") }}</p>
          </li>
        </ul>
        <div ref="chartElementRef" style="min-height: 250px"></div>
      </div>
    </div>
  </div>
</template>
