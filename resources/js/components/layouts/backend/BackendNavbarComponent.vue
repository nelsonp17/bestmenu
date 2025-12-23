<script setup>
import _ from "lodash";
import alertService from "../../../services/alertService";
import appService from "../../../services/appService";
import { computed, ref, onMounted, watch } from "vue";
import { useRouter } from "vue-router";
import { useI18n } from "vue-i18n";
import i18n from "@/i18n";
import Button from "primevue/button";
import {
  useBranchStore,
  useBackendGlobalStateStore,
  useFrontendEditProfileStore,
  useFrontendLanguageStore,
  useFrontendSettingStore,
  useNotificationStore,
  useAuthStore,
  useSiteAdministrationStore,
  useGlobalStateStore,
  useDefaultAccessStore,
  useWebSocketStore,
  useCompanyStore,
} from "@/stores";
import axios from "axios";
import { useSubscriptionStore } from "@/stores/central/subscription";

const baseUrl = import.meta.env.VITE_HOST;

// Inicialización de i18n
const { t: $t, locale } = useI18n();

// Router
const router = useRouter();

// Store
const branchStore = useBranchStore();
const notificationStore = useNotificationStore();
const frontendSetting = useFrontendSettingStore();
const authStore = useAuthStore();
const backendGlobalState = useBackendGlobalStateStore();
const frontendLanguage = useFrontendLanguageStore();
const frontendEditProfile = useFrontendEditProfileStore();
const siteAdministration = useSiteAdministrationStore();
const defaultAccess = useDefaultAccessStore();
const globalState = useGlobalStateStore();
const webSocketStore = useWebSocketStore();
const companyStore = useCompanyStore();
const subscriptionStore = useSubscriptionStore();
// Refs
const imageProperty = ref(null);
const orderNotificationModal = ref(null);

// State
const loading = ref({
  isActive: false,
});
const defaultBranch = ref(null);
const defaultLanguage = ref(null);
const notificationPermission = ref({
  permission: false,
});
const branchProps = ref({
  paginate: 0,
  order_column: "id",
  order_type: "asc",
});
const languageProps = ref({
  paginate: 0,
  order_column: "id",
  order_type: "asc",
});
const orderNotificationStatus = ref(false);
const orderNotificationMessage = ref("");
const orderNotification = ref({
  permission: false,
  url: "",
});
const isLoadLangWatch = ref(false);
const imageErrors = ref({});
const logoUrl = ref("");
// Notificaciones
const showNotifications = ref(false);

// Computed Properties
const setting = computed(() => {
  return frontendSetting.lists;
});

const authInfo = computed(() => {
  console.log("authInfo", authStore.authInfo);
  return authStore.authInfo;
});

const authBranchId = computed(() => {
  console.log("authBranchId", authStore.authBranchId);
  return authStore.authBranchId;
});

// const authBranch = computed(() => {
//     return store.getters["auth/authBranchId"];
// });

const branches = computed(() => {
  return backendGlobalState.branches;
});
const company_id = computed(() => companyStore.currentCompany?.id);
const plan = computed(() => subscriptionStore.subscription?.plan);
const is_trial = computed(() => subscriptionStore.subscription?.is_trial);
const trial_created_at = computed(
  () => subscriptionStore.subscription?.created_at,
);
const trial_ends_at = computed(() => subscriptionStore.subscription?.ends_at);

// Computed property para calcular los días restantes del trial
const trialDaysRemaining = computed(() => {
  if (!trial_created_at.value || !trial_ends_at.value) {
    return null;
  }

  const startDate = new Date(trial_created_at.value);
  const endDate = new Date(trial_ends_at.value);
  const currentDate = new Date();

  // Calcular la diferencia en milisegundos
  const timeDiff = endDate.getTime() - currentDate.getTime();

  // Convertir a días
  const daysRemaining = Math.ceil(timeDiff / (1000 * 3600 * 24));

  return daysRemaining;
});

