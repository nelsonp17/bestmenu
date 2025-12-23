<script setup lang="ts">
import Dialog from "primevue/dialog";
import InputText from "primevue/inputtext";
import Button from "primevue/button";
import { computed, onMounted, ref } from "vue";
import Stepper from "primevue/stepper";
import StepList from "primevue/steplist";
import Step from "primevue/step";
import StepPanel from "primevue/steppanel";
import StepPanels from "primevue/steppanels";
import Select from "primevue/select";
import ToggleButton from "primevue/togglebutton";
import axios from "axios";
import * as Yup from "yup";
import { useGeoDataStore } from "@/stores/geoData";
import { useEnumsStore } from "@/stores/enums";
import { generateTenant, selectElem } from "@/utils/faker/tenant";
import { useToastService } from "@/components_central/services/useToastService";

const toastService = useToastService();
const props = defineProps({
  visible: Boolean,
});
const geoDataStore = useGeoDataStore();
const enumsStore = useEnumsStore();

const countries = computed(() => geoDataStore.countries);
const states = computed(() => geoDataStore.states);
const cities = computed(() => geoDataStore.cities);
const testingTimes = ref([
  { name: "7 días", value: 7 },
  { name: "14 días", value: 14 },
  { name: "1 mes", value: 30 },
]);
// const statusIn = computed(() => enumsStore.enums.statusIn || []);

const dialogVisible = computed({
  get: () => props.visible,
  set: (val) => emit("update:visible", val),
});
const loadData = ref(false);
const sendData = ref(false);

const emit = defineEmits(["update:visible"]);
const domains = ref([]);
const form = ref({
  id: "",
  selectDomain: "",
  domain: "",
  emailAdmin: "",

  // restaurant
  dniNif: "",
  contact: "",
  email: "",
  phone: "",
  name: "",
  country: 782, // España por defecto
  state: "",
  city: "",
  address: "",
  zip_code: "",

  // avanzado
  dataTest: false,
  testingPhase: false,
  testingTime: "",
  // status: '',
});
// Errores del formulario
const errors = ref<Record<string, string>>({});
// Paso actual
const currentStep = ref("1");
const domainMain = ref("");

// Esquema de validación con Yup
const validationSchema = Yup.object().shape({
  id: Yup.string().required("El nombre del Tenant es obligatorio."),
  selectDomain: Yup.string().required("El dominio es obligatorio."),
  domain: Yup.string().required("El subdominio es obligatorio."),
  emailAdmin: Yup.string()
    .email("Debe ser un correo válido.")
    .required("El correo del administrador es obligatorio."),
  name: Yup.string().required("El nombre del restaurante es obligatorio."),
  dniNif: Yup.string().required("El NIF es obligatorio."),
  contact: Yup.string().required("El contacto es obligatorio."),
  phone: Yup.string().required("El teléfono es obligatorio."),
  email: Yup.string()
    .email("Debe ser un correo válido.")
    .required("El correo es obligatorio."),
  address: Yup.string().required("La dirección es obligatoria."),
  zip_code: Yup.string().required("El código postal es obligatorio."),
  country: Yup.string().required("El país es obligatorio."),
  state: Yup.string().required("El provincia es obligatoria."),
  city: Yup.string().required("La población es obligatoria."),
  testingTime: Yup.string().when("testingPhase", {
    is: true,
    then: (schema) =>
      schema.required(
        "El tiempo de prueba es obligatorio si está habilitado el período de prueba.",
      ),
  }),
  // status: Yup.string().required('El estatus es obligatorio.'),
});

const changeCountry = async () => {
  const selectedCountry = form.value.country;
  if (selectedCountry) {
    await geoDataStore.fetchStates(selectedCountry);
  }
};

