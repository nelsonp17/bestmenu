<script setup>
import statusEnum from "../../../enums/modules/statusEnum";
import labelEnum from "../../../enums/modules/labelEnum";
import alertService from "../../../services/alertService";
import appService from "../../../services/appService";
import PaginationTextComponent from "../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../components/pagination/PaginationSMBox.vue";
import { ref, reactive, computed, onMounted, watch } from "vue";
import { useEmployeeStore, useGlobalStateStore } from "@/stores";
import { useRoute } from "vue-router";
import { useI18n } from "vue-i18n";
import EmployeeEditComponent from "./EmployeeEditComponent.vue";

const { t: $t } = useI18n();

const employeeStore = useEmployeeStore();
const route = useRoute();
const globalStateStore = useGlobalStateStore();

const enums = reactive({
  statusEnum: statusEnum,
  labelEnum: labelEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: $t("label.active"),
    [statusEnum.INACTIVE]: $t("label.inactive"),
  },
});

const password = reactive({
  props: {
    form: {
      password: "",
      password_confirmation: "",
    },
  },
  errors: {},
});

const disabledPasswordButton = ref(true);
const showPassword = ref(false);
const showPasswordConfirmation = ref(false);

const defaultImage = ref(null);
const previewImage = ref(null);
const uploadButton = ref(true);
const resetButton = ref(false);
const saveButton = ref(false);
const imageProperty = ref(null);

const search = reactive({
  paginate: 1,
  page: 1,
  per_page: 9,
  order_column: "id",
});

const employee = computed(() => {
  return employeeStore.show;
});

const myOrders = computed(() => {
  return employeeStore.myOrders;
});

const orderPagination = computed(() => {
  return employeeStore.orderPagination;
});

const orderPage = computed(() => {
  return employeeStore.orderPage;
});

// Computed para habilitar/deshabilitar el botón de cambiar contraseña
const canChangePassword = computed(() => {
  const form = password.props.form;
  return (
    form.password &&
    form.password.length >= 6 &&
    form.password_confirmation &&
    form.password === form.password_confirmation &&
    Object.keys(password.errors).length === 0
  );
});

// Watcher para habilitar/deshabilitar el botón en tiempo real
watch(
  () => password.props.form,
  () => {
    disabledPasswordButton.value = !canChangePassword.value;
  },
  { deep: true },
);

const textShortener = (text, number = 30) => {
  return appService.textShortener(text, number);
};

const orderStatusClass = (status) => {
  return appService.orderStatusClass(status);
};

const clearPasswordError = (fieldName) => {
  if (password.errors[fieldName]) {
    delete password.errors[fieldName];
  }
};

const togglePasswordVisibility = () => {
  showPassword.value = !showPassword.value;
};

const togglePasswordConfirmationVisibility = () => {
  showPasswordConfirmation.value = !showPasswordConfirmation.value;
};

const validatePasswordForm = () => {
  password.errors = {};

  // Validar contraseña
  if (
    !password.props.form.password ||
    password.props.form.password.trim() === ""
  ) {
    password.errors.password = [$t("error.required")];
  } else if (password.props.form.password.length < 6) {
    password.errors.password = [$t("error.password_min_length")];
  }

  // Validar confirmación de contraseña
  if (
    !password.props.form.password_confirmation ||
    password.props.form.password_confirmation.trim() === ""
  ) {
    password.errors.password_confirmation = [$t("error.required")];
  } else if (
    password.props.form.password !== password.props.form.password_confirmation
  ) {
    password.errors.password_confirmation = [$t("error.password_confirmation")];
  }

  // Retorna true si no hay errores
  return Object.keys(password.errors).length === 0;
};

const changePreviewImage = (e) => {
  if (e.target.files[0]) {
    previewImage.value = URL.createObjectURL(e.target.files[0]);
    saveButton.value = true;
    resetButton.value = true;
  }
};