// Computed property para calcular el total de días del trial
const trialTotalDays = computed(() => {
  if (!trial_created_at.value || !trial_ends_at.value) {
    return null;
  }

  const startDate = new Date(trial_created_at.value);
  const endDate = new Date(trial_ends_at.value);

  // Calcular la diferencia en milisegundos
  const timeDiff = endDate.getTime() - startDate.getTime();

  // Convertir a días
  const totalDays = Math.ceil(timeDiff / (1000 * 3600 * 24));

  return totalDays;
});
const branch = computed(() => {
  // Si es ADMIN (role_id === 1), usar el sistema normal de cambio de sucursales
  if (authInfo.value.role_id === 1 || authInfo.value.role_id === 2) {
    return backendGlobalState.branchShow || { id: null, name: "" };
  }
  // Para todos los demás roles (empleados), usar la sucursal asignada
  // Si backendGlobalState.branchShow tiene datos y coincide con authBranchId, usarlo
  if (backendGlobalState.branchShow && backendGlobalState.branchShow.id === authBranchId.value) {
    return backendGlobalState.branchShow;
  }
  // Fallback: usar la información disponible
  return {
    id: authBranchId.value || null,
    name: authInfo.value.branch_name || "Cargando sucursal..."
  };
});

const languages = computed(() => {
  return frontendLanguage.lists;
});

const language = computed(() => {
  return frontendLanguage.show;
});

const site = computed(() => {
  return siteAdministration.lists;
});

// Computed properties para notificaciones usando el store de Pinia
const notifications = computed(() => {
  return notificationStore.allNotifications;
});

const notificationCount = computed(() => {
  return notificationStore.unreadCount;
});

// Computed property para verificar si hay notificaciones leídas
const hasReadNotifications = computed(() => {
  return notifications.value.some((notification) => notification.read);
});

// Methods
// Extraer el contenido del mensaje desde JSON
const getMessageContent = (messageData) => {
  try {
    // Si ya es un string simple, devolverlo
    if (typeof messageData === "string" && !messageData.startsWith("{")) {
      return messageData;
    }

    // Si es un string JSON, parsearlo
    if (typeof messageData === "string") {
      const parsed = JSON.parse(messageData);
      return parsed.message || messageData;
    }

    // Si ya es un objeto, extraer el mensaje
    if (typeof messageData === "object" && messageData !== null) {
      return messageData.message || JSON.stringify(messageData);
    }

    return messageData || "Sin mensaje";
  } catch (error) {
    // Si no se puede parsear, devolver el contenido original
    return messageData || "Sin mensaje";
  }
};

// Extraer el archivo del mensaje JSON
const getFileFromMessage = (messageData) => {
  try {
    // Si es un string JSON, parsearlo
    if (typeof messageData === "string" && messageData.startsWith("{")) {
      const parsed = JSON.parse(messageData);
      return parsed.file || null;
    }

    // Si ya es un objeto, extraer el archivo
    if (typeof messageData === "object" && messageData !== null) {
      return messageData.file || null;
    }

    return null;
  } catch (error) {
    return null;
  }
};

// Función para descargar archivo
const downloadFile = async (filePath) => {
  if (!filePath) return;

  try {
    // Construir la URL completa del archivo
    const fileUrl = filePath.startsWith("http")
      ? filePath
      : `${baseUrl}/${filePath}`;

    // Si es una URL externa (como Appwrite), usar window.open para evitar CORS
    if (
      fileUrl.includes("appwrite") ||
      fileUrl.includes("autoges.eu") ||
      fileUrl.startsWith("https://")
    ) {
      // Para URLs externas, simplemente abrir en nueva pestaña
      window.open(fileUrl, "_blank");
      return;
    }

    // Para archivos locales, usar el método de fetch
    const response = await fetch(fileUrl);

    if (!response.ok) {
      throw new Error("Error al descargar el archivo");
    }

    // Obtener el blob del archivo
    const blob = await response.blob();

    // Crear un enlace temporal para descargar
    const link = document.createElement("a");
    const url = window.URL.createObjectURL(blob);

    link.href = url;
    link.download = filePath.split("/").pop() || "archivo";

    document.body.appendChild(link);
    link.click();

    // Limpiar
    document.body.removeChild(link);
    window.URL.revokeObjectURL(url);
  } catch (error) {
    console.error("Error al descargar el archivo:", error);
    alertService.error("No se pudo descargar el archivo");
  }
};

const textShortener = (text, number = 30) => {
  return appService.textShortener(text, number);
};

const logout = async () => {
  // Limpiar notificaciones al cerrar sesión
  notificationStore.clearNotifications();
  try {
    await authStore.logout();
    router.push({ name: "auth.login" });
  } catch (err) {
    console.log("error", err);
  }
};

const changeBranch = async (id) => {
  try {
    await defaultAccess.saveOrUpdateAccessData({ branch_id: id });
    await backendGlobalState.fetchBranchShow(id);
    location.reload();
  } catch (err) {
    console.error("Error changing branch:", err);
    alertService.error($t("message.error_occurred")); // O un mensaje más específico
  }
};

