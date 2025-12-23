<script setup>
import { ref, reactive, computed, onBeforeMount, onMounted } from "vue";
import { useRouter } from "vue-router";
import { useI18n } from "vue-i18n";
import LoadingComponent from "../components/LoadingComponent.vue";
import alertService from "../../../services/alertService";
import { useFrontendSettingStore } from "@/stores/frontend/frontendSetting";
import { useAuthStore } from "@/stores/auth"; // Asumo que tienes un store de autenticación
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import axios from "axios";
import { useGlobalStateStore } from "@/stores";

const router = useRouter();
const { t } = useI18n();

const frontendSettingStore = useFrontendSettingStore();
const authStore = useAuthStore();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const toastService = useToastServiceTenant();
const globalState = useGlobalStateStore();


const latestAndroidAppVersion = ref(null);
const latestIosAppVersion = ref(null);

const loading = reactive({
  isActive: false,
});

const form = ref({
  email: "",
  password: "",
});

const errors = ref({});

// const deferredPrompt = ref(null); // Si necesitas reactivar esta funcionalidad

// created() logic - si necesitas reactivar esta funcionalidad
// onBeforeMount(() => {
//     window.addEventListener("beforeinstallprompt", (event) => {
//         event.preventDefault();
//         deferredPrompt.value = event;
//     });
// });

const theme = computed(() => frontendSettingStore.theme);

// onBeforeMount(async () => {
//   // verifico que el access por token desde el superadmin
//   setTimeout(()=> {
//     if (window.ACCESS) {
//       try {
//         authStore.access(window.ACCESS); // Asume que 'access' es una acción en tu authStore
//         router.push({ name: "admin.dashboard" });
//       } catch (error) {
//         console.error("Error during token access:", error);
//         alertService.error(t("message.error_occurred")); // O un mensaje más específico
//       }
//     }
//   }, 2000);
// });

const login = async () => {
  let res;
  loading.isActive = true;
  errors.value = {}; // Limpiar errores previos
  globalState.isLoading = true;

  try {
    res = await authStore.login(form.value);
    if (res.status === 200 || res.status === 201) {
      router.push({ name: "admin.dashboard" });
    }
  } catch (err) {
    res = err;
  } finally {
    loading.isActive = false;
    console.log(res?.response?.data?.errors?.validation);
    if(res?.response?.data?.errors?.validation){
      toastHandlerTenantStore.handleAlertRes(res, res?.response?.data?.errors?.validation);
    }
  }
  globalState.isLoading = false;
};

const close = () => {
  errors.value = {};
};

const getLatestVersion = async () => {
  try {
    const nameApp = "Bestmenu Employee";
    const responseAndroid = await axios.post(location.origin + "/graphql", {
      query: `
        query GetLatestVersion {
          latestAppVersion(
            name: "${nameApp}",
            platform: "android"
          ) {
            id
            version_name
            version_code
            release_notes
            store_url
            force_update
            download_url
            release_date
            app {
              name
            }
          }
        }
      `,
    });

    const responseIos = await axios.post(location.origin + "/graphql", {
      query: `
        query GetLatestVersion {
          latestAppVersion(
            name: "${nameApp}",
            platform: "ios"
          ) {
            id
            version_name
            version_code
            release_notes
            store_url
            force_update
            download_url
            release_date
            app {
              name
            }
          }
        }
      `,
    });

    latestAndroidAppVersion.value = responseAndroid.data.data.latestAppVersion;
    latestIosAppVersion.value = responseIos.data.data.latestAppVersion;
  } catch (error) {
    console.error("Error fetching latest app version:", error);
  }
};

const openDownloadLink = (platform) => {
  if (
    platform === "android" &&
    latestAndroidAppVersion.value &&
    latestAndroidAppVersion.value.download_url
  ) {
    window.open(latestAndroidAppVersion.value.download_url, "_blank");
  } else if (
    platform === "android" &&
    latestAndroidAppVersion.value &&
    latestAndroidAppVersion.value.store_url
  ) {
    window.open(latestAndroidAppVersion.value.store_url, "_blank");
  } else if (
    platform === "ios" &&
    latestIosAppVersion.value &&
    latestIosAppVersion.value.download_url
  ) {
    window.open(latestIosAppVersion.value.download_url, "_blank");
  } else if (
    platform === "ios" &&
    latestIosAppVersion.value &&
    latestIosAppVersion.value.store_url
  ) {
    window.open(latestIosAppVersion.value.store_url, "_blank");
  }
};

// const setupCredit = (e) => {
//     if (e === "admin") {
//         form.email = "admin@example.com";
//         form.password = "123456";
//     } else if (e === "customer") {
//         form.email = "customer@example.com";
//         form.password = "123456";
//     } else if (e === "branchManager") {
//         form.email = "branchmanager@example.com";
//         form.password = "123456";
//     } else if (e === "posOperator") {
//         form.email = "posoperator@example.com";
//         form.password = "123456";
//     }
// };

