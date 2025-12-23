<script setup>
import { ref, computed, onMounted, watch } from "vue";
import { useRouter } from "vue-router";
import { useCompanyStore } from "../../../../stores/company.js";
import alertService from "../../../../services/alertService.js";
import ModalConfirmPlan from "./ModalConfirmPlan.vue";
import ModalCancelPlan from "./ModalCancelPlan.vue";
import SubscriptionCard from "./SubscriptionCard.vue";
import { usePricingPlansStore } from "../../../../stores/pricingPlans.js";
import { useSubscriptionStore } from "@/stores/central/subscription.js";
import { useGlobalStateStore } from "@/stores/frontend/globalState.js";

const router = useRouter();
const companyStore = useCompanyStore();
const pricingPlansStore = usePricingPlansStore();
const subscriptionStore = useSubscriptionStore();
const globalState = useGlobalStateStore();

// Estado para el plan seleccionado
const selectedPlan = ref("basico");
const isSubscribed = ref("basico");

// Variables para usuarios adicionales
const additionalUsers = ref(0);
const additionalUserCostPerUnit = 2;

// Variables para el modal de confirmación
const showConfirmationModal = ref(false);
const planToConfirm = ref("basico");

// Variables para el modal de cancelación
const showCancelModal = ref(false);
const processingCancellation = ref(false);

// Estado de método de pago
const hasPaymentMethod = ref(false);
const currentCountryCode = ref(0);
const isSpain = computed(() => currentCountryCode.value === 782);
const checkingPaymentMethod = ref(false);

// Estado para los planes dinámicos
const dynamicPlans = ref([]);
const loadingPlans = ref(true);
const planMapping = ref({
  1: "basico",
  2: "popular",
  3: "plus",
  4: "premium",
});

// Función para mapear los planes dinámicos a la estructura esperada
const mapDynamicPlans = (plans) => {

  return plans.reduce((acc, plan) => {
    const planKey = planMapping.value[plan.id];

    if (planKey) {
      // Usar las ofertas hard-codeadas del planConfigs2
      const hardcodedPlan = planConfigs2[planKey];

      acc[planKey] = {
        title: `Plan ${plan.name.toLowerCase()}`,
        planDisplayName: plan.name,
        badgeClasses: getBadgeClasses(plan.name),
        price: plan.price,
        gradientClasses: getGradientClasses(plan.name),
        offerText: hardcodedPlan?.offerText || "Oferta",
        features: (() => {
          // Verificar que plan.characteristics existe y es un array
          if (!plan.characteristics || !Array.isArray(plan.characteristics)) {
            console.warn(`Características no válidas para el plan ${plan.name}`);
            return hardcodedPlan ? hardcodedPlan.features : [];
          }

          // Separar las características del API
          const apiFeatures = plan.characteristics.map((char) => ({
            text: char,
            included: true,
            type: char.includes("usuarios adicionales")
              ? "additional-users"
              : undefined,
          }));

          // Separar características hard-codeadas
          const hardcodedFeatures = hardcodedPlan ? hardcodedPlan.features : [];

          // Para el plan premium, reorganizar el orden
          if (planKey === "premium") {
            // Encontrar la característica de usuarios adicionales en las hard-codeadas
            const additionalUsersFeature = hardcodedFeatures.find(
              (f) => f.type === "additional-users",
            );
            const otherHardcodedFeatures = hardcodedFeatures.filter(
              (f) => f.type !== "additional-users",
            );

            // Ordenar: primera característica del API, usuarios adicionales, resto del API, resto de características hard-codeadas
            return [
              apiFeatures[0], // Primera característica del API
              additionalUsersFeature, // Usuarios adicionales en segundo lugar
              ...apiFeatures.slice(1), // Resto de características del API
              ...otherHardcodedFeatures, // Resto de características hard-codeadas
            ].filter(Boolean); // Filtrar elementos undefined
          }

          // Para otros planes, mantener el orden original
          return [...apiFeatures, ...hardcodedFeatures];
        })(),
        // Datos adicionales del plan
        currency: plan.currency,
        discount_per_year: plan.discount_per_year,
        functions: plan.functions,
        type_of_payment: plan.type_of_payment,
      };

    } else {
      console.warn(`No se pudo mapear el plan con ID "${plan.id}". Claves disponibles:`, Object.keys(planMapping.value));
    }
    return acc;
  }, {});
};

