<script setup>
import { ref, reactive, computed, watch, onMounted } from "vue";
import LoadingComponent from "../../components/LoadingComponent.vue";
import { Calendar, DatePicker } from "v-calendar";
import "v-calendar/style.css";
import { useScreens } from "vue-screen-utils";
import {
  useDaysOffStore,
  useBackendGlobalStateStore,
  useGlobalStateStore,
} from "@/stores"; // Assuming this store exists

const { mapCurrent } = useScreens({
  xs: "0px",
  sm: "640px",
  md: "768px",
  lg: "1024px",
});
const columns = mapCurrent({ lg: 3 }, 1);

// Pinia stores
const backendGlobalStateStore = useBackendGlobalStateStore();
const daysOffStore = useDaysOffStore();
const globalState = useGlobalStateStore();

// Reactive state (equivalent to data())
const loading = reactive({
  isActive: true,
});

const date = ref(new Date()); // v-model for Calendar, initialize as needed

const disabledDates = reactive([
  {
    repeat: {
      weekdays: [], // This will be populated from the store
    },
  },
]);

const attributes = reactive([
  {
    highlight: {
      color: "red",
      fillMode: "outline",
    },
    dates: [], // This will be populated from the store and user interaction
  },
]);

// Computed properties
const branch = computed(() => backendGlobalStateStore.branchShow);

// Watchers
watch(branch, (newValue, oldValue) => {
  if (newValue && newValue.id !== undefined) {
    list();
  }
});

// Lifecycle hooks
onMounted(async () => {
  globalState.isLoading = true;
  await list();
  globalState.isLoading = false;
});

// Methods
const list = async () => {
  if (!branch.value || branch.value.id === undefined) return;
  globalState.isLoading = true;
  try {
    loading.isActive = true;
    const res = await daysOffStore.fetchLists(branch.value.id);

    if (res.data && res.data.data && res.data.data.length > 0) {
      // Ensure disabledDates[0] and its properties exist before assignment
      if (!disabledDates[0]) {
        disabledDates.push({ repeat: { weekdays: [] } });
      } else if (!disabledDates[0].repeat) {
        disabledDates[0].repeat = { weekdays: [] };
      }

      const workingDays = res.data.data[0].days; // e.g., [2, 3, 4, 5, 6, 7] for Mon-Sat
      const allWeekdays = [1, 2, 3, 4, 5, 6, 7]; // Sun-Sat
      const nonWorkingDays = allWeekdays.filter(
        (day) => !workingDays.includes(day),
      );
      disabledDates[0].repeat.weekdays = nonWorkingDays;

      const newDates = [];
      res.data.data[0].dates.forEach((element) => {
        const dateSplit = element.split("-");
        // Month is 0-indexed in JavaScript Date constructor
        const newDate = new Date(
          parseInt(dateSplit[0]),
          parseInt(dateSplit[1]) - 1,
          parseInt(dateSplit[2]),
        );
        newDates.push(newDate);
      });
      // Ensure attributes[0] and its properties exist before assignment
      if (!attributes[0]) {
        attributes.push({
          highlight: { color: "red", fillMode: "outline" },
          dates: [],
        });
      } else if (!attributes[0].dates) {
        attributes[0].dates = [];
      }
      attributes[0].dates = newDates; // Replace the array to ensure reactivity updates
    }
  } catch (error) {
    console.error("Error in list method:", error);
  } finally {
    loading.isActive = false;
    globalState.isLoading = false;
  }
};

const onDayClick = async (value) => {
  if (value.isDisabled) return;

  // Ensure attributes[0] and its properties exist
  if (!attributes[0] || !attributes[0].highlight || !attributes[0].dates) {
    console.error("Attributes not properly initialized for onDayClick");
    // Initialize if necessary, though `list` should handle this
    if (!attributes[0]) {
      attributes.push({
        highlight: { color: "red", fillMode: "outline" },
        dates: [],
      });
    } else {
      if (!attributes[0].highlight)
        attributes[0].highlight = { color: "red", fillMode: "outline" };
      if (!attributes[0].dates) attributes[0].dates = [];
    }
  }

  const redObject = attributes.find(
    (item) => item.highlight && item.highlight.color === "red",
  );

  if (!redObject) {
    console.error("Red highlight object not found in attributes.");
    return;
  }

  const sameDate = redObject.dates.find(
    (item) => item.getTime() === value.date.getTime(),
  );

  globalState.isLoading = true;
  try {
    if (!sameDate) {
      const form = new FormData();
      form.append("date", value.id); // value.id is typically YYYY-MM-DD
      form.append("color", "red");

      if (!branch.value || branch.value.id === undefined) {
        console.error("Branch ID is undefined in onDayClick");
        globalState.isLoading = false;
        return;
      }
      await daysOffStore.save({ payload: form, branch: branch.value.id });
      redObject.dates.push(value.date); // Add to the reactive array
    } else {
      await daysOffStore.destroy(value.id); // value.id is the date string
      // Filter dates by creating a new array for reactivity
      redObject.dates = redObject.dates.filter(
        (item) => item.getTime() !== value.date.getTime(),
      );
    }
  } catch (error) {
    console.error("Error in onDayClick:", error);
    // Potentially show an error to the user via alertService if it exists and is appropriate
  } finally {
    globalState.isLoading = false;
  }
};
</script>

<template>
  <LoadingComponent :props="loading" />
  <h1>
    Days off
    <!-- This h1 was outside the div, kept it as is -->
  </h1>
  <div style="padding: 5%">
    <Calendar
      transparent
      :min-date="new Date()"
      :rows="3"
      :columns="columns"
      v-model="date"
      :attributes="attributes"
      :disabled-dates="disabledDates"
      @dayclick="onDayClick"
      expanded
    />
    <!-- <VCalendar transparent borderless /> -->
  </div>
</template>

<style scoped>
:deep(.vc-disabled) {
  /* Estilos para fechas deshabilitadas - amarillo indica días sin atención que pueden seleccionarse */
  /* color: yellow !important;
  background-color: #fcfc4f !important; */
}
</style>
