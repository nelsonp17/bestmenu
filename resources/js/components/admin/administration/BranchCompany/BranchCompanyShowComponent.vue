<script setup>
import { reactive, computed, onMounted } from "vue";
import { useRoute } from "vue-router";
import { useI18n } from "vue-i18n";
import LoadingComponent from "../../components/LoadingComponent.vue";
import statusEnum from "../../../../enums/modules/statusEnum";
// import alertService from "../../../../services/alertService";
import appService from "../../../../services/appService";
import { useBranchStore } from "@/stores/branch"; // Assuming this is the correct path, or use "@/stores/branch"
import { useGlobalStateStore } from "@/stores";

const route = useRoute();
const { t } = useI18n();
const $t = t; // To match the example's usage of $t

const globalState = useGlobalStateStore();
const branchStore = useBranchStore();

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

const branch = computed(() => {
  return branchStore.show;
});

onMounted(async () => {
  globalState.isLoading = false;

})

// onMounted(async () => {
//     loading.isActive = true;
//     try {
//         const res = await branchStore.fetchShow(route.params.id);
//     } catch (error) {
//         // console.error("Failed to load branch data:", error); // Optional: for debugging
//         // alertService.error(error); // If you decide to use alertService
//     } finally {
//         loading.isActive = false;
//     }
// });

const statusClass = (status) => {
  return appService.statusClass(status);
};
</script>

<template>
  <LoadingComponent :props="loading" />

  <div class="db-card">
    <div class="db-card-header">
      <h3 class="db-card-title">{{ $t("label.branch_id") }}</h3>
    </div>
    <div class="db-card-body">
      <div class="row">
        <div class="col-12">
          <ul class="db-list single">
            <li class="db-list-item">
              <span class="db-list-item-title">{{ $t("label.name") }}</span>
              <span class="db-list-item-text">{{ branch.name }}</span>
            </li>
            <!-- <li class="db-list-item">
                            <span class="db-list-item-title">{{
                                $t("label.latitude")
                            }}</span>
                            <span class="db-list-item-text">{{
                                branch.latitude
                            }}</span>
                        </li>
                        <li class="db-list-item">
                            <span class="db-list-item-title">{{
                                $t("label.longitude")
                            }}</span>
                            <span class="db-list-item-text">{{
                                branch.longitude
                            }}</span>
                        </li> -->
            <li class="db-list-item">
              <span class="db-list-item-title">{{ $t("label.email") }}</span>
              <span class="db-list-item-text">{{ branch.email }}</span>
            </li>
            <li class="db-list-item">
              <span class="db-list-item-title">{{ $t("label.phone") }}</span>
              <span class="db-list-item-text">{{ branch.phone }}</span>
            </li>
            <li class="db-list-item">
              <span class="db-list-item-title">{{ $t("label.country") }}</span>
              <span class="db-list-item-text">{{ branch.country }}</span>
            </li>
            <li class="db-list-item">
              <span class="db-list-item-title">{{ $t("label.state") }}</span>
              <span class="db-list-item-text">{{ branch.state }}</span>
            </li>
            <li class="db-list-item">
              <span class="db-list-item-title">{{ $t("label.city") }}</span>
              <span class="db-list-item-text">{{ branch.city }}</span>
            </li>

            <li class="db-list-item">
              <span class="db-list-item-title">{{ $t("label.zip_code") }}</span>
              <span class="db-list-item-text">{{ branch.zip_code }}</span>
            </li>
            <li class="db-list-item">
              <span class="db-list-item-title">{{ $t("label.address") }}</span>
              <span class="db-list-item-text">{{ branch.address }}</span>
            </li>
            <li class="db-list-item">
              <span class="db-list-item-title">{{ $t("label.status") }}</span>
              <span class="db-list-item-text">
                <span :class="statusClass(branch.status)" class="db-badge">{{
                  enums.statusEnumArray[branch.status]
                }}</span>
              </span>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</template>