// Funciones auxiliares para obtener clases CSS según el plan
const getBadgeClasses = (planName) => {
  const badgeClasses = {
    Básico: "bg-gray-100 text-heading",
    Popular: "bg-blue-100 text-blue-800",
    Plus: "bg-purple-100 text-purple-800",
    Premium: "bg-gradient-to-r from-yellow-400 to-orange-500 text-white",
  };
  return badgeClasses[planName] || "bg-gray-100 text-heading";
};

const getGradientClasses = (planName) => {
  const gradientClasses = {
    Básico: "bg-gradient-to-r from-gray-50 to-gray-100",
    Popular: "bg-gradient-to-r from-blue-50 to-indigo-100",
    Plus: "bg-gradient-to-r from-purple-50 to-pink-100",
    Premium: "bg-gradient-to-r from-yellow-50 to-orange-100",
  };
  return (
    gradientClasses[planName] || "bg-gradient-to-r from-gray-50 to-gray-100"
  );
};

// Computed para obtener la configuración de planes dinámicos
const planConfigs = computed(() => {
  return dynamicPlans.value;
});

// Función para seleccionar un plan
const selectPlan = (plan) => {
  selectedPlan.value = plan;

  // Reiniciar usuarios adicionales al cambiar de plan
  if (plan !== "premium") {
    additionalUsers.value = 0;
  }
};

// Funciones para manejar usuarios adicionales
const incrementAdditionalUsers = () => {
  additionalUsers.value++;
};

const decrementAdditionalUsers = () => {
  if (additionalUsers.value > 0) {
    additionalUsers.value--;
  }
};

// Cálculo del costo de usuarios adicionales
const additionalUsersCost = computed(() => {
  return additionalUsers.value * additionalUserCostPerUnit;
});

// Función para calcular el total de cualquier plan
const calculatePlanTotal = (
  planKey,
  additionalUsersCount = 0,
  applyAnnualDiscount = false,
) => {
  const plan = planConfigs.value[planKey];
  if (!plan) {
    console.warn(
      `Plan '${planKey}' no encontrado en planConfigs:`,
      Object.keys(planConfigs.value),
    );
    // Retornar un objeto con estructura válida para evitar errores
    return {
      basePrice: 0,
      additionalUsersCost: 0,
      monthlySubtotal: 0,
      finalTotal: 0,
      annualDiscount: 0,
      currency: "€",
    };
  }

  // Precio base del plan
  let basePrice = plan.price || 0;

  // Agregar costo de usuarios adicionales (solo para plan premium)
  let additionalUsersCost = 0;
  if (planKey === "premium" && additionalUsersCount > 0) {
    additionalUsersCost = additionalUsersCount * additionalUserCostPerUnit;
  }

  // Calcular subtotal mensual
  const monthlySubtotal = basePrice + additionalUsersCost;

  // Aplicar descuento anual si está habilitado
  let finalTotal = monthlySubtotal;
  if (applyAnnualDiscount && plan.discount_per_year) {
    const annualPrice = monthlySubtotal * 12;
    const discountAmount = (annualPrice * plan.discount_per_year) / 100;
    const annualDiscountedPrice = annualPrice - discountAmount;
    finalTotal = annualDiscountedPrice / 12; // Convertir de vuelta a mensual para mostrar
  }

  return {
    basePrice,
    additionalUsersCost,
    monthlySubtotal,
    finalTotal: Math.round(finalTotal * 100) / 100, // Redondear a 2 decimales
    annualDiscount: plan.discount_per_year || 0,
    currency: plan.currency || "€",
  };
};

// Computed para obtener totales de todos los planes
const allPlanTotals = computed(() => {
  const totals = {};
  // Solo calcular si hay planes disponibles
  if (Object.keys(planConfigs.value).length > 0) {
    Object.keys(planConfigs.value).forEach((planKey) => {
      const usersCount = planKey === "premium" ? additionalUsers.value : 0;
      totals[planKey] = calculatePlanTotal(planKey, usersCount, false);
      totals[`${planKey}_annual`] = calculatePlanTotal(
        planKey,
        usersCount,
        true,
      );
    });
  }
  return totals;
});

