<script setup>
import LoadingComponent from "../components/LoadingComponent.vue";
import Datepicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import { ref, reactive, onMounted, computed } from "vue";
// import { endOfMonth, endOfYear, startOfMonth, startOfYear, subMonths, subYears } from "date-fns"; // Ya no necesario
import { useDashboardStore } from "@/stores/dashboard";
import { useI18n } from "vue-i18n";
import { useDatepickerLocale } from "@/utils/composables/useDatepickerLocale";

const loading = reactive({
  isActive: false,
});

const selectedDate = ref(null);

const dashboardStore = useDashboardStore();
const { datepickerLocale } = useDatepickerLocale();

const customerStates = (selectedDay) => {
  let dateData = {
    first_date: "",
    last_date: "",
  };

  if (selectedDay) {
    dateData.first_date = selectedDay;
    dateData.last_date = selectedDay;
  } else if (selectedDate.value) {
    dateData.first_date = selectedDate.value;
    dateData.last_date = selectedDate.value;
  }

  loading.isActive = true;

  dashboardStore
    .fetchCustomerStates({
      first_date: dateData.first_date,
      last_date: dateData.last_date,
    })
    .then((res) => {
      let options = {
        series: [
          {
            name: this.$t("menu.customers"),
            data: res.data.data.total_customers,
          },
        ],
        chart: {
          type: "bar",
          height: 300,
          parentHeightOffset: 0,
          zoom: { enabled: false },
          toolbar: { show: false },
        },
        plotOptions: {
          bar: {
            horizontal: false,
            columnWidth: "40%",
            endingShape: "rounded",
          },
        },
        stroke: {
          show: true,
          width: 2,
          colors: ["#567DFF"],
        },
        xaxis: {
          categories: res.data.data.times,
        },
        fill: {
          opacity: 1,
        },
        tooltip: {
          style: {
            fontSize: "14px",
            fontFamily: "inherit",
          },
        },
        colors: ["#567DFF"],
        grid: { show: false },
        yaxis: { show: false },
        dataLabels: { enabled: false },
      };

      let chart = new ApexCharts(
        document.querySelector("#column-chart"),
        options,
      );
      chart.render();
      if (dateData.first_date !== "" && dateData.last_date !== "") {
        chart.updateSeries([{ data: res.data.data.total_customers }]);
      }
      loading.isActive = false;
    })
    .catch((err) => {
      loading.isActive = false;
    });
};

onMounted(() => {
  selectedDate.value = new Date();
  customerStates(selectedDate.value);
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <div class="col-12 xl:col-6">
    <div class="db-card">
      <div class="db-card-header">
        <h3 class="db-card-title">
          {{ $t("label.total_orders_per_hour_day") }}
        </h3>
        <div id="customer-range" class="flex cursor-pointer items-center gap-3">
          <Datepicker
            hideInputIcon
            autoApply
            :enableTimePicker="false"
            utc="false"
            :locale="datepickerLocale"
            @update:modelValue="customerStates"
            v-model="selectedDate"
          />
          <i class="lab lab-calendar lab-font-size-24 lab-color-pink"></i>
        </div>
      </div>
      <div class="db-card-body">
        <div id="column-chart"></div>
      </div>
    </div>
  </div>
</template>
