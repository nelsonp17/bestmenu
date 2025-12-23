<template>
    <LoadingComponent :props="loading" />
    <SmModalCreateComponent :props="addButton" />

    <div id="modal" class="modal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 class="modal-title">{{ $t("menu.menu_food_attributes") }}</h3>
                <button class="modal-close fa-solid fa-xmark text-xl text-slate-400 hover:text-red-500"
                    @click="reset"></button>
            </div>
            <div class="modal-body">
                <form @submit.prevent="save">
                    <div class="form-row">
                        <div class="form-col-12 sm:form-col-6">
                            <label for="name" class="db-field-title required">{{
                                $t("label.name")
                            }}</label>
                            <input v-model="props.form.name" v-bind:class="errors.name ? 'invalid' : ''" type="text"
                                id="name" class="db-field-control" />
                            <small class="db-field-alert" v-if="errors.name">{{
                                errors.name[0]
                            }}</small>
                        </div>

                        <div class="form-col-12 sm:form-col-6">
                            <label class="db-field-title required" for="active">{{ $t("label.status") }}</label>
                            <div class="db-field-radio-group">
                                <div class="db-field-radio">
                                    <div class="custom-radio">
                                        <input :value="enums.statusEnum.ACTIVE" v-model="props.form.status" id="active"
                                            type="radio" class="custom-radio-field" />
                                        <span class="custom-radio-span"></span>
                                    </div>
                                    <label for="active" class="db-field-label">{{ $t("label.active") }}</label>
                                </div>
                                <div class="db-field-radio">
                                    <div class="custom-radio">
                                        <input :value="enums.statusEnum.INACTIVE" v-model="props.form.status"
                                            type="radio" id="inactive" class="custom-radio-field" />
                                        <span class="custom-radio-span"></span>
                                    </div>
                                    <label for="inactive" class="db-field-label">{{ $t("label.inactive") }}</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-col-12">
                            <div class="modal-btns">
                                <button type="button" class="modal-btn-outline modal-close" @click="reset">
                                    <i class="lab lab-close"></i>
                                    <span>{{ $t("button.close") }}</span>
                                </button>

                                <button type="submit" class="db-btn py-2 text-white bg-primary">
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
<script setup>
import { reactive, ref } from "vue";
import { useI18n } from 'vue-i18n';
import SmModalCreateComponent from "../../components/buttons/SmModalCreateComponent.vue";
import LoadingComponent from "../../components/LoadingComponent.vue";
import statusEnum from "../../../../enums/modules/statusEnum";
import alertService from "../../../../services/alertService";
import appService from "../../../../services/appService";
import { useMenuFoodAttributeStore } from "@/stores/menuFoodAttribute"; // Assuming store is named menuFoodAttributeStore.js or similar in @/stores

// Props definition
// The original component declared `props: ["props"]`.
// This means it expects a prop named "props".
// The template uses `props.form.name`, `props.form.status`.
// So, the prop "props" is an object containing a "form" object.
const definedComponentProps = defineProps({
  props: {
    type: Object,
    required: true
  }
});

// i18n
const { t } = useI18n();
// const $t = t; // If $t were used in the script logic, this would make it available.
                // The template will continue to use the globally available $t.

// Pinia store
const menuFoodAttributeStore = useMenuFoodAttributeStore();

// Reactive state (equivalent to data())
const loading = reactive({
  isActive: false,
});

const addButton = reactive({ // Kept as reactive, consistent with original data property
  title: t("button.add_menu_food_attribute"),
});

const enums = { // This doesn't need to be reactive as its content is static after init
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: t("label.active"),
    [statusEnum.INACTIVE]: t("label.inactive"),
  },
};

const errors = ref({});

// Methods (equivalent to methods object)
const reset = () => {
  appService.modalHide();
  // Original Vuex call: this.$store.dispatch("menuFoodAttribute/reset").then().catch();
  // Pinia equivalent: Call the store action. The .then().catch() without callbacks is redundant,
  // so we just call the action.
  menuFoodAttributeStore.reset();
  errors.value = {};
  // Mutating a property of the object passed as a prop, as per original logic: this.$props.props.form = ...
  if (definedComponentProps.props) {
    definedComponentProps.props.form = {
      name: "",
      status: statusEnum.ACTIVE,
    };
  }
};

const save = () => {
  try {
    // Original Vuex call: const tempId = this.$store.getters["menuFoodAttribute/temp"].temp_id;
    // Pinia equivalent: Access the state directly or via a getter if defined in the store.
    // Assuming 'temp' is a state property or getter in the Pinia store.
    const tempId = menuFoodAttributeStore.temp.temp_id;
    loading.isActive = true;
    // Original Vuex call: this.$store.dispatch("menuFoodAttribute/save", this.props)
    // Pinia equivalent: Call the store action with the prop value.
    menuFoodAttributeStore.save(definedComponentProps.props).then((res) => {
      appService.modalHide();
      loading.isActive = false;
      alertService.successFlip(
        tempId === null ? 0 : 1, // Original logic for flip argument
        t("menu.menu_food_attributes")
      );
      if (definedComponentProps.props) {
        definedComponentProps.props.form = {
          name: "",
          status: statusEnum.ACTIVE,
        };
      }
      errors.value = {};
    }).catch((err) => {
      loading.isActive = false;
      errors.value = err.response.data.errors;
    });
  } catch (err) { // Catches synchronous errors from code before .then/.catch, as per original logic
    loading.isActive = false;
    alertService.error(err);
  }
};
</script>
