<script setup>
import LoadingComponent from "../components/LoadingComponent.vue";
import statusEnum from "../../../enums/modules/statusEnum";
import schedulesEnum from "../../../enums/modules/schedulesEnum.js";
import alertService from "../../../services/alertService";
import { ref, computed, onMounted } from "vue";
import { useRoute } from "vue-router";
import { useI18n } from "vue-i18n";
import { useGlobalStateStore, useStoolsStore } from "@/stores";

const globalState = useGlobalStateStore();
const stoolsStore = useStoolsStore();
const route = useRoute();
const { t: $t } = useI18n();

const loading = ref({
  isActive: false,
});

const enums = ref({
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: $t("label.active"),
    [statusEnum.INACTIVE]: $t("label.inactive"),
  },

  schedulesEnum: schedulesEnum,
  schedulesEnumArray: {
    [schedulesEnum.FLEXIBLE]: $t("label.flexible_schedule"),
    [schedulesEnum.FIXED]: $t("label.fixed_schedule"),
  },
});

const stools = computed(() => {
  return stoolsStore.show;
});

onMounted(async () => {
  globalState.isLoading = true;
  loading.value.isActive = true;

  stoolsStore
    .fetchShow(route.params.id)
    .then((res) => {
      loading.value.isActive = false;
    })
    .catch((error) => {
      loading.value.isActive = false;
      alertService.error(
        error.response?.data?.message || "Error al cargar la mesa",
      );
    });
  globalState.isLoading = false;
});
</script>

<template>
  <LoadingComponent :props="loading" />

  <div class="col-12">
    <div class="mb-4 grid grid-cols-1 sm:mb-0 sm:grid-cols-1">
      <button type="button" class="db-tabBtn active" data-tab="#information">
        <i class="lab lab-information lab-font-size-16"></i>
        {{ $t("label.information") }}
      </button>
    </div>
    <div class="db-tabDiv active" id="information">
      <div class="row py-2">
        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.table_number")
            }}</span>
            <span class="db-list-item-text w-full sm:w-1/2">{{
              stools.table_number
            }}</span>
          </div>
        </div>

        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.zone")
            }}</span>
            <span class="db-list-item-text w-full sm:w-1/2">{{
              stools.zone_name
            }}</span>
          </div>
        </div>

        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.status")
            }}</span>
            <span class="db-list-item-text w-full sm:w-1/2">{{
              enums.statusEnumArray[stools.status]
            }}</span>
          </div>
        </div>

        <div class="col-12 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-text mt-2 w-full">
              <span class="db-list-item-title mt-2">{{
                $t("label.description")
              }}</span
              ><br />
              <span class="mt-2">{{ stools.description }}</span>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