// Cálculo del precio total del plan premium con usuarios adicionales (mantener compatibilidad)
const totalPremiumPrice = computed(() => {
  // Solo calcular si los planes están cargados
  if (!planConfigs.value || Object.keys(planConfigs.value).length === 0) {
    return 0;
  }

  const premiumTotal = calculatePlanTotal(
    "premium",
    additionalUsers.value,
    false,
  );
  return premiumTotal.finalTotal;
});

// Computed para obtener el total del plan seleccionado actualmente
const selectedPlanTotal = computed(() => {
  // Solo calcular si hay un plan seleccionado y planes disponibles
  if (selectedPlan.value && Object.keys(planConfigs.value).length > 0) {
    return calculatePlanTotal(selectedPlan.value, additionalUsers.value, false);
  }
  return {
    basePrice: 0,
    additionalUsersCost: 0,
    monthlySubtotal: 0,
    finalTotal: 0,
    annualDiscount: 0,
    currency: "€",
  };
});

// Función auxiliar para formatear precio con moneda
const formatPrice = (amount, currency = "€") => {
  return `${amount}${currency}`;
};

// Función para obtener información completa de un plan incluyendo su total
const getPlanInfo = (planKey, additionalUsersCount = 0) => {
  const plan = planConfigs.value[planKey];
  if (!plan) {
    console.warn(`Plan '${planKey}' no encontrado en getPlanInfo`);
    return null;
  }

  const totals = calculatePlanTotal(planKey, additionalUsersCount, false);
  const annualTotals = calculatePlanTotal(planKey, additionalUsersCount, true);

  return {
    ...plan,
    totals: {
      monthly: totals,
      annual: annualTotals,
      formatted: {
        monthly: formatPrice(totals.finalTotal, totals.currency),
        annual: formatPrice(annualTotals.finalTotal, annualTotals.currency),
        basePrice: formatPrice(totals.basePrice, totals.currency),
        additionalUsers: formatPrice(
          totals.additionalUsersCost,
          totals.currency,
        ),
      },
    },
  };
};

// Configuraciones de planes
const planConfigs2 = {
  basico: {
    title: "El plan más básico",
    planDisplayName: "Básico",
    badgeClasses: "bg-gray-100 text-heading",
    price: 36,
    gradientClasses: "bg-gradient-to-r from-gray-50 to-gray-100",
    offerText: "Oferta del 20%",
    features: [
      { text: "Realizar pedidos", included: false },
      { text: "Dar de alta más sucursales", included: false },
      { text: "Hacer reservas con google", included: false },
    ],
  },
  popular: {
    title: "El plan más popular",
    planDisplayName: "Popular",
    badgeClasses: "bg-blue-100 text-blue-800",
    price: 49,
    gradientClasses: "bg-gradient-to-r from-blue-50 to-indigo-100",
    offerText: "Oferta del 30%",
    features: [
      { text: "Dar de alta más sucursales", included: false },
      { text: "Hacer reservas con google", included: false },
    ],
  },
  plus: {
    title: "El plan plus",
    planDisplayName: "Plus",
    badgeClasses: "bg-purple-100 text-purple-800",
    price: 79,
    gradientClasses: "bg-gradient-to-r from-purple-50 to-pink-100",
    offerText: "Oferta del 35%",
    features: [],
  },
  premium: {
    title: "El plan premium",
    planDisplayName: "Premium",
    badgeClasses: "bg-gradient-to-r from-yellow-400 to-orange-500 text-white",
    price: 300,
    gradientClasses: "bg-gradient-to-r from-yellow-50 to-orange-100",
    offerText: "Oferta del más de un 50%",
    features: [
      {
        text: "Usuarios adicionales (2€/usuario adicional)",
        included: true,
        type: "additional-users",
      },
      { text: "Sistema de backup", included: true },
    ],
  },
};