onMounted(async () => {
  globalState.isLoading = true;
  if (window.ACCESS) {
    try {
      authStore.access(window.ACCESS);
      //await router.push({ name: "admin.dashboard" });
      globalState.isLoading = false;
      return;
    } catch (error) {
      console.error("Error during token access:", error);
      alertService.error(t("message.error_occurred")); // O un mensaje más específico
    }
  }

  toastHandlerTenantStore.toastServiceTenant = toastService;

  try {
    await frontendSettingStore.fetchTheme();
    await getLatestVersion();
  } catch (error) {
    console.error("Error fetching theme:", error);
    alertService.error(t("message.error_fetching_theme"));
  }
  globalState.isLoading = false;
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <section class="bg-slate-50 pb-16 pt-8">
    <img
      :src="theme?.theme_logo || '/images/theme/theme-logo.png'"
      alt="logo"
      class="mx-auto mb-6 w-40"
    />
    <div
      class="container mb-6 max-w-[360px] rounded-2xl bg-white p-4 py-6 shadow-xs sm:px-6"
    >
      <h2
        class="mb-6 text-center text-[22px] font-semibold capitalize leading-[34px] text-heading"
      >
        {{ $t("label.welcome_back") }}
      </h2>
      <div
        v-if="errors?.validation"
        class="relative mb-5 rounded border border-red-400 bg-red-100 px-4 py-3 text-red-700"
        role="alert"
      >
        <span class="block sm:inline">{{ errors?.validation }}</span>
        <span
          class="absolute bottom-0 right-0 top-0 cursor-pointer px-4 py-3"
          @click="close"
        >
          <i class="lab lab-close-circle-line margin-top-5-px"></i>
        </span>
      </div>
      <form>
        <div class="mb-4">
          <label for="formEmail" class="mb-1 text-sm capitalize text-heading">{{
            $t("label.email")
          }}</label>
          <input
            type="text"
            :class="errors?.email ? 'invalid' : ''"
            v-model="form.email"
            class="h-12 w-full rounded-lg border border-[#D9DBE9] px-4"
            id="formEmail"
          />
          <small class="db-field-alert" v-if="errors?.email">{{
            errors?.email[0]
          }}</small>
        </div>
        <div class="mb-4">
          <label
            for="formPassword"
            class="mb-1 text-sm capitalize text-heading"
            >{{ $t("label.password") }}</label
          >
          <input
            autocomplete="off"
            type="password"
            :class="errors?.password ? 'invalid' : ''"
            v-model="form.password"
            class="h-12 w-full rounded-lg border border-[#D9DBE9] px-4"
            id="formPassword"
          />
          <small class="db-field-alert" v-if="errors?.password">{{
            errors?.password[0]
          }}</small>
        </div>
        <div class="mb-6 flex items-center justify-end">
          <router-link
            :to="{ name: 'auth.forgetPassword' }"
            class="text-xs font-medium capitalize text-primary transition hover:underline"
          >
            {{ $t("button.forget_password") }}
          </router-link>
        </div>
        <button
          type="button"
          class="mb-6 h-12 w-full rounded-3xl bg-primary text-center font-medium capitalize text-white"
          :disabled="loading.isActive"
          @click="login"
        >
          {{ $t("button.login") }}
        </button>
      </form>

      <!-- Sección de descarga de apps -->
      <div
        v-if="latestAndroidAppVersion || latestIosAppVersion"
        class="mb-6 mt-8"
      >
        <div class="mb-4 flex items-center justify-center">
          <div class="mr-3 h-px w-8 bg-gray-300"></div>
          <span class="text-sm font-medium text-gray-600">
            {{ $t("label.download_pos_app") }}
          </span>
          <div class="ml-3 h-px w-8 bg-gray-300"></div>
        </div>

        <div class="space-y-3">
          <!-- Botón Android -->
          <button
            v-if="
              latestAndroidAppVersion &&
              (latestAndroidAppVersion.download_url ||
                latestAndroidAppVersion.store_url)
            "
            @click="openDownloadLink('android')"
            class="group relative h-14 w-full rounded-xl bg-gradient-to-r from-green-700 to-green-600 font-medium text-white transition-all duration-300 hover:scale-[1.02] hover:from-green-600 hover:to-green-700 hover:shadow-lg hover:shadow-green-500/25 active:scale-[0.98]"
          >
            <div class="flex items-center justify-center space-x-3">
              <!-- Icono Android -->
              <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
                <path
                  d="M17.523 15.3414c-.5511 0-.9993-.4486-.9993-.9997s.4482-.9993.9993-.9993c.5511 0 .9993.4482.9993.9993.0001.5511-.4482.9997-.9993.9997m-11.046 0c-.5511 0-.9993-.4486-.9993-.9997s.4482-.9993.9993-.9993c.5511 0 .9993.4482.9993.9993 0 .5511-.4482.9997-.9993.9997m11.4045-6.02l1.9973-3.4592a.416.416 0 00-.1521-.5676.416.416 0 00-.5676.1521l-2.0223 3.503C15.5902 9.2432 13.8533 8.5 12 8.5s-3.5902.7432-5.1377 1.9088L4.8401 6.9066a.416.416 0 00-.5676-.1521.416.416 0 00-.1521.5676L5.1177 9.3214C2.6889 10.9864 1 13.8936 1 17.5v.5h22v-.5c0-3.6064-1.6889-6.5136-4.1175-8.1786"
                />
              </svg>
              <span class="text-sm font-semibold">{{
                $t("label.download_pos_app_android")
              }}</span>
            </div>
            <!-- Efecto de brillo -->
            <div
              class="absolute inset-0 rounded-xl bg-gradient-to-r from-transparent via-white/10 to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100"
            ></div>
          </button>

          <!-- Botón iOS -->
          <button
            v-if="
              latestIosAppVersion &&
              (latestIosAppVersion.download_url ||
                latestIosAppVersion.store_url)
            "
            @click="openDownloadLink('ios')"
            class="group relative h-14 w-full rounded-xl bg-gradient-to-r from-gray-800 to-black font-medium text-white transition-all duration-300 hover:scale-[1.02] hover:from-gray-900 hover:to-gray-800 hover:shadow-lg hover:shadow-gray-500/25 active:scale-[0.98]"
          >
            <div class="flex items-center justify-center space-x-3">
              <!-- Icono iOS -->
              <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor">
                <path
                  d="M18.71 19.5c-.83 1.24-1.71 2.45-3.05 2.47-1.34.03-1.77-.79-3.29-.79-1.53 0-2 .77-3.27.82-1.31.05-2.3-1.32-3.14-2.53C4.25 17 2.94 12.45 4.7 9.39c.87-1.52 2.43-2.48 4.12-2.51 1.28-.02 2.5.87 3.29.87.78 0 2.26-1.07 3.81-.91.65.03 2.47.26 3.64 1.98-.09.06-2.17 1.28-2.15 3.81.03 3.02 2.65 4.03 2.68 4.04-.03.07-.42 1.44-1.38 2.83M13 3.5c.73-.83 1.94-1.46 2.94-1.5.13 1.17-.34 2.35-1.04 3.19-.69.85-1.83 1.51-2.95 1.42-.15-1.15.41-2.35 1.05-3.11z"
                />
              </svg>
              <span class="text-sm font-semibold">{{
                $t("label.download_pos_app_ios")
              }}</span>
            </div>
            <!-- Efecto de brillo -->
            <div
              class="absolute inset-0 rounded-xl bg-gradient-to-r from-transparent via-white/10 to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100"
            ></div>
          </button>
        </div>
      </div>

      <!-- <div class="flex items-center justify-center">
                <span class="text-sm mr-2 text-heading"
                    >{{ $t("label.new_to_the_platform") }}?</span
                >
                <router-link
                    class="capitalize text-xs font-medium transition text-primary hover:underline"
                    :to="{ name: 'auth.register' }"
                >
                    {{ $t("button.sign_up") }}
                </router-link>
            </div> -->
    </div>

    <!-- <div
            v-if="
                demo === 'true' ||
                demo === 'TRUE' ||
                demo === 'True' ||
                demo === '1' ||
                demo === 1
            "
            class="container max-w-[360px] py-6 p-4 sm:px-6 shadow-xs rounded-2xl bg-white"
        >
            <h2 class="mb-6 text-center text-lg font-medium text-heading">
                {{ $t("message.for_quick_demo") }}
            </h2>
            <nav class="grid grid-cols-2 gap-3">
                <button
                    @click.prevent="setupCredit('admin')"
                    class="click-to-prop w-full h-10 leading-10 rounded-lg text-center text-sm capitalize text-white bg-orange-500"
                    id="adminClick"
                >
                    {{ $t("label.admin") }}
                </button>
                <button
                    @click.prevent="setupCredit('branchManager')"
                    class="click-to-prop w-full h-10 leading-10 rounded-lg text-center text-sm capitalize text-white bg-sky-600"
                    id="branchManagerClick"
                >
                    {{ $t("label.branch_manager") }}
                </button>
                <button
                    @click.prevent="setupCredit('posOperator')"
                    class="click-to-prop w-full h-10 leading-10 rounded-lg text-center text-sm capitalize text-white bg-purple-500"
                    id="posOperatorClick"
                >
                    {{ $t("label.pos_operator") }}
                </button>
                <button
                    @click.prevent="setupCredit('customer')"
                    class="click-to-prop w-full h-10 leading-10 rounded-lg text-center text-sm capitalize text-white bg-pink-400"
                    id="customerClick"
                >
                    {{ $t("label.customer") }}
                </button>
            </nav>
        </div> -->
  </section>
</template>
