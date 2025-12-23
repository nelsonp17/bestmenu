<template>
  <LoadingComponent :props="loading" />
  <SmSidebarModalCreateComponent :props="addButton" />

  <div id="sidebar" class="drawer">
    <div class="drawer-header">
      <h3 class="drawer-title">{{ $t("button.deliveries") }}</h3>
      <button class="fa-solid fa-xmark close-btn" @click="reset"></button>
    </div>
    <div class="drawer-body">
      <form @submit.prevent="save">
        <div class="form-row">
          <div class="form-col-12 sm:form-col-10">
            <label for="food_prep" class="db-field-title required">{{
              $t("label.food_prep")
            }}</label>
            <input
              v-bind:class="errors.name ? 'invalid' : ''"
              type="number"
              id="food_prep"
              class="db-field-control"
            />
          </div>
          <!-- <div class="form-col-2 sm:form-col-2">

                        <label for="food_prep" class="db-field-title">{{$t("button.deliveries")}}</label>
                        <div style="margin-top: 3px;">

                                <Toggle

                                v-model="delivery"
                                />
                            </div>
                    </div> -->

          <div class="col-12">
            <div class="mt-4 flex flex-wrap gap-3">
              <button type="submit" class="db-btn bg-primary py-2 text-white">
                <i class="lab lab-save"></i>
                <span>{{ $t("label.save") }}</span>
              </button>
              <button
                type="button"
                class="modal-btn-outline modal-close"
                @click="reset"
              >
                <i class="lab lab-close"></i>
                <span>{{ $t("button.close") }}</span>
              </button>
            </div>
          </div>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import SmSidebarModalCreateComponent from "./SmSidebarModalCreateComponent.vue";
import VueDatePicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import LoadingComponent from "../../components/LoadingComponent.vue";
import statusEnum from "../../../../enums/modules/statusEnum";
import appService from "../../../../services/appService";
import Toggle from "@vueform/toggle";
import "@vueform/toggle/themes/default.css";
import { ref, reactive } from "vue";
import { useI18n } from "vue-i18n";
import { useTableOrderStore } from "../../../../stores/index.js";

const { t: $t } = useI18n();

const delivery = ref(true);
const loading = reactive({
  isActive: false,
});
const addButton = reactive({
  title: $t("button.add_reserve"),
});
const enums = reactive({
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: $t("label.active"),
    [statusEnum.INACTIVE]: $t("label.inactive"),
  },
});
const image = ref("");
const errors = ref({});
const tableOrderStore = useTableOrderStore();

const reset = () => {
  appService.sideDrawerHide();
};

const save = () => {};
</script>