// Función para mostrar el modal de confirmación
const showPlanConfirmation = (plan) => {
  planToConfirm.value = plan;
  showConfirmationModal.value = true;
};

// Función para verificar el método de pago
const checkPaymentMethod = async () => {
  try {
    checkingPaymentMethod.value = true;

    // Obtener información de la empresa para el código de país
    const companyRes = await companyStore.company();
    const company = companyRes.data.data;
    currentCountryCode.value = company.cod_country || 0;

    // Verificar el método de pago usando el endpoint específico
    const paymentMethodRes = await companyStore.getMethodPayment();

    // Verificar si la respuesta es un error de axios (el store retorna el error directamente)
    if (
      paymentMethodRes &&
      paymentMethodRes.response &&
      paymentMethodRes.response.status
    ) {
      // Es un error de axios
      if (paymentMethodRes.response.status === 404) {
        hasPaymentMethod.value = false;
      } else {
        throw paymentMethodRes; // Re-lanzar el error para que lo maneje el catch
      }
    } else if (
      paymentMethodRes &&
      paymentMethodRes.data &&
      paymentMethodRes.data.data
    ) {
      // Respuesta exitosa
      const paymentMethod = paymentMethodRes.data.data;

      // Si es España (código 782), verificar domiciliación bancaria
      if (isSpain.value) {
        // Para España debe tener método direct_debit y cuenta bancaria
        hasPaymentMethod.value = !!(
          paymentMethod.name === "direct_debit" && paymentMethod.$el
        );
      } else {
        // Para otros países, verificar que tenga cualquier método configurado
        hasPaymentMethod.value = !!(
          paymentMethod.name &&
          (paymentMethod.name === "paypal" || paymentMethod.name === "stripe")
        );
      }
    } else {
      hasPaymentMethod.value = false;
    }
  } catch (error) {
    console.error("Error al verificar método de pago:", error);
    hasPaymentMethod.value = false;

    // Manejar errores específicos del método de pago
    if (error.response?.status === 404) {
      alertService.warning("No tiene configurado un método de pago. Será redirigido para configurarlo.");
    } else if (error.response?.status === 403) {
      alertService.error("No tiene permisos para verificar el método de pago.");
    } else {
      alertService.error("Error al verificar método de pago. Por favor, inténtelo de nuevo.");
    }
  } finally {
    checkingPaymentMethod.value = false;
  }
};

// Función para confirmar el cambio de plan
const confirmPlanChange = async () => {
  if (!hasPaymentMethod.value) {
    // Si no tiene método de pago, navegar a la página de método de pago
    showConfirmationModal.value = false;
    router.push({ name: "admin.payment-method" });
    return;
  }

  // Si tiene método de pago, proceder con el cambio de plan
  try {
    // console.log("Plan contratado")
    // console.log( planToConfirm.value )
    // console.log( additionalUsers.value )
    // console.log( totalPremiumPrice.value )

    // console.log( allPlanTotals.value )

    // // Calcular total del plan básico
    // const basico = calculatePlanTotal('basico');
    // console.log(basico.finalTotal); // 36

    // // Calcular plan premium con 3 usuarios adicionales
    // const premium = calculatePlanTotal('premium', 3);
    // console.log(premium.finalTotal); // 205 (199 + 6€ de usuarios)

    // // Calcular con descuento anual
    // const premiumAnual = calculatePlanTotal('premium', 3, true);
    // console.log(premiumAnual.finalTotal); // Precio con descuento aplicado

    // // Usar la función de formato
    // console.log(formatPrice(205)); // "205€"

    // // Obtener información completa
    // const planInfo = getPlanInfo('premium', 2);
    // console.log(planInfo.totals.formatted.monthly); // "203€"

    const planCurrent = calculatePlanTotal(
      planToConfirm.value,
      additionalUsers.value,
    );
    // console.log("planCurrent");
    // console.log(planCurrent.finalTotal);

    const res = await subscriptionStore.createSubscription({
      company_id: companyStore.currentCompany.id,
      interval_days: 30,
      plan_name: planToConfirm.value,
      service_id: 1,
      total: planCurrent.finalTotal,
      payment_method_name: companyStore.currentMethodPayment.name,
      user_id: 1,
      data: {
        userExtra: additionalUsers.value,
        plan_name: planToConfirm.value,
        planDetails: planCurrent,
      },
    });

    if (res.status == 201) {
      await subscriptionStore.fetchSubscriptionsByCompany(
        companyStore.currentCompany.id,
      );
      alertService.success("Plan cambiado exitosamente");
      showConfirmationModal.value = false;
    } else {
      alertService.error("Ah ocurrido un error");
    }

    // Actualizar estado de suscripción si es necesario
    // isSubscribed.value = planToConfirm.value;
  } catch (error) {
    console.error("Error al cambiar plan:", error);

    // Manejar errores específicos de cambio de plan
    if (error.response?.status === 400) {
      alertService.error("Los datos del plan no son válidos. Verifique la información.");
    } else if (error.response?.status === 402) {
      alertService.error("Error de pago. Verifique su método de pago.");
    } else if (error.response?.status === 403) {
      alertService.error("No tiene permisos para cambiar el plan de suscripción.");
    } else if (error.response?.status === 409) {
      alertService.error("Conflicto al cambiar el plan. Intente nuevamente.");
    } else {
      alertService.error("Error al cambiar el plan. Inténtelo de nuevo.");
    }
  }
};

