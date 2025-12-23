<script setup>
import { ref, computed, onMounted, watch } from "vue";
import { ErrorMessage } from "vee-validate";
import alertService from "../../../services/alertService";
import {
  useCompanyStore,
  useCountryCodeStore,
  useToastHandlerTenantStore,
  useGlobalStateStore,
} from "@/stores";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useI18n } from "vue-i18n";

// Composables
const { t } = useI18n();
const companyStore = useCompanyStore();
const countryCodeStore = useCountryCodeStore();
const toastHandler = useToastHandlerTenantStore();
const toastService = useToastServiceTenant();
const globalState = useGlobalStateStore();

// Estado reactivo
const loading = ref({
  isActive: false,
});

const form = ref({
  id: "",
  payment_method: "",
  bank_account: "",
  // account_holder: "",
  mandate_signed: false,
});
const $el = ref(null);

const errors = ref({});
const company_id = ref("");
const currentCountry = ref(null);
const countries = ref([]);

// Computed properties
const isSpain = computed(() => {
  return currentCountry.value?.cod_country === 782;
});

const currentCountryName = computed(() => {
  if (!currentCountry.value) return "";
  return currentCountry.value.name_es || currentCountry.value.name || "";
});

// Esquema de validación
const paymentMethodSchema = computed(() => {
  if (isSpain.value) {
    return {
      bank_account: (value) => {
        if (!value) return "El número de cuenta es obligatorio";
        if (!validateIban(value)) return "Formato de IBAN inválido";
        return true;
      },
      // account_holder: 'required|min:2|max:100',
      mandate_signed: (value) => {
        return value === true || "Debe firmar el mandato SEPA para continuar";
      },
    };
  } else {
    return {
      payment_method: "required",
    };
  }
});

// Métodos
const getPaymentMethodDescription = () => {
  if (isSpain.value) {
    return "Para empresas españolas es obligatorio usar domiciliación bancaria según la normativa SEPA.";
  }
  return "Seleccione su método de pago preferido entre las opciones disponibles.";
};

const formatIban = (event) => {
  let value = event.target.value.replace(/\s/g, "").toUpperCase();
  // Limitar a 34 caracteres (máximo IBAN)
  value = value.substring(0, 34);
  let formatted = value.replace(/(.{4})/g, "$1 ").trim();
  form.value.bank_account = formatted;
};

const validateIban = (iban) => {
  // Validación básica de IBAN español
  const cleanIban = iban.replace(/\s/g, "");
  if (cleanIban.length < 15) return false;
  if (cleanIban.startsWith("ES") && cleanIban.length !== 24) return false;
  return true;
};

const selectPaymentMethod = (method) => {
  form.value.payment_method = method;
};

const loadCompanyData = async () => {
  try {
    loading.value.isActive = true;

    // Cargar países
    const countriesRes = await countryCodeStore.fetchLists("?enable=true");
    countries.value = countriesRes;

    // Cargar datos de la compañía
    const companyRes = await companyStore.company();
    const data = companyRes.data.data;

    if (data.length === 0) {
      return;
    }

    company_id.value = data.id;

    // Encontrar el país actual
    currentCountry.value = countries.value.find(
      (country) => country.cod_country === data.cod_country,
    );

    // Cargar datos del método de pago si existen
    if (data.payment_method_data) {
      form.value = {
        id: data.payment_method_data.id || "",
        payment_method: data.payment_method_data.payment_method || "",
        bank_account: data.payment_method_data.bank_account || "",
        // account_holder: data.payment_method_data.account_holder || "",
        mandate_signed: data.payment_method_data.mandate_signed || false,
      };
    }
  } catch (err) {
    alertService.error(err.message || "Error al cargar los datos");
    console.error(err);
  }
};

const saveForm = async (values) => {
  let res;
  try {
    loading.value.isActive = true;

    // Preparar datos según el tipo de país
    const paymentData = {
      company_id: company_id.value,
      ...values,
    };

    if (isSpain.value) {
      paymentData.payment_method = "direct_debit";
    }

    errors.value = {};
    if (isSpain.value) {
      res = await companyStore.paymentMethodBankAccount(paymentData);
    } else {
      if (form.value.payment_method == "paypal") {
        res = await companyStore.paymentMethodPaypal(paymentData);
      } else {
        res = await companyStore.paymentMethodStripe(paymentData);
      }
    }
  } catch (error) {
    res = error;
  }
  loading.value.isActive = false;
  toastHandler.handleAlertRes(
    res,
    t("label.payment_method_add") || "Método de pago actualizado correctamente",
  );
};

