<script setup>
import SmModalCreateComponent from "../../components/buttons/SmModalCreateComponent.vue";
import LoadingComponent from "../../components/LoadingComponent.vue";
import appService from "../../../../services/appService";
import { useRoleStore } from "@/stores";
import { useI18n } from "vue-i18n";
import { reactive, ref, onMounted } from "vue";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";

const { t: $t } = useI18n();

const definedComponentProps = defineProps({
  props: {
    type: Object,
    required: true,
  },
});

// Reactive state
const loading = reactive({
  isActive: false,
});

const addButton = reactive({
  title: $t("button.add_role"),
});

const errors = ref({});

// Pinia store
const roleStore = useRoleStore();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();

// Methods
const reset = () => {
  appService.modalHide();
  errors.value = {};
  if (definedComponentProps.props && definedComponentProps.props.form) {
    definedComponentProps.props.form = {
      name: "",
    };
  }
};

const save = async () => {
  let res;
  try {
    loading.isActive = true;

    res = await roleStore.save({
      form: definedComponentProps.props.form,
      search: definedComponentProps.props.search,
    });

    appService.modalHide();
    if (definedComponentProps.props && definedComponentProps.props.form) {
      definedComponentProps.props.form = {
        name: "",
      };
    }
    errors.value = {};
  } catch (err) {
    res = err;
  } finally {
    loading.isActive = false;
    toastHandlerTenantStore.handleAlertRes(res);
  }
};

onMounted(() => {
  toastHandlerTenantStore.toastServiceTenant = toastService;
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <SmModalCreateComponent :props="addButton" />

  <div id="modal" class="modal">
    <div class="modal-dialog">
      <div class="modal-header">
        <h3 class="modal-title">{{ $t("menu.role") }}</h3>
        <button
          class="modal-close fa-solid fa-xmark text-xl text-slate-400 hover:text-red-500"
          @click="reset"
        ></button>
      </div>
      <div class="modal-body">
        <form @submit.prevent="save">
          <div class="form-row">
            <div class="form-col-12 sm:form-col-12">
              <label for="name" class="db-field-title required">{{
                $t("label.name")
              }}</label>
              <input
                v-model="props.form.name"
                v-bind:class="errors.name ? 'invalid' : ''"
                type="text"
                id="name"
                class="db-field-control"
              />
              <small class="db-field-alert" v-if="errors.name">{{
                errors.name[0]
              }}</small>
            </div>
            <div class="form-col-12">
              <div class="modal-btns">
                <button
                  type="button"
                  class="modal-btn-outline modal-close"
                  @click="reset"
                >
                  <i class="lab lab-close"></i>
                  <span>{{ $t("button.close") }}</span>
                </button>

                <button type="submit" class="db-btn bg-primary py-2 text-white">
                  <i class="lab lab-save"></i>
                  <span>{{ $t("button.save") }}</span>
                </button>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>