// Función para cancelar el modal
const cancelPlanChange = () => {
  showConfirmationModal.value = false;
  planToConfirm.value = "basico";
};

// Funciones para el modal de cancelación
const showCancelPlanModal = () => {
  showCancelModal.value = true;
};

const handleCancelPlan = async () => {
  try {
    processingCancellation.value = true;

    // Aquí iría la lógica para cancelar el plan
    // await companyStore.cancelPlan();

    alertService.success("Plan cancelado exitosamente");
    showCancelModal.value = false;

    // Redirigir o actualizar estado según sea necesario
    // router.push({ name: "admin.dashboard" });
  } catch (error) {
    console.error("Error al cancelar plan:", error);

    // Manejar errores específicos de cancelación de plan
    if (error.response?.status === 403) {
      alertService.error("No tiene permisos para cancelar el plan de suscripción.");
    } else if (error.response?.status === 409) {
      alertService.error("No se puede cancelar el plan en este momento. Intente nuevamente más tarde.");
    } else {
      alertService.error("Error al cancelar el plan. Inténtelo de nuevo.");
    }
  } finally {
    processingCancellation.value = false;
  }
};

const closeCancelModal = () => {
  showCancelModal.value = false;
};

// Variables para controlar reintentos
const maxRetries = 3;
const retryDelay = 1000;
const loadingTimeout = 10000; // 10 segundos