const changeLanguage = async (id) => {
  try {
    loading.value.isActive = true;

    // 1. Actualizar el default_language del site/branch (como en SiteComponent)
    // Primero obtenemos los datos actuales del site
    const currentSiteData = { ...site.value };

    // Actualizamos el default_language
    currentSiteData.default_language = id;

    // Guardamos en el backend usando el mismo endpoint que SiteComponent
    await siteAdministration.save({
      payload: currentSiteData,
      branch: branch.value.id,
    });

    // 2. Obtener la información del idioma
    const res = await frontendLanguage.fetchShow(id);
    const language_code = res?.data?.data?.code;

    if (!language_code) {
      throw new Error("No se pudo obtener el código del idioma");
    }

    // 3. Cambiar el idioma inmediatamente en i18n (como en SiteComponent)
    locale.value = language_code;
    i18n.global.locale.value = language_code;

    // 4. Actualizar el estado local
    defaultLanguage.value = id;

    // 5. Actualizar el globalState para consistencia
    await globalState.set({
      language_id: id,
      language_code: language_code,
    });

    // 6. Recargar los datos del site para reflejar el cambio
    await siteAdministration.fetchLists(branch.value.id);

    loading.value.isActive = false;
    alertService.success($t("message.language_updated"));
  } catch (err) {
    loading.value.isActive = false;
    console.error("Error changing language:", err);
    alertService.error($t("message.error_occurred"));
  }
};

const notificationPermissionCheck = () => {
  const permissionsList = authStore.authPermission;

  if (Array.isArray(permissionsList) && permissionsList.length > 0) {
    const notificationPerm = permissionsList.find(
      (permission) => permission.name === "notifications",
    );

    if (notificationPerm && notificationPerm.access === true) {
      notificationPermission.value.permission = true;
    }
  }
};

const saveImage = async () => {
  if (imageProperty.value?.files?.[0]) {
    try {
      loading.value.isActive = true;
      const formData = new FormData();
      formData.append("image", imageProperty.value.files[0]);
      try {
        const res = await frontendEditProfile.changeImage(formData);
        try {
          await authStore.updateAuthInfo(res?.data?.data);

          loading.value.isActive = false;
          alertService.success($t("message.photo_update"));
          if (imageProperty.value) {
            imageProperty.value.value = "";
          }
        } catch (err) {
          loading.value.isActive = false;
          alertService.error(err?.message || "Error al actualizar información");
        }
      } catch (err) {
        loading.value.isActive = false;
        imageErrors.value = err?.response?.data?.errors || {};
      }
    } catch (err) {
      loading.value.isActive = false;
      alertService.error(
        err?.response?.data?.message || "Error al guardar imagen",
      );
    }
  }
};

const orderPermissionCheck = () => {
  const permissionsList = authStore.authPermission;
  if (Array.isArray(permissionsList) && permissionsList.length > 0) {
    _.forEach(permissionsList, (permission) => {
      if (permission.name === "table-orders") {
        if (permission.access === true) {
          orderNotification.value.permission = true;
          orderNotification.value.url = permission.url;
        }
      }
    });
  }
};

const closeOrderNotificationModal = () => {
  if (orderNotificationModal.value) {
    orderNotificationModal.value.classList?.remove("active");
  }
  document.body.style.overflowY = "auto";
  loading.value.isActive = false;
  orderNotificationStatus.value = false;
};

// Notificaciones
const toggleNotifications = () => {
  showNotifications.value = !showNotifications.value;
  if (showNotifications.value) {
    loadNotifications();
  }
};

const loadNotifications = () => {
  notificationStore.fetchNotifications();
};

const formatNotificationTime = (date) => {
  // Esta función podría mejorar con una librería como dayjs o date-fns
  const now = new Date();
  const diff = now.getTime() - new Date(date).getTime();

  const minutes = Math.floor(diff / (1000 * 60));
  const hours = Math.floor(diff / (1000 * 60 * 60));
  const days = Math.floor(diff / (1000 * 60 * 60 * 24));

  if (minutes < 60) {
    return `${minutes} ${$t("label.minutes_ago")}`;
  } else if (hours < 24) {
    return `${hours} ${$t("label.hours_ago")}`;
  } else {
    return `${days} ${$t("label.days_ago")}`;
  }
};

const markReadOrUnread = async (notification) => {
  try {
    // Llamamos a la API primero
    await notificationStore.markAsReadOrUnread(notification.id);
  } catch (error) {
    console.log(error);
    alertService.error($t("La actualización de la notificación fallo"));
  }
};