const resetPreviewImage = () => {
  imageProperty.value.value = null;
  previewImage.value = defaultImage.value;
  saveButton.value = false;
  resetButton.value = false;
};

const orderLists = async (page = 1) => {
  search.page = page;
  try {
    await employeeStore.fetchMyOrders({
      id: route.params.id,
      search: search,
    });
  } catch (err) {
    console.log(err);
  }
};

const saveImage = async () => {
  if (imageProperty.value.files[0]) {
    try {
      const formData = new FormData();
      formData.append("image", imageProperty.value.files[0]);
      await employeeStore.changeImage({
        id: route.params.id,
        form: formData,
      });
      alertService.success($t("message.photo_update"));
      defaultImage.value = employeeStore.show.image;
      previewImage.value = employeeStore.show.image;
      imageProperty.value.value = null;
      saveButton.value = false;
      resetButton.value = false;
    } catch (err) {
      imageErrors = err.response.data.errors;
    }
  }
};

const changePassword = async () => {
  // Validar formulario antes de enviar
  if (!validatePasswordForm()) {
    return;
  }

  try {
    const tempId = employeeStore.temp.temp_id;
    disabledPasswordButton.value = true;

    await employeeStore.changePassword({
      form: password.props.form,
      id: route.params.id,
    });

    alertService.successInfo(
      tempId === null ? 0 : 1,
      $t("message.password_update"),
    );

    // Limpiar formulario después del éxito
    password.props.form = {
      password: "",
      password_confirmation: "",
    };
    password.errors = {};
    disabledPasswordButton.value = true;
  } catch (err) {
    disabledPasswordButton.value = false;

    // Manejar errores del servidor
    if (err.response?.data?.errors) {
      password.errors = err.response.data.errors;
    } else {
      alertService.error(
        err.response?.data?.message || $t("error.something_went_wrong"),
      );
    }
  }
};

onMounted(async () => {
  try {
    globalStateStore.isLoading = true;
    await employeeStore.fetchShow(route.params.id);

    defaultImage.value = employeeStore.show.image;
    previewImage.value = employeeStore.show.image;
  } catch (error) {
    console.log(error);
  } finally {
    globalStateStore.isLoading = false;
  }
  await orderLists();
});
</script>

