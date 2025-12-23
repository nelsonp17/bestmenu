<script setup>
import { reactive, computed, onMounted } from "vue";
import LoadingComponent from "../components/LoadingComponent.vue";
import statusReserveEnum from "@/enums/modules/reserveStatusEnum";
import { useI18n } from "vue-i18n";
import { useReserveStore } from "@/stores";
import { useRoute } from "vue-router";

const { t: $t } = useI18n();
const route = useRoute();
const reserveStore = useReserveStore();

const loading = reactive({
  isActive: false,
});

const enums = reactive({
  statusReserveEnum: statusReserveEnum,
  reserveStatusEnumArray: {
    [statusReserveEnum.PENDING]: $t("label.pending"),
    [statusReserveEnum.CANCELLED]: $t("label.canceled"),
    [statusReserveEnum.COMPLETED]: $t("label.completed"),
  },
});

const reserve = computed(() => reserveStore.show);

onMounted(() => {
  loading.isActive = true;
  reserveStore
    .showReserve(route.params.id)
    .then(() => {
      loading.isActive = false;
    })
    .catch(() => {
      loading.isActive = false;
    });
  loading.isActive = true;
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <div class="col-12">
    <div class="mb-4 grid grid-cols-1 sm:mb-0 sm:grid-cols-1">
      <div type="button" class="db-tabBtn active" data-tab="#information">
        <i class="lab lab-information lab-font-size-16"></i>
        {{ $t("label.information") }}
      </div>
    </div>

    <div class="db-tabDiv active" id="information" v-if="reserve">
      <div class="row py-2">
        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.date")
            }}</span>
            <span class="db-list-item-text w-full sm:w-1/2">{{
              reserve.date
            }}</span>
          </div>
        </div>

        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.time")
            }}</span>
            <span class="db-list-item-text w-full sm:w-1/2">{{
              reserve.time
            }}</span>
          </div>
        </div>

        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.diners")
            }}</span>
            <span class="db-list-item-text w-full sm:w-1/2">{{
              reserve.number_diners
            }}</span>
          </div>
        </div>

        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.table")
            }}</span>
            <!-- <span class="db-list-item-text w-full sm:w-1/2">{{ reserve.dining_table.table_number }}  ({{ reserve.dining_table.zone_name }})</span> -->
          </div>
        </div>

        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.client")
            }}</span>
            <span class="db-list-item-text w-full sm:w-1/2">{{
              reserve.user_name
            }}</span>
          </div>
        </div>

        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.phone")
            }}</span>
            <span class="db-list-item-text w-full sm:w-1/2">{{
              reserve.phone
            }}</span>
          </div>
        </div>

        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.status")
            }}</span>
            <span class="db-list-item-text w-full sm:w-1/2">{{
              enums.reserveStatusEnumArray[reserve.state]
            }}</span>
          </div>
        </div>

        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.observations_client")
            }}</span>
            <span class="db-list-item-text w-full sm:w-1/2">{{
              reserve.client_observation || ""
            }}</span>
          </div>
        </div>

        <div class="col-12 sm:col-6 !py-1.5">
          <div class="db-list-item p-0">
            <span class="db-list-item-title w-full sm:w-1/2">{{
              $t("label.restaurant_response")
            }}</span>
            <span class="db-list-item-text w-full sm:w-1/2">{{
              reserve.answer
            }}</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