const deleteCurrentNotification = async (notification) => {
  try {
    const index = notifications.value.findIndex(
      (n) => n.id === notification.id,
    );

    if (index !== -1) {
      await notificationStore.deleteNotification(notification.id);
    }
  } catch (error) {
    console.log(error);
    alertService.error($t("La actualización de la notificación fallo"));
  }
};

// Método para eliminar todas las notificaciones leídas
const deleteAllReadNotifications = async () => {
  try {
    await notificationStore.deleteAllReadNotifications();
    // Filtrar solo las notificaciones no leídas
    const unreadNotifications = notifications.value.filter(
      (notification) => !notification.read,
    );
    // Actualizar el store con solo las notificaciones no leídas
    notificationStore.notifications = unreadNotifications;
  } catch (error) {
    // Revert the change in the UI if the API call fails
    console.log(error);
    // alertService.error($t("Fallo la operación"));
  }
};

// Watch
watch(language, (newLang) => {
  if (newLang?.id !== undefined && isLoadLangWatch.value === false) {
    isLoadLangWatch.value = true;
    // console.log("cambiando lang...", newLang);
    // changeLanguage(newLang.id);
  }
});

// Watcher para debug: observar cambios en branchShow
watch(
  () => backendGlobalState.branchShow,
  (newBranchShow) => {
    console.log("branchShow cambió:", newBranchShow);
  },
  { deep: true }
);

watch(company_id, (newValue) => {
  if (newValue !== undefined) {
    subscriptionStore.fetchSubscriptionsByCompany(
      companyStore.currentCompany.id,
    );
  }
});

// **NUEVO: Watcher para sincronizar con cambios desde SiteComponent**
watch(
  site,
  async (newSite) => {
    // Solo reaccionar si hay un cambio real en default_language
    if (newSite && newSite.default_language) {
      const currentLanguageId = language.value?.id;
      const newLanguageId = newSite.default_language;

      // Si el idioma cambió y no estamos ya procesando un cambio
      if (currentLanguageId !== newLanguageId && !loading.value.isActive) {
        // console.log("Detectado cambio de idioma desde SiteComponent:", newLanguageId);

        try {
          // Actualizar el idioma sin mostrar loading ni alerts (cambio silencioso)
          const res = await frontendLanguage.fetchShow(newLanguageId);
          const language_code = res?.data?.data?.code;

          if (language_code) {
            locale.value = language_code;
            i18n.global.locale.value = language_code;
            defaultLanguage.value = newLanguageId;

            await globalState.set({
              language_id: newLanguageId,
              language_code: language_code,
            });

            // console.log("Idioma sincronizado correctamente:", language_code);
          }
        } catch (err) {
          console.warn("Error al sincronizar idioma desde SiteComponent:", err);
        }
      }
    }
  },
  { deep: true },
);

const notificationsChannel = computed(
  () => webSocketStore.channels["notifications"],
);
watch(
  () => notificationsChannel.value,
  async (newValue) => {
    if (newValue != undefined) {
      const notifications = webSocketStore.channels["notifications"];
      let data;
      if(typeof notifications === 'string') {
        data = JSON.parse(notifications);
      } else {
        data = notifications;
      }
      // console.log("notifications", data);

      const message = data.message;
      const success = data.success;
      const dataJob = data.data;
      const job = data.job;
      const created_at = data.created_at;

      switch (job) {
        case "new_notification":
          notificationStore.fetchUnreadNotifications();
          break;
      }
      webSocketStore.channels["notifications"] = undefined;
    }
  },
);

// Cargar el logo desde la API
const loadLogo = async () => {
  try {
    const res = await axios.get("/frontend/theme/logo");
    // console.log("res", res);
    logoUrl.value = res?.data?.data?.logo_url;
  } catch (error) {
    console.error("Error al cargar el logo:", error);
    // Usar logo del store si falla la carga
    const settingData = setting.value;
    logoUrl.value = settingData?.theme_logo || "";
  }
};