// Lifecycle
onMounted(async () => {
  globalState.isLoading = true;
  // loading.value.isActive = true;
  try {
    // Esperar a que loadCompanyData termine antes de continuar
    await loadCompanyData();

    toastHandler.toastServiceTenant = toastService;
    await companyStore.getMethodPayment();

    form.value.payment_method = companyStore.currentMethodPayment?.name;
    $el.value = companyStore.currentMethodPayment?.$el || null;

    // Asegurar que el loading se desactive al final
    // loading.value.isActive = false;
    globalState.isLoading = false;
  } catch (error) {
    // Asegurarse de que el loading se desactive en caso de error
    // loading.value.isActive = false;
    console.error("Error en onMounted:", error);
  }
  globalState.isLoading = false;
});

// Watchers
watch(
  () => currentCountry.value,
  (newCountry) => {
    if (newCountry) {
      // Limpiar formulario cuando cambia el país
      if (isSpain.value) {
        form.value.payment_method = "direct_debit";
      } else {
        form.value.bank_account = "";
        // form.value.account_holder = ''
        form.value.mandate_signed = false;
        form.value.payment_method = "";
      }
    }
  },
);
</script>

<template>
  <vee-form :validation-schema="paymentMethodSchema" @submit="saveForm">
    <div class="flex flex-col">
      <!-- Título del formulario -->
      <div class="mb-6">
        <h3 class="text-lg font-semibold text-gray-800">
          {{
            $t("label.payment_method_selection") ||
            "Selección de Método de Pago"
          }}
        </h3>
        <p class="mt-1 text-sm text-gray-600">
          {{ getPaymentMethodDescription() }}
        </p>
      </div>

      <!-- Información del país actual -->
      <div class="mb-6 rounded-lg border border-blue-200 bg-blue-50 p-4">
        <div class="flex items-center">
          <i class="lab lab-info-circle mr-2 text-blue-500"></i>
          <span class="text-sm text-blue-700">
            <strong>País:</strong> {{ currentCountryName }}
            <span v-if="isSpain" class="ml-2 text-green-600"
              >(Domiciliación bancaria requerida)</span
            >
          </span>
        </div>
      </div>

      <!-- Métodos de pago para España -->
      <div v-if="isSpain" class="space-y-6">
        <div class="" v-if="$el != null">
          <!-- Alerta de que tiene un metodo de pago registrado -->
          <div
            class="mb-4 rounded-lg border border-yellow-200 bg-yellow-50 p-3 text-yellow-800"
          >
            Ya tiene un método de pago registrado. Si lo cambia, se actualizará
            el método de pago actual.
          </div>
        </div>
        <!-- Domiciliación bancaria -->
        <div class="rounded-lg border border-gray-200 p-6">
          <div class="mb-4 flex items-center">
            <i class="lab lab-bank mr-3 text-xl text-green-500"></i>
            <h4 class="text-lg font-medium text-gray-800">
              Domiciliación Bancaria
            </h4>
            <span
              class="ml-auto rounded-full bg-green-100 px-2 py-1 text-xs text-green-800"
            >
              Método obligatorio
            </span>
          </div>

          <!-- Número de cuenta bancaria -->

          <div class="mb-4">
            <label for="bank_account" class="db-field-title required">
              {{
                $t("label.bank_account") || "Número de cuenta bancaria (IBAN)"
              }}
            </label>
            <vee-field
              v-model="form.bank_account"
              v-bind:class="errors.bank_account ? 'invalid' : ''"
              type="text"
              id="bank_account"
              name="bank_account"
              class="db-field-control"
              :placeholder="$el != null ? $el : 'ES00 0000 0000 0000 0000 0000'"
              @input="formatIban"
            />
            <ErrorMessage class="text-red-600" name="bank_account" />
            <small class="db-field-alert" v-if="errors.bank_account">{{
              errors.bank_account[0]
            }}</small>
          </div>

          <!-- Titular de la cuenta -->
          <!-- <div class="mb-4">
                        <label for="account_holder" class="db-field-title required">
                            {{ $t("label.account_holder") || "Titular de la cuenta" }}
                        </label>
                        <vee-field
                            v-model="form.account_holder"
                            v-bind:class="errors.account_holder ? 'invalid' : ''"
                            type="text"
                            id="account_holder"
                            name="account_holder"
                            class="db-field-control"
                        />
                        <ErrorMessage class="text-red-600" name="account_holder" />
                        <small class="db-field-alert" v-if="errors.account_holder">{{
                            errors.account_holder[0]
                        }}</small>
                    </div> -->

          <!-- Firma del mandato -->
          <div class="rounded-lg border border-yellow-200 bg-yellow-50 p-4">
            <div class="flex items-start">
              <input
                type="checkbox"
                id="mandate_signed"
                v-model="form.mandate_signed"
                class="mr-3 mt-1"
              />
              <div>
                <label
                  for="mandate_signed"
                  class="cursor-pointer text-sm font-medium text-gray-700"
                >
                  {{
                    $t("label.mandate_signature") || "Firma del mandato SEPA"
                  }}
                </label>
                <p class="mt-1 text-xs text-gray-600">
                  Al marcar esta casilla, autorizo a la empresa a realizar
                  cobros mediante domiciliación bancaria según la normativa
                  SEPA.
                </p>
              </div>
            </div>
            <vee-field
              v-model="form.mandate_signed"
              type="hidden"
              name="mandate_signed"
            />
            <ErrorMessage class="text-red-600" name="mandate_signed" />
            <small class="db-field-alert" v-if="errors.mandate_signed">{{
              errors.mandate_signed[0]
            }}</small>
          </div>
        </div>
      </div>

      <!-- Métodos de pago para otros países -->
      <div v-else class="space-y-6">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
          <!-- PayPal -->
          <div
            class="cursor-pointer rounded-lg border p-6 transition-all duration-200"
            :class="
              form.payment_method === 'paypal'
                ? 'border-blue-500 bg-blue-50'
                : 'border-gray-200 hover:border-gray-300'
            "
            @click="selectPaymentMethod('paypal')"
          >
            <div class="mb-3 flex items-center">
              <input
                type="radio"
                id="paypal"
                value="paypal"
                v-model="form.payment_method"
                class="mr-3"
              />
              <i class="lab lab-paypal mr-3 text-2xl text-blue-600"></i>
              <h4 class="text-lg font-medium text-gray-800">PayPal</h4>
            </div>
            <p class="ml-8 text-sm text-gray-600">
              Pago seguro a través de PayPal. Acepta tarjetas de crédito y
              débito.
            </p>
          </div>

          <!-- Stripe -->
          <div
            class="cursor-pointer rounded-lg border p-6 transition-all duration-200"
            :class="
              form.payment_method === 'stripe'
                ? 'border-purple-500 bg-purple-50'
                : 'border-gray-200 hover:border-gray-300'
            "
            @click="selectPaymentMethod('stripe')"
          >
            <div class="mb-3 flex items-center">
              <input
                type="radio"
                id="stripe"
                value="stripe"
                v-model="form.payment_method"
                class="mr-3"
              />
              <i class="lab lab-stripe mr-3 text-2xl text-purple-600"></i>
              <h4 class="text-lg font-medium text-gray-800">Stripe</h4>
            </div>
            <p class="ml-8 text-sm text-gray-600">
              Procesamiento de pagos con tarjeta de crédito y débito de forma
              segura.
            </p>
          </div>
        </div>

        <!-- Campo oculto para validación -->
        <vee-field
          v-model="form.payment_method"
          type="hidden"
          name="payment_method"
        />
        <ErrorMessage class="text-red-600" name="payment_method" />
        <small class="db-field-alert" v-if="errors.payment_method">{{
          errors.payment_method[0]
        }}</small>
      </div>

      <!-- Botón de guardar -->
      <div class="mt-6 w-full border-t border-gray-200 py-6">
        <button
          type="submit"
          class="db-btn bg-primary text-white"
          :disabled="loading.isActive"
        >
          <i class="lab lab-save mr-2"></i>
          <span>{{ $t("button.save") || "Guardar" }}</span>
        </button>
      </div>
    </div>
  </vee-form>
</template>

<style scoped>
.db-field-title.required::after {
  content: " *";
  color: #ef4444;
}

.db-field-control.invalid {
  border-color: #ef4444;
}

.db-field-alert {
  color: #ef4444;
  font-size: 0.875rem;
  margin-top: 0.25rem;
}

.db-btn {
  @apply rounded-lg px-4 py-2 font-medium transition-colors duration-200;
}

.db-btn:disabled {
  @apply cursor-not-allowed opacity-50;
}

.bg-primary {
  background-color: #3b82f6;
}

.bg-primary:hover:not(:disabled) {
  background-color: #2563eb;
}
</style>