const changeState = async () => {
  const selectedState = form.value.state;
  if (selectedState) {
    await geoDataStore.fetchCities(selectedState);
  }
};
const focusoutSubdomain = () => {
  if (form.value.domain.lastIndexOf("." + form.value.selectDomain)) {
    domainMain.value = "." + form.value.selectDomain;
    form.value.domain = form.value.domain + domainMain.value;
  } else {
    domainMain.value = "." + form.value.selectDomain;
  }
};
const changeSelectDomain = () => {
  if (form.value.domain != "") {
    form.value.domain = form.value.domain.replace(
      domainMain.value,
      "." + form.value.selectDomain,
    );
    domainMain.value = "." + form.value.selectDomain;
  }
};
// Validar el paso actual
const validateStep = async (step: number) => {
  try {
    errors.value = {}; // Limpiar errores previos

    // Campos a validar según el paso
    const fieldsToValidate: any = {
      1: ["id", "selectDomain", "domain", "emailAdmin"],
      2: ["name", "dniNif", "address", "zip_code", "country", "state", "city"],
      3: ["contact", "email", "phone"],
      4: ["testingTime"],
    };

    // Crear un esquema parcial para el paso actual
    const stepSchema = validationSchema.pick(fieldsToValidate[step]);

    // console.log('Paso actual:', step);
    // console.log('Campos a validar:', fieldsToValidate[step]);
    // console.log('Esquema de validación:', stepSchema);
    // console.log('Datos del formulario:', form.value);
    // console.log('Errores actuales:', errors.value);

    // Validar los campos del paso actual
    await stepSchema.validate(form.value, { abortEarly: false });

    // Limpiar errores del paso actual
    fieldsToValidate[step].forEach((field: string | number) => {
      delete errors.value[field];
    });

    if (step == 4) {
      // Validar el formulario completo
      await sendForm();
    } else {
      // Avanzar al siguiente paso
      currentStep.value = (step + 1).toString();
    }
  } catch (err: any) {
    // Capturar errores de validación
    if (err.inner) {
      err.inner.forEach((error: any) => {
        errors.value[error.path] = error.message;
      });
    }
  }
};

const getDomains = async () => {
  try {
    const res = await axios.get("/dashboard/domains");
    const data = res.data.data || [];
    if (data?.length > 0 && res.status == 200) {
      domains.value = data;
    }
  } catch (e) {
    console.error(e);
  }
};

// Función enviar el formulario
const sendForm = async () => {
  sendData.value = true;
  try {
    form.value.phone = form.value.phone.replaceAll(/\D/g, "");
    const res = await axios.post("/dashboard/tenant", form.value);
    if (res.status === 200 || res.status === 201) {
      // Aquí puedes manejar la respuesta después de enviar el formulario
      //console.log('Formulario enviado con éxito:', res.data);
      // Puedes cerrar el diálogo o hacer otra acción
      dialogVisible.value = false;
      form.value = {
        id: "",
        selectDomain: "",
        domain: "",
        emailAdmin: "",

        // restaurant
        dniNif: "",
        contact: "",
        phone: "",
        email: "",
        name: "",
        country: 782, // España por defecto
        state: "",
        city: "",
        address: "",
        zip_code: "",

        // avanzado
        dataTest: false,
        testingPhase: false,
        testingTime: "",
        // status: '',
      };
      currentStep.value = "1";
      toastService.success(
        "El proceso se ha añadido a la cola",
        "Proceso en cola",
      );
    } else {
      toastService.error("Error al enviar el formulario", "Error");
    }
  } catch (err: any) {
    if (err.response.status === 422 && err.response.data.errors) {
      toastService.error(err.response.data.message, "Error");
      // err.response.data.errors.forEach((error: any) => {
      //     console.error(`${error.path}: ${error.message}`);
      // });
    } else {
      toastService.error("Ah ocurrido un error al crear el tenant", "Error");
    }
  }
  sendData.value = false;
};
const handleDataTest = async () => {
  if (domains.value.length == 0 || countries.value.length == 0) {
    return;
  }
  loadData.value = true;

  const data = generateTenant(domains.value, countries.value);
  // console.log("data: ", data)

  form.value.selectDomain = data.selectDomain.domain;
  form.value.name = data.name;
  form.value.dniNif = data.dniNif;
  form.value.contact = data.contact;
  form.value.phone = data.phone;
  form.value.email = data.email.toLocaleLowerCase();
  form.value.emailAdmin = data.emailAdmin.toLocaleLowerCase();
  form.value.id = data.id;
  form.value.domain = data.domain + "." + data.selectDomain.domain;
  domainMain.value = "." + data.selectDomain.domain;
  form.value.address = data.address;
  form.value.zip_code = data.zip_code;
  form.value.country = data.country.cod_country;
  // form.value.status = data.status

  await changeCountry();
  form.value.state = selectElem(states.value).cod_state;

  await changeState();
  form.value.city = selectElem(cities.value).id;

  loadData.value = false;
};