// Mounted
onMounted(async () => {
  appService.responsiveLoad();

  // Cargar el logo
  loadLogo();

  console.log("authBranchId", authBranchId.value);
  // Solo cargar todas las sucursales si es ADMIN o WAITER
  if (authInfo.value.role_id === 1 || authInfo.value.role_id === 2) {
    backendGlobalState
      .fetchBranches(branchProps.value)
      .catch((err) => console.error("Error fetching branches on mount:", err));
  }

  // Configurar sucursal: priorizar authBranchId si está disponible
  if (authBranchId.value) {
    // Si hay authBranchId, usarlo directamente (para cualquier rol)
    defaultBranch.value = authBranchId.value;
    console.log("Cargando sucursal para authBranchId:", authBranchId.value);

    try {
      // Cargar datos específicos de la sucursal del usuario
      const bres = await backendGlobalState.fetchBranchShow(authBranchId.value);
      console.log("Sucursal cargada:", bres);
      branchStore.currentBranch = bres;

      await siteAdministration.fetchLists(authBranchId.value);
      await frontendLanguage.fetchLists(languageProps.value);

      // Aplicar el idioma por defecto del site
      const siteData = site.value;
      if (siteData && siteData.default_language) {
        await changeLanguageOnLoad(siteData.default_language);
      }
    } catch (err) {
      console.error("Error loading user branch data:", err);
    }
  } else if (authInfo.value.role_id === 1) {
    // Si no hay authBranchId y es ADMIN, usar el sistema de defaultAccess
    defaultAccess
      .fetchAccessData()
      .then(async (resDefaultAccess) => {
        const branchIdFromAccess =
          resDefaultAccess?.data?.data?.branch_id ||
          defaultAccess.show?.branch_id;
        if (!branchIdFromAccess) {
          console.error("Branch ID not found after fetching default access.");
          return;
        }
        defaultBranch.value = branchIdFromAccess;

        const bres = await backendGlobalState.fetchBranchShow(branchIdFromAccess);
        branchStore.currentBranch = bres;

        await siteAdministration.fetchLists(defaultBranch.value);
        await frontendLanguage.fetchLists(languageProps.value);

        // Aplicar el idioma por defecto del site
        const siteData = site.value;
        if (siteData && siteData.default_language) {
          await changeLanguageOnLoad(siteData.default_language);
        }
      })
      .catch((err) =>
        console.error("Error in onMounted data fetching sequence:", err),
      );
  } else {
    console.error("User has no branch assigned and is not admin");
  }

  orderPermissionCheck();
  notificationPermissionCheck();

  // Cargar notificaciones al inicio
  loadNotifications();

  companyStore.companyInstance().then();

  // console.log("Verificando notificaciones...")
  notificationStore.fetchUnreadNotifications();
});

// Función auxiliar para aplicar idioma al cargar (sin mostrar loading ni alerts)
const changeLanguageOnLoad = async (id) => {
  try {
    const res = await frontendLanguage.fetchShow(id);
    const language_code = res?.data?.data?.code;

    if (!language_code) {
      console.warn("No se pudo obtener el código del idioma al cargar");
      return;
    }

    locale.value = language_code;
    i18n.global.locale.value = language_code;
    defaultLanguage.value = id;

    await globalState.set({
      language_id: id,
      language_code: language_code,
    });
  } catch (err) {
    console.warn("Error al aplicar idioma por defecto:", err);
  }
};
</script>