<template>
  <div class="col-12" v-if="Object.entries(employee).length > 0">
    <div class="mb-8 rounded-xl bg-white p-6 shadow-xs">
      <div class="flex flex-wrap gap-4 sm:gap-6">
        <img
          class="h-[120px] w-[120px] rounded-lg object-cover"
          :src="previewImage"
          alt="avatar"
        />
        <div>
          <h3
            class="font-rubik text-[26px] font-semibold capitalize leading-[40px]"
          >
            {{ textShortener(employee.name, 20) }}
          </h3>
          <label
            class="mb-[22px] rounded bg-[#FFF5DE] p-0.5 px-2 font-rubik text-[10px] font-medium uppercase leading-4 text-[#E89806]"
          >
            {{ $t(`label.${employee.role}`) }}
          </label>
          <form @submit.prevent="saveImage">
            <div class="flex gap-3 md:gap-4">
              <label
                for="photo"
                class="db-btn relative h-[38px] cursor-pointer bg-primary text-white shadow-[0px_6px_10px_rgba(23,_114,_255,_0.24)]"
              >
                <i class="lab lab-upload-image"></i>
                <span class="hidden sm:inline-block">{{
                  $t("button.upload_new_photo")
                }}</span>
                <input
                  v-if="uploadButton"
                  @change="changePreviewImage"
                  ref="imageProperty"
                  accept="image/png, image/jpeg, image/jpg"
                  type="file"
                  id="photo"
                  class="absolute left-0 top-0 -z-10 h-full w-full opacity-0"
                />
              </label>
              <button
                v-if="saveButton"
                type="submit"
                class="db-btn h-[38px] bg-[#1AB759] text-white shadow-[0px_6px_10px_rgba(26,_183,_89,_0.24)]"
              >
                <i class="lab lab-tick-circle-2"></i>
                <span class="hidden sm:inline-block">{{
                  $t("button.save")
                }}</span>
              </button>
              <button
                v-if="resetButton"
                @click="resetPreviewImage"
                type="button"
                class="db-btn-outline h-[38px] !border-[#FB4E4E] !bg-white !text-[#FB4E4E] shadow-[0px_6px_10px_rgba(251,_78,_78,_0.24)]"
              >
                <i class="lab lab-reset"></i>
                <span class="hidden sm:inline-block">{{
                  $t("button.reset")
                }}</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <div
      class="mb-6 flex flex-col items-start gap-1.5 sm:flex-row sm:items-center"
    >
      <button
        type="button"
        data-tab="#profile"
        class="profile-tabBtn active inline-flex h-[38px] w-full items-center justify-start gap-2 rounded-md stroke-[#6E7191] px-4 py-2 text-[#6E7191] sm:w-fit sm:justify-center"
      >
        <i class="lab lab-user-line"></i>
        <span class="text-sm capitalize">{{ $t("button.profile") }}</span>
      </button>
      <button
        type="button"
        data-tab="#security"
        class="profile-tabBtn inline-flex h-[38px] w-full items-center justify-start gap-2 rounded-md stroke-[#6E7191] px-4 py-2 text-[#6E7191] sm:w-fit sm:justify-center"
      >
        <i class="lab lab-unlock"></i>
        <span class="text-sm capitalize">{{ $t("button.security") }}</span>
      </button>
      <button
        type="button"
        data-tab="#orders"
        class="profile-tabBtn inline-flex h-[38px] w-full items-center justify-start gap-2 rounded-md stroke-[#6E7191] px-4 py-2 text-[#6E7191] sm:w-fit sm:justify-center"
      >
        <i class="lab lab-reserve-line"></i>
        <span class="text-sm capitalize">{{ $t("button.my_orders") }}</span>
      </button>
    </div>

    <!-- Vista de información del trabajador -->
    <div id="profile" class="profile-tabDiv active">
      <div class="db-card">
        <div class="db-card-header">
          <h3 class="db-card-title">{{ $t("label.basic_info") }}</h3>
        </div>
        <div class="db-card-body mb-20">
          <EmployeeEditComponent :employee="employee" />
        </div>
      </div>
    </div>

    <!-- Vista para cambiar contraseña del trabajador -->
    <div id="security" class="profile-tabDiv">
      <div class="db-card">
        <div class="db-card-header">
          <h3 class="db-card-title">{{ $t("label.change_password") }}</h3>
        </div>
        <div class="db-card-body">
          <form @submit.prevent="changePassword">
            <div class="form-row">
              <div class="form-col-12 sm:form-col-6">
                <label for="password" class="db-field-title required">{{
                  $t("label.new_password")
                }}</label>
                <div class="relative">
                  <input
                    v-model="password.props.form.password"
                    v-bind:class="password.errors.password ? 'invalid' : ''"
                    :type="showPassword ? 'text' : 'password'"
                    id="password"
                    class="db-field-control pr-10"
                    autocomplete="off"
                    @input="clearPasswordError('password')"
                    placeholder="Mínimo 6 caracteres"
                  />
                  <button
                    type="button"
                    @click="togglePasswordVisibility"
                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600"
                  >
                    <i
                      :class="showPassword ? 'lab lab-close' : 'lab lab-view'"
                      class="lab-font-size-16"
                    ></i>
                  </button>
                </div>
                <small class="db-field-alert" v-if="password.errors.password">{{
                  password.errors.password[0]
                }}</small>
              </div>

              <div class="form-col-12 sm:form-col-6">
                <label
                  for="password_confirmation"
                  class="db-field-title required"
                  >{{ $t("label.confirm_password") }}</label
                >
                <div class="relative">
                  <input
                    v-model="password.props.form.password_confirmation"
                    v-bind:class="
                      password.errors.password_confirmation ? 'invalid' : ''
                    "
                    :type="showPasswordConfirmation ? 'text' : 'password'"
                    id="password_confirmation"
                    class="db-field-control pr-10"
                    autocomplete="off"
                    @input="clearPasswordError('password_confirmation')"
                  />
                  <button
                    type="button"
                    @click="togglePasswordConfirmationVisibility"
                    class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600"
                  >
                    <i
                      :class="
                        showPasswordConfirmation
                          ? 'lab lab-close'
                          : 'lab lab-view'
                      "
                      class="lab-font-size-16"
                    ></i>
                  </button>
                </div>
                <small
                  class="db-field-alert"
                  v-if="password.errors.password_confirmation"
                  >{{ password.errors.password_confirmation[0] }}</small
                >
              </div>

              <div class="form-col-12">
                <div class="flex flex-wrap gap-3">
                  <button
                    type="submit"
                    class="db-btn py-2 text-white"
                    :class="
                      disabledPasswordButton
                        ? 'cursor-not-allowed bg-gray-400'
                        : 'bg-primary'
                    "
                    :disabled="disabledPasswordButton"
                    :title="
                      disabledPasswordButton
                        ? 'Complete todos los campos correctamente'
                        : ''
                    "
                  >
                    <i class="lab lab-save"></i>
                    <span>{{ $t("label.save") }}</span>
                  </button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Vista de ordenes del trabajador -->
    <div id="orders" class="profile-tabDiv">
      <div class="db-card">
        <div class="db-card-header">
          <h3 class="db-card-title">{{ $t("label.orders") }}</h3>
        </div>
        <div class="db-card-body">
          <div class="row">
            <div
              class="col-12 md:col-6 lg:col-6 xl:col-4"
              v-if="myOrders.length > 0"
              v-for="order in myOrders"
              :key="order"
            >
              <div
                class="flex w-full items-center gap-5 rounded-lg border border-[#EFF0F6] px-3 py-2"
              >
                <i
                  class="lab lab-reserve lab-font-size-24 lab-font-color-2"
                ></i>
                <div class="w-full">
                  <div class="mb-1 flex items-center gap-4">
                    <p class="font-rubik text-sm leading-6">
                      {{ $t("label.order_id") }}:
                      <span class="text-heading"
                        >#{{ order.order_serial_no }}</span
                      >
                    </p>
                    <span
                      class="rounded-full bg-[#BDEFFF] px-2 py-0.5 font-rubik text-[10px] capitalize leading-4 text-heading"
                      :class="orderStatusClass(order.status)"
                    >
                      {{ order.status_name }}
                    </span>
                  </div>
                  <p class="mb-0.5 font-rubik text-xs font-light">
                    {{ order.order_items }} {{ $t("label.items") }}
                  </p>
                  <p class="mb-1 font-rubik text-xs font-light">
                    {{ order.order_datetime }}
                  </p>
                  <div class="flex items-center justify-between">
                    <p
                      class="font-rubik text-sm capitalize leading-6 text-heading"
                    >
                      {{ $t("label.total") }}:
                      <span class="font-medium">{{
                        order.total_currency_price
                      }}</span>
                    </p>
                    <router-link
                      :to="{
                        name: 'admin.employees.order.details',
                        params: { id: $route.params.id, orderId: order.id },
                      }"
                      class="flex items-center gap-1.5 font-rubik text-[10px] font-medium leading-4 text-primary"
                    >
                      {{ $t("label.see_order_details") }}
                      <i class="lab lab-arrow-right lab-font-size-13"></i>
                    </router-link>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div
          class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-6"
        >
          <PaginationSMBox :pagination="orderPagination" :method="orderLists" />
          <div
            class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between"
          >
            <PaginationTextComponent :props="{ page: orderPage }" />
            <PaginationBox :pagination="orderPagination" :method="orderLists" />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