// Cargar datos iniciales
const loadInitialData = async (retryCount = 0) => {
  try {
    // Verificar que existe una compañía válida
    if (!companyStore.currentCompany?.id) {
      if (retryCount < maxRetries) {
        console.log(`Compañía no disponible, reintento ${retryCount + 1}/${maxRetries}`);
        setTimeout(() => loadInitialData(retryCount + 1), retryDelay);
        return;
      } else {
        console.error("Compañía no disponible después de varios reintentos");
        alertService.error("No se pudo cargar la información de la compañía. Por favor, recarga la página.");
        loadingPlans.value = false;
        globalState.isLoading = false;
        return;
      }
    }

    loadingPlans.value = true;
    globalState.isLoading = true;

    // Timeout para evitar carga indefinida
    const timeoutId = setTimeout(() => {
      if (loadingPlans.value) {
        console.error("Timeout al cargar planes de pricing");
        alertService.error("La carga de planes está tardando demasiado. Por favor, inténtelo de nuevo.");
        loadingPlans.value = false;
        globalState.isLoading = false;
      }
    }, loadingTimeout);

    const pricingPlanShow = await pricingPlansStore.getPricingPlanShow();

    // Verificar que la respuesta tenga la estructura esperada
    if (!pricingPlanShow?.plan?.plans || !Array.isArray(pricingPlanShow.plan.plans)) {
      console.error("La respuesta del API no tiene la estructura esperada");
      alertService.error("Error en la estructura de datos de los planes");
      throw new Error("La respuesta del API no tiene la estructura esperada");
    }

    // Mapear los planes dinámicos a la estructura esperada
    const mappedPlans = mapDynamicPlans(pricingPlanShow.plan.plans);
    dynamicPlans.value = mappedPlans;

    // plan contractado por la compañia
    const res = await subscriptionStore.fetchSubscriptionsByCompany(
      companyStore.currentCompany.id,
    );

    // Establecer el primer plan como seleccionado por defecto si existe
    if (Object.keys(mappedPlans).length > 0) {
      selectedPlan.value = Object.keys(mappedPlans)[0];
    } else {
      console.warn("No se encontraron planes después del mapeo");
    }

    await checkPaymentMethod();

    // Limpiar timeout si la carga fue exitosa
    clearTimeout(timeoutId);
  } catch (error) {
    console.error("Error al cargar los planes de pricing:", error);

    // Limpiar timeout en caso de error
    clearTimeout(timeoutId);

    // Mostrar error más específico según el tipo de error
    if (error.response?.status === 404) {
      alertService.error("No se encontró el servicio de planes. Por favor, contacte al administrador.");
    } else if (error.response?.status === 403) {
      alertService.error("No tiene permisos para ver los planes de suscripción.");
    } else if (error.message?.includes("Compañía no disponible")) {
      // Error ya manejado arriba
    } else {
      alertService.error("Error al cargar los planes de suscripción. Por favor, inténtelo de nuevo.");
    }
  } finally {
    loadingPlans.value = false;
    globalState.isLoading = false;
  }
};

// Watch para observar cambios en la compañía actual
watch(
  () => companyStore.currentCompany?.id,
  (newValue, oldValue) => {
    if (newValue) {
      loadInitialData();
    }
  },
  { immediate: true }, // Ejecutar inmediatamente si ya hay una compañía
);

// Cargar datos al montar el componente
onMounted(async () => {
  await companyStore.companyInstance();
  // loadInitialData() será ejecutado por el watch cuando companyStore.currentCompany cambie
});
</script>