<template>
  <div class="backdrop"></div>
  <header class="db-header">
    <router-link class="w-40 flex-shrink-0" :to="{ name: 'admin.dashboard' }">
      <img class="h-6 w-full" :src="logoUrl" alt="logo" />
    </router-link>

    <div class="flex w-full items-center justify-end gap-4">
      <div
        class="sub-header flex items-center gap-4 transition xh:fixed xh:left-0 xh:w-full xh:justify-between xh:border-y xh:border-[#EFF0F6] xh:bg-white xh:p-4"
      >
        <div class="dropdown-group relative">
          <button class="flex items-center gap-2 text-left"
          :class="{'dropdown-btn': authInfo.role_id === 1 || authInfo.role_id === 2}"
          >
            <i class="lab lab-shop lab-font-size-24 font-fill-primary"></i>
            <h3 class="text-xs font-medium capitalize text-heading">
              <span class="mb-0.5 block font-normal">{{
                $t("label.branch")
              }}</span>
              <b class="whitespace-nowrap font-semibold">
                {{ branch.name || "Sin nombre" }}
              </b>
            </h3>
            <i v-if="authInfo.role_id === 1 || authInfo.role_id === 2" class="lab lab-arrow-down lab-font-size-14 ml-1.5 text-xs"></i>
          </button>
          <ul
            v-if="branches.length > 0 && (authInfo.role_id === 1 || authInfo.role_id === 2)"
            class="dropdown-list absolute left-0 top-14 z-10 hidden max-h-60 min-w-[200px] overflow-y-auto rounded-lg border border-gray-200 bg-white p-2 shadow-xl"
          >
            <li
              v-for="(branch, branchIndex) in branches"
              :key="branchIndex"
              class="flex w-full items-center gap-2 rounded-md px-2.5 py-1 transition hover:bg-gray-100"
            >
              <input
                @click="changeBranch(branch.id)"
                v-model="defaultBranch"
                type="radio"
                :id="'branch_id_' + branch.id"
                :value="branch.id"
                name="branch"
                class="mb-[1px] w-3 cursor-pointer accent-primary"
              />
              <label
                :for="'branch_id_' + branch.id"
                class="flex-1 cursor-pointer truncate text-sm capitalize leading-8 text-heading"
              >
                {{ branch.name || "Sin nombre" }}
              </label>
            </li>
          </ul>
        </div>

        <div class="flex items-center justify-between gap-4 md:justify-center">
          <div v-if="site.change_language" class="dropdown-group relative">
            <button
              v-if="language.name != undefined"
              class="dropdown-btn flex h-9 items-center gap-2 rounded-lg bg-primary-light px-3"
            >
              <img
                :src="language.image"
                alt="flag"
                class="h-4 w-4 rounded-full"
              />
              <span
                class="hidden whitespace-nowrap text-xs font-medium capitalize text-heading md:block"
              >
                {{ $t("button." + language.name) }}
                <!-- {{ $t(`button.${language.name.toLowerCase()}`) }} -->
              </span>
            </button>

            <ul
              v-if="languages.length > 0"
              class="dropdown-list absolute right-0 top-14 z-10 hidden max-h-60 min-w-[200px] overflow-y-auto rounded-lg border border-gray-200 bg-white p-2 shadow-xl"
            >
              <li
                @click="changeLanguage(language.id)"
                v-for="language in languages"
                :key="language.id"
                class="flex cursor-pointer items-center gap-2 rounded-md px-2.5 py-1.5 hover:bg-gray-100"
              >
                <img
                  :src="language.image"
                  alt="flag"
                  class="h-4 w-4 rounded-full"
                />
                <span class="text-sm capitalize text-heading">
                  <!-- {{ $t( `button.${language.name.toLowerCase()}` )}} -->
                  {{ $t("button." + language.name) }}
                </span>
              </li>
            </ul>
          </div>

          <button
            v-if="notificationPermission.permission"
            @click="toggleNotifications"
            class="relative flex h-9 w-9 items-center justify-center rounded-lg bg-primary-light text-primary"
          >
            <i class="fa-solid fa-bell" />
            <span
              v-if="notificationCount > 0"
              class="absolute -right-1 -top-1 flex h-5 w-5 items-center justify-center rounded-full bg-[#FF5252] text-[10px] font-medium text-white"
            >
              {{ notificationCount > 9 ? "9+" : notificationCount }}
            </span>
          </button>
        </div>
      </div>

      <button
        class="flex h-9 w-9 items-center justify-center rounded-lg bg-primary/5 text-primary"
      >
        <i class="fa-solid fa-align-left db-header-nav"></i>
      </button>

      <div class="dropdown-group">
        <button class="dropdown-btn flex items-center gap-2">
          <!-- <img class="h-9 w-9 flex-shrink-0 rounded-lg object-cover" :src="authInfo.image" alt="avatar" /> -->
          <h3 class="text-xs font-medium capitalize text-heading">
            <!-- <span class="mb-0.5 block font-normal">{{
                                $t("label.hello")
                        }}</span> -->

            <span
              class="mb-0.5 rounded-lg bg-gray-100 px-4 py-1 font-bold uppercase text-heading"
            >
              {{ plan }}
            </span>

            <b class="block font-semibold">
              {{ textShortener(authInfo.name, 15) }}
            </b>
          </h3>

          <i class="lab lab-arrow-down lab-font-size-14 ml-1.5 text-xs"></i>
        </button>
        <div
          class="dropdown-list fixed right-0 top-[75px] z-[60] h-[calc(100vh_-_75px)] w-full overflow-y-auto rounded-xl bg-white p-4 shadow-paper sm:absolute sm:top-12 sm:h-auto sm:w-[360px]"
        >
          <div class="mx-auto mb-5 w-fit text-center">
            <!-- <figure
              class="relative z-10 inline-flex h-[98px] w-[98px] items-center justify-center rounded-full border-2 border-dashed border-white bg-gradient-to-t from-[#FF7A00] to-[#FF016C] before:absolute before:left-1/2 before:top-1/2 before:-z-10 before:h-24 before:w-24 before:-translate-x-1/2 before:-translate-y-1/2 before:rounded-full before:bg-white"
            >
              <img
                class="h-[90px] w-[90px] rounded-full shadow-avatar"
                :src="authInfo.image"
                alt="avatar"
              />
            </figure> -->

            <!-- <label
              for="imageProperty"
              class="relative z-10 mx-auto -mt-7 mb-3 block h-11 w-11 cursor-pointer rounded-full border-2 border-white bg-heading"
            >
              <input
                @change="saveImage"
                accept="image/png, image/jpeg, image/jpg"
                ref="imageProperty"
                type="file"
                id="imageProperty"
                class="h-full w-full cursor-pointer rounded-full opacity-0"
              />
              <i
                class="lab lab-edit-2 lab-font-size-24 lab-font-color-1 absolute left-1/2 top-1/2 -z-10 -translate-x-1/2 -translate-y-1/2"
              ></i>
            </label> -->

            <h2 class="pt-2 text-base font-semibold capitalize leading-6 text-negative">
              <span v-if="is_trial === true && trialDaysRemaining !== null">
                <span v-if="trialDaysRemaining > 0">
                  {{ $t('label.you_have_days_of_trial_left', { days: trialDaysRemaining + ' ' + $t('label.day' + (trialDaysRemaining === 1 ? '' : 's')) }) }}
                </span>
                <span v-else-if="trialDaysRemaining === 0">
                  {{ $t('label.trial_ends_today') }}
                </span>
              </span>
            </h2>

            <h3 class="mb-0.5 pt-2 text-sm font-medium capitalize leading-6">
              {{ textShortener(authInfo.name, 20) }}
            </h3>
            <p class="mb-0.5 text-xs">{{ authInfo.email }}</p>
            <p class="text-xs">
              {{ authInfo.country_code }}{{ authInfo.phone }}
            </p>
          </div>

          <nav>
            <router-link
              :to="{ name: 'admin.profile.editProfile' }"
              class="paper-link flex w-full items-center gap-3.5 border-b border-[#EFF0F6] py-3 transition last:border-none"
            >
              <i class="lab lab-edit lab-font-size-17"></i>
              <span class="text-sm capitalize leading-6">{{
                $t("button.edit_profile")
              }}</span>
            </router-link>

            <router-link
              v-if="authInfo.name !== 'Super Admin'"
              :to="{ name: 'admin.profile.changePassword' }"
              class="paper-link flex w-full items-center gap-3.5 border-b border-[#EFF0F6] py-3 transition last:border-none"
            >
              <i class="lab lab-key lab-font-size-17"></i>
              <span class="text-sm capitalize leading-6">
                {{ $t("button.change_password") }}
              </span>
            </router-link>

            <a
              :href="baseUrl + '/#/pages/terminos-y-condiciones'"
              target="_blank"
              class="paper-link flex w-full items-center gap-3.5 border-b border-[#EFF0F6] py-3 transition last:border-none"
            >
              <i class="lab lab-pages lab-font-size-17" />
              <span class="text-sm capitalize leading-6">
                Términos y condiciones
              </span>
            </a>

            <a
              :href="baseUrl + '/#/pages/politicas-de-privacidad'"
              target="_blank"
              class="paper-link flex w-full items-center gap-3.5 border-b border-[#EFF0F6] py-3 transition last:border-none"
            >
              <i class="lab lab-lock lab-font-size-17" />
              <span class="text-sm capitalize leading-6">
                Políticas de privacidad
              </span>
            </a>

            <a
              :href="baseUrl + '/#/pages/faq'"
              target="_blank"
              class="paper-link flex w-full items-center gap-3.5 border-b border-[#EFF0F6] py-3 transition last:border-none"
            >
              <i class="lab lab-messages lab-font-size-17" />
              <span class="text-sm capitalize leading-6">
                Preguntas frecuentes
              </span>
            </a>

            <button
              @click="logout()"
              class="paper-link flex w-full items-center gap-3.5 border-b border-[#EFF0F6] py-3 transition last:border-none"
            >
              <i class="lab lab-logout lab-font-size-17"></i>
              <span class="text-sm capitalize leading-6">
                {{ $t("button.logout") }}
              </span>
            </button>
          </nav>
        </div>
      </div>
    </div>
  </header>

  <!-- Dropdown de notificaciones -->
  <div
    id="notifications-panel"
    v-if="showNotifications && notificationPermission.permission"
    class="fixed right-4 top-[75px] z-[60] max-h-[500px] w-[480px] overflow-y-auto rounded-xl bg-white p-4 shadow-paper"
  >
    <div class="mb-4 flex items-center justify-between">
      <h3 class="text-[16px] font-semibold text-heading">
        {{ $t("label.notifications") }}
      </h3>
      <button
        @click="toggleNotifications"
        class="text-gray-500 hover:text-gray-700"
      >
        <i class="fa-solid fa-times"></i>
      </button>
    </div>

    <div v-if="notifications.length > 0" class="divide-y divide-gray-100">
      <div
        v-for="(notification, index) in notifications"
        :key="index"
        class="flex items-start gap-3 py-3"
      >
        <div class="flex gap-2">
          <Button
            @click="markReadOrUnread(notification)"
            :icon="notification.read ? 'pi pi-eye-slash' : 'pi pi-check'"
            size="small"
            outlined
            :severity="notification.read ? 'secondary' : 'info'"
            class="p-button h-8 w-8"
            :aria-label="
              notification.read ? 'Marcar como no leído' : 'Marcar como leído'
            "
            v-tooltip.top="
              notification.read ? 'Marcar como no leído' : 'Marcar como leído'
            "
          />
        </div>

        <div class="flex-1">
          <p
            class="text-sm text-gray-600"
            :class="{ 'opacity-50': notification.read }"
          >
            {{ getMessageContent(notification.message) }}
          </p>

          <!-- Enlace de descarga del archivo si existe -->
          <div v-if="getFileFromMessage(notification.message)" class="mt-1">
            <button
              @click="downloadFile(getFileFromMessage(notification.message))"
              class="flex items-center gap-1 text-xs text-blue-600 underline hover:text-blue-800"
              :class="{ 'opacity-50': notification.read }"
            >
              {{ $t("label.view_file") }}
              <!-- <i class="fa-solid fa-eye"></i> -->
            </button>
          </div>

          <div class="mt-1 flex items-center justify-between">
            <p
              class="text-xs text-gray-400"
              :class="{ 'opacity-50': notification.read }"
            >
              {{ formatNotificationTime(notification.created_at) }}
            </p>
            <button
              v-if="notification.read"
              @click="deleteCurrentNotification(notification)"
              class="text-xs text-red-500 hover:text-red-700"
            >
              {{ $t("button.remove") }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <div v-else class="py-8 text-center">
      <i class="fa-regular fa-bell-slash mb-2 text-3xl text-gray-300"></i>
      <p class="text-sm text-gray-500">{{ $t("label.no_notifications") }}</p>
    </div>

    <div
      v-if="hasReadNotifications"
      class="mt-4 border-t border-gray-100 pt-3 text-center"
    >
      <button
        @click="deleteAllReadNotifications()"
        class="text-xs font-medium text-red-500 hover:text-red-700"
      >
        {{ $t("button.remove_all_read") }}
      </button>
    </div>
  </div>

  <div
    id="order"
    v-if="orderNotificationStatus"
    ref="orderNotificationModal"
    class="modal active ff-modal"
  >
    <div class="modal-dialog relative max-w-[360px] p-6 text-center">
      <button
        @click.prevent="closeOrderNotificationModal"
        class="modal-close absolute right-4 top-4"
      >
        <i class="fa-regular fa-circle-xmark"></i>
      </button>
      <h3 class="mb-6 text-[18px] font-semibold leading-8">
        {{ orderNotificationMessage }}
        <span class="block">{{
          $t("message.please_check_your_order_list")
        }}</span>
      </h3>
      <router-link
        @click.prevent="closeOrderNotificationModal"
        :to="{ path: '/admin/' + orderNotification.url }"
        class="db-btn h-[38px] bg-primary text-white shadow-[0px_6px_10px_rgba(23,_114,_255,_0.24)]"
      >
        {{ $t("button.let_me_check") }}
      </router-link>
    </div>
  </div>
</template>

<style scoped>
/* Estilos personalizados para mejorar el scroll en dropdowns */
.dropdown-list {
  scrollbar-width: thin;
  scrollbar-color: #cbd5e1 #f1f5f9;
}

.dropdown-list::-webkit-scrollbar {
  width: 6px;
}

.dropdown-list::-webkit-scrollbar-track {
  background: #f1f5f9;
  border-radius: 3px;
}

.dropdown-list::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 3px;
}

.dropdown-list::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

/* Asegurar que los elementos de la lista tengan suficiente espacio */
.dropdown-list li {
  white-space: nowrap;
  min-height: 32px;
}
</style>