onMounted(async () => {
  await getDomains();
  await enumsStore.fetchEnums();

  // Fetch initial data or perform any setup needed
  if (!countries.value.length) {
    await geoDataStore.fetchCountries("?enable=true");
  }
  // Si el país por defecto es España, cargar provincias automáticamente
  if (form.value.country === 782) {
    await changeCountry();
  }
});
</script>

<template>
  <Dialog
    v-model:visible="dialogVisible"
    modal
    header="Agregar un restaurante"
    :style="{ width: '55rem' }"
  >
    <div class="card flex justify-center">
      <Stepper v-model:value="currentStep" class="w-full">
        <StepList>
          <Step value="1">General</Step>
          <Step value="2">Datos fiscales</Step>
          <Step value="3">Datos contacto</Step>
          <Step value="4">Avanzado</Step>
        </StepList>
        <StepPanels>
          <!-- Se dejo comentado este campo porque no se estaba usando, se deja como referencia -->
          <!-- <StepPanel v-slot="{ activateCallback }" value="1"> -->
          <StepPanel value="1">
            <div class="flex flex-col">
              <!-- Datos generales -->
              <div class="mb-4">
                <label for="id" class="required mb-1 w-full"
                  >Nombre del restaurante</label
                >
                <InputText
                  id="id"
                  v-model="form.id"
                  class="w-full flex-auto"
                  placeholder="Nombre del restaurante"
                />
                <small class="p-error" v-if="errors.id">{{ errors.id }}</small>
              </div>

              <div class="mb-4">
                <label for="selectDomain" class="required mb-1 w-full"
                  >Seleccione el dominio</label
                >
                <Select
                  v-model="form.selectDomain"
                  :options="domains"
                  optionLabel="domain"
                  option-value="domain"
                  placeholder="Seleccione un dominio"
                  checkmark
                  :highlightOnSelect="false"
                  class="db-field-control w-full"
                  @change="changeSelectDomain"
                />
                <small class="p-error" v-if="errors.selectDomain">{{
                  errors.selectDomain
                }}</small>
              </div>

              <div class="mb-4">
                <label for="domain" class="required mb-1 w-full"
                  >Subdominio</label
                >
                <InputText
                  id="domain"
                  v-model="form.domain"
                  class="w-full flex-auto"
                  :placeholder="
                    form.selectDomain == ''
                      ? `food.localhost`
                      : `food.${form.selectDomain}`
                  "
                  @change="focusoutSubdomain"
                />
                <small class="p-error" v-if="errors.domain">{{
                  errors.domain
                }}</small>
              </div>
              <div class="mb-8">
                <label for="emailAdmin" class="required mb-1 w-full"
                  >Correo del administrador</label
                >
                <InputText
                  id="emailAdmin"
                  v-model="form.emailAdmin"
                  class="w-full flex-auto"
                  placeholder="Correo electrónico"
                />
                <small class="p-error" v-if="errors.emailAdmin">{{
                  errors.emailAdmin
                }}</small>
              </div>
            </div>
            <div class="flex justify-between pt-6">
              <Button
                size="small"
                variant="text"
                severity="contrast"
                type="button"
                :label="!loadData ? 'Cargar data' : 'Cargando data...'"
                :loading="loadData"
                @click="handleDataTest"
              />
              <Button
                label="Siguiente"
                icon="pi pi-arrow-right"
                iconPos="right"
                @click="validateStep(1)"
              />
            </div>
          </StepPanel>
          <StepPanel v-slot="{ activateCallback }" value="2">
            <div class="flex flex-col">
              <div class="mb-4 flex gap-4">
                <label for="name" class="required min-w-[120px]"
                  >Nombre fiscal</label
                >
                <div class="flex flex-auto flex-col">
                  <InputText
                    id="name"
                    v-model="form.name"
                    class="w-full"
                    autocomplete="off"
                    placeholder="Nombre fiscal"
                  />
                  <small class="p-error mt-1" v-if="errors.name">{{
                    errors.name
                  }}</small>
                </div>
              </div>

              <div class="mb-4 flex gap-4">
                <label for="name" class="required min-w-[120px]">NIF</label>
                <div class="flex flex-auto flex-col">
                  <InputText
                    id="dniNif"
                    v-model="form.dniNif"
                    class="w-full"
                    autocomplete="off"
                    placeholder="NIF"
                  />
                  <small class="p-error" v-if="errors.dniNif">{{
                    errors.dniNif
                  }}</small>
                </div>
              </div>

              <div class="mb-4 flex gap-4">
                <label for="direccion" class="required min-w-[120px]"
                  >Dirección</label
                >
                <div class="flex flex-auto flex-col">
                  <InputText
                    id="direccion"
                    v-model="form.address"
                    class="w-full"
                    autocomplete="off"
                    placeholder="Dirección"
                  />
                  <small class="p-error" v-if="errors.address">{{
                    errors.address
                  }}</small>
                </div>
              </div>
              <div class="mb-4 flex gap-4">
                <label for="codigoPostal" class="required min-w-[120px]"
                  >Código Postal</label
                >
                <div class="flex flex-auto flex-col">
                  <InputText
                    id="codigoPostal"
                    v-model="form.zip_code"
                    class="w-full"
                    autocomplete="off"
                    placeholder="Código Postal"
                  />
                  <small class="p-error" v-if="errors.zip_code">{{
                    errors.zip_code
                  }}</small>
                </div>
              </div>
              <div class="mb-4 flex items-start gap-4">
                <label for="country" class="required min-w-[120px] self-start"
                  >País</label
                >
                <div class="flex flex-auto flex-col">
                  <Select
                    v-model="form.country"
                    @change="changeCountry"
                    :options="countries"
                    filter
                    option-value="cod_country"
                    optionLabel="name_es"
                    placeholder="País"
                    checkmark
                    :highlightOnSelect="false"
                    class="db-field-control w-full"
                  />
                  <small class="p-error mt-1" v-if="errors.country">{{
                    errors.country
                  }}</small>
                </div>
              </div>
              <div class="mb-4 flex items-start gap-4">
                <label for="state" class="required min-w-[120px] self-start"
                  >Provincia</label
                >
                <div class="flex flex-auto flex-col">
                  <Select
                    v-model="form.state"
                    @change="changeState"
                    :options="states"
                    filter
                    option-value="cod_state"
                    optionLabel="name"
                    placeholder="Provincia"
                    checkmark
                    :highlightOnSelect="false"
                    class="db-field-control w-full"
                  />
                  <small class="p-error mt-1" v-if="errors.state">{{
                    errors.state
                  }}</small>
                </div>
              </div>
              <div class="mb-4 flex items-start gap-4">
                <label for="city" class="required min-w-[120px] self-start"
                  >Población</label
                >
                <div class="flex flex-auto flex-col">
                  <Select
                    v-model="form.city"
                    :options="cities"
                    option-value="id"
                    optionLabel="name"
                    filter
                    placeholder="Seleccione una opción"
                    checkmark
                    :highlightOnSelect="false"
                    class="db-field-control w-full"
                  />
                  <small class="p-error mt-1" v-if="errors.city">{{
                    errors.city
                  }}</small>
                </div>
              </div>
            </div>
            <div class="flex justify-between pt-6">
              <Button
                label="Atrás"
                severity="secondary"
                icon="pi pi-arrow-left"
                @click="activateCallback('1')"
              />
              <Button
                size="small"
                variant="text"
                severity="contrast"
                type="button"
                :label="!loadData ? 'Cargar data' : 'Cargando data...'"
                :loading="loadData"
                @click="handleDataTest"
              />
              <Button
                label="Siguiente"
                icon="pi pi-arrow-right"
                iconPos="right"
                @click="validateStep(2)"
              />
            </div>
          </StepPanel>
          <StepPanel v-slot="{ activateCallback }" value="3">
            <div class="flex flex-col">
              <!-- Datos contacto -->
              <div class="mb-4 flex gap-4">
                <label for="contact" class="required w-24">Contacto</label>
                <div class="flex flex-auto flex-col">
                  <InputText
                    id="contact"
                    v-model="form.contact"
                    class="w-full"
                    autocomplete="off"
                    placeholder="Contacto"
                  />
                  <small class="p-error" v-if="errors.contact">{{
                    errors.contact
                  }}</small>
                </div>
              </div>

              <div class="mb-4 flex gap-4">
                <label for="email" class="required w-24">Correo</label>
                <div class="flex flex-auto flex-col">
                  <InputText
                    id="email"
                    v-model="form.email"
                    class="w-full"
                    autocomplete="off"
                    placeholder="Correo electrónico"
                  />
                  <small class="p-error" v-if="errors.email">{{
                    errors.email
                  }}</small>
                </div>
              </div>
              <div class="mb-4 flex gap-4">
                <label for="phone" class="required w-24">Teléfono</label>
                <div class="flex flex-auto flex-col">
                  <InputText
                    id="phone"
                    v-model="form.phone"
                    class="w-full"
                    autocomplete="off"
                    placeholder="Teléfono"
                  />
                  <small class="p-error" v-if="errors.phone">{{
                    errors.phone
                  }}</small>
                </div>
              </div>
            </div>
            <div class="flex justify-between pt-6">
              <Button
                label="Atrás"
                severity="secondary"
                icon="pi pi-arrow-left"
                @click="activateCallback('2')"
              />
              <Button
                size="small"
                variant="text"
                severity="contrast"
                type="button"
                :label="!loadData ? 'Cargar data' : 'Cargando data...'"
                :loading="loadData"
                @click="handleDataTest"
              />
              <Button
                label="Siguiente"
                icon="pi pi-arrow-right"
                iconPos="right"
                @click="validateStep(3)"
              />
            </div>
          </StepPanel>
          <StepPanel v-slot="{ activateCallback }" value="4">
            <div class="flex h-48 flex-col">
              <div class="mb-4 flex items-center gap-4">
                <label for="direccion" class="w-48"
                  >Cargar data de prueba</label
                >
                <ToggleButton
                  v-model="form.dataTest"
                  onLabel="Si"
                  offLabel="No"
                />
              </div>
              <div class="mb-4 flex items-center gap-4">
                <label for="direccion" class="w-48">Versión a crear</label>
                <ToggleButton
                  v-model="form.testingPhase"
                  offIcon="pi pi-lock"
                  onIcon="pi pi-lock-open"
                  class="w-36"
                  onLabel="Prueba"
                  offLabel="Demo"
                />
              </div>

              <div class="mb-4 flex items-start gap-4">
                <label for="direccion" class="required min-w-[120px] self-start"
                  >Tiempo de prueba</label
                >
                <div class="flex flex-auto flex-col">
                  <Select
                    :disabled="!form.testingPhase"
                    v-model="form.testingTime"
                    :options="testingTimes"
                    optionLabel="name"
                    optionValue="value"
                    placeholder="Seleccione una opción"
                    checkmark
                    :highlightOnSelect="false"
                    class="db-field-control w-full"
                  />
                  <small class="p-error mt-1" v-if="errors.testingTime">{{
                    errors.testingTime
                  }}</small>
                </div>
              </div>
            </div>
            <div class="mt-6 flex justify-between pt-6">
              <Button
                label="Atrás"
                severity="secondary"
                icon="pi pi-arrow-left"
                @click="activateCallback('3')"
              />
              <Button
                size="small"
                variant="text"
                severity="contrast"
                type="button"
                :label="!loadData ? 'Cargar data' : 'Cargando data...'"
                :loading="loadData"
                @click="handleDataTest"
              />
              <Button
                :disabled="loadData || sendData"
                type="button"
                label="Crear"
                @click="validateStep(4)"
              />
            </div>
          </StepPanel>
        </StepPanels>
      </Stepper>
    </div>
  </Dialog>
</template>