<template>
  <div class="mx-auto max-w-6xl p-5 pb-20">
    <h1 class="mb-10 text-center text-3xl font-bold text-heading">
      Elige el plan adecuado para ti
    </h1>

    <div v-if="loadingPlans" class="flex items-center justify-center py-20">
      <div
        class="h-12 w-12 animate-spin rounded-full border-b-2 border-primary"
      ></div>
      <span class="ml-3 text-lg text-gray-600">Cargando planes...</span>
    </div>

    <div
      v-else-if="Object.keys(planConfigs).length === 0"
      class="flex items-center justify-center py-20"
    >
      <div class="text-center">
        <div class="mb-4 text-6xl">⚠️</div>
        <h3 class="mb-2 text-xl font-semibold text-gray-800">
          No se pudieron cargar los planes
        </h3>
        <p class="text-gray-600">Por favor, inténtelo de nuevo más tarde.</p>
        <button
          @click="loadInitialData"
          class="hover:bg-primary-dark mt-4 rounded-lg bg-primary px-6 py-2 text-white transition-colors"
        >
          Reintentar
        </button>
      </div>
    </div>

    <div v-else class="grid grid-cols-1 gap-8 lg:grid-cols-2">
      <div class="flex flex-col space-y-4">
        <!-- Planes dinámicos -->
        <div
          v-if="Object.keys(planConfigs).length > 0"
          v-for="(planConfig, planKey) in planConfigs"
          :key="planKey"
          class="relative transform cursor-pointer rounded-lg p-6 shadow-lg transition-all duration-300"
          :class="[
            selectedPlan === planKey
              ? 'scale-[1.02] border border-transparent bg-primary text-white shadow-xl'
              : 'border border-gray-200 bg-white',
            { 'hover:scale-[1.02] hover:shadow-xl': selectedPlan !== planKey },
          ]"
          @click="selectPlan(planKey)"
        >
          <div class="flex flex-col items-center justify-between sm:flex-row">
            <div class="mb-4 flex items-center space-x-3 sm:mb-0">
              <div
                class="flex h-8 w-8 items-center justify-center rounded-full border-2 transition-colors"
                :class="
                  selectedPlan === planKey ? 'border-white' : 'border-gray-400'
                "
              >
                <svg
                  v-if="selectedPlan === planKey"
                  class="h-4 w-4 text-white"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path
                    fill-rule="evenodd"
                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                    clip-rule="evenodd"
                  ></path>
                </svg>
              </div>
              <span class="text-xl font-bold">{{
                planConfig.planDisplayName
              }}</span>
            </div>
            <div
              class="mb-4 rounded-full bg-gray-800 px-4 py-2 text-xs font-semibold text-white sm:mb-0"
            >
              {{ planConfig.offerText.toUpperCase() }}
            </div>
            <div class="text-center sm:text-right">
              <span class="text-3xl font-bold">{{ planConfig.price }}€</span>
              <span class="ml-2 text-sm opacity-70">Por mes</span>
            </div>
          </div>
        </div>
      </div>

        <!-- Tarjetas de detalles de planes -->
      <div class="card-container">
        <Transition name="fade">
          <!-- Tarjeta de detalle activa -->
          <SubscriptionCard
            v-if="selectedPlan && planConfigs[selectedPlan] && Object.keys(planConfigs).length > 0"
            :key="selectedPlan"
            :plan-id="selectedPlan"
            :selected-plan="selectedPlan"
            :is-subscribed="isSubscribed"
            :title="planConfigs[selectedPlan].title"
            :plan-display-name="planConfigs[selectedPlan].planDisplayName"
            :badge-classes="planConfigs[selectedPlan].badgeClasses"
            :features="planConfigs[selectedPlan].features"
            :price="planConfigs[selectedPlan].price"
            :additional-users="additionalUsers"
            :additional-users-cost="additionalUsersCost"
            :gradient-classes="planConfigs[selectedPlan].gradientClasses"
            :offer-text="planConfigs[selectedPlan].offerText"
            :hasPaymentMethod="
              companyStore.currentMethodPayment?.name != undefined
            "
            @show-confirmation="showPlanConfirmation"
            @cancel-plan="showCancelPlanModal"
            @increment-users="incrementAdditionalUsers"
            @decrement-users="decrementAdditionalUsers"
          />
        </Transition>
      </div>
    </div>

    <!-- Modal de confirmación -->
    <ModalConfirmPlan
      :show="showConfirmationModal"
      :plan-to-confirm="planToConfirm"
      :additional-users="additionalUsers"
      :additional-users-cost="additionalUsersCost"
      :total-premium-price="totalPremiumPrice"
      :checking-payment-method="checkingPaymentMethod"
      :has-payment-method="hasPaymentMethod"
      :is-spain="isSpain"
      @confirm="confirmPlanChange"
      @cancel="cancelPlanChange"
    />

    <!-- Modal de cancelación de plan -->
    <ModalCancelPlan
      :show="showCancelModal"
      :processing="processingCancellation"
      @confirm="handleCancelPlan"
      @cancel="closeCancelModal"
    />
  </div>
</template>

<style scoped>
/* Estilos de transición simplificados - solo fade sin movimiento */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.4s ease;
  position: absolute;
  width: 100%;
  top: 0;
  left: 0;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.fade-enter-to,
.fade-leave-from {
  opacity: 1;
}

/* Contenedor de tarjetas */
.card-container {
  position: relative;
  min-height: 520px;
  /* Altura fija que debe acomodar la tarjeta más alta */
  width: 100%;
}

/* Tarjetas con posicionamiento absoluto */
.plan-detail-card {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
}

/* Solución para evitar el salto de la barra de desplazamiento */
:root {
  overflow-y: scroll;
  /* Fuerza siempre la barra de desplazamiento */
  scrollbar-width: thin;
  /* Para Firefox */
}

/* Para navegadores basados en webkit (Chrome, Safari) */
::-webkit-scrollbar {
  width: 8px;
  /* Ancho de la barra de desplazamiento */
}

::-webkit-scrollbar-track {
  background: transparent;
}

::-webkit-scrollbar-thumb {
  background-color: rgba(0, 0, 0, 0.2);
  border-radius: 10px;
}
</style>
