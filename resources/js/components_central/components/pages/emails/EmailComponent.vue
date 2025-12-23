<script setup lang="ts">
import { computed, ref, reactive } from "vue";
import Button from "primevue/button";
import DataTable from "primevue/datatable";
import Column from "primevue/column";
import Dialog from "primevue/dialog";
import InputText from "primevue/inputtext";
import { onMounted, onUnmounted } from "vue";
import ErrorAlertComponent from "../../alerts/ErrorAlertComponent.vue";
import { useDashboardStore } from "@/stores/central/dashboard";
import {
  TemplateEmailMicroT,
  useEmailMicroserviceStore,
} from "@/stores/central/email_microservice";
import {
  EventT,
  TemplateEmailT,
  useTemplateEmailStore,
} from "@/stores/central/template_email";
import { useToastService } from "@/components_central/services/useToastService";
import {
  ConfirmPopup,
  InputGroup,
  InputGroupAddon,
  Popover,
  Select,
  useConfirm,
} from "primevue";
import TabView from "primevue/tabview";
import TabPanel from "primevue/tabpanel";
import * as yup from "yup";

const toastService = useToastService();
const dashboardStore = useDashboardStore();
const emailMicroserviceStore = useEmailMicroserviceStore();
const templateEmailStore = useTemplateEmailStore();
const templates = computed(() => templateEmailStore.templates);
const associations = computed(() => templateEmailStore.events);
const templatesMicro = computed(() => emailMicroserviceStore.templates?.result);
const templateAll = ref([] as any);

// Filas por página para cada tabla
const rowsTemplates = ref<number>(10);
const rowsEvents = ref<number>(10);

// Control de visibilidad de columnas
const mostrarColumnasID = ref<boolean>(false);

// Refs para diálogos y datos
const addTemplateDialogVisible = ref(false);
const newTemplate = ref({ name: "", slug: "", category: "" });

const addAssociationDialogVisible = ref(false);
const newAssociation = ref({} as EventT);
const activeTab = ref(0); // Variable reactiva para controlar el tab activo

const addTemplateExistingDialogVisible = ref(false);
const templateExisting = ref({
  template: {} as TemplateEmailMicroT,
  category: "",
});

const opMicroservicio = ref();
const opRegistro = ref();
const confirm = useConfirm();
const selectTemplate = ref({} as TemplateEmailT);
const shareTemplate = ref("");
const editorOpen = ref("");
const updateRef = ref({} as TemplateEmailMicroT);
const selectAssociation = ref({} as EventT);

// Envío de correo
const sendEmailDialogVisible = ref(false);
const currentEnv = ref("");
const emailData = ref({
  subject: "",
  to: "",
  vars: null as null | string,
});
const emailList = ref<string[]>([]);

// Esquema de validación para la asociación
const associationSchema = yup.object().shape({
  template_email_id: yup.number().required("La plantilla es obligatoria"),
  class_type: yup.string().when("$activeTab", {
    is: 0,
    then: (schema) => schema.required("La clase es obligatoria"),
    otherwise: (schema) => schema.nullable(),
  }),
  class_method: yup.string().when("$activeTab", {
    is: 0,
    then: (schema) => schema.required("El método es obligatorio"),
    otherwise: (schema) => schema.nullable(),
  }),
  action_type: yup.string().when("$activeTab", {
    is: 1,
    then: (schema) => schema.required("El tipo de acción es obligatorio"),
    otherwise: (schema) => schema.nullable(),
  }),
});

// Esquema de validación para la plantilla nueva
const templateSchema = yup.object().shape({
  name: yup.string().required("El nombre es obligatorio"),
  slug: yup.string().required("El slug es obligatorio"),
  category: yup.string().notRequired(), // Opcional
});

// Esquema de validación para la plantilla existente
const templateExistingSchema = yup.object().shape({
  template: yup
    .mixed() // Usar mixed para manejar null u objeto
    .nullable()
    .required("Este campo es requerido") // Mensaje principal personalizado
    .test(
      "is-selected",
      "Este campo es requerido", // Mensaje si el test falla (asegura que no sea solo null o {})
      (value) =>
        value !== null &&
        typeof value === "object" &&
        Object.keys(value).length > 0,
    ),
  category: yup.string().notRequired(), // Opcional
});

// Esquema de validación para el formulario de envío de email
const emailFormSchema = yup.object().shape({
  subject: yup.string().required("El asunto es requerido"),
  hasEmails: yup.boolean().oneOf([true], "Agrega al menos un email"),
});

// Estado para errores de validación
const errors = reactive({
  newAssociation: {
    template_email_id: "",
    class_type: "",
    class_method: "",
    action_type: "",
  },
  newTemplate: {
    name: "",
    slug: "",
    category: "",
  },
  templateExisting: {
    template: "", // Error para el objeto template completo
  },
  emailForm: {
    subject: "",
    hasEmails: "",
  },
});

// Resetear errores
const resetErrors = (form: string) => {
  if (form === "association") {
    // Limpiar errores específicos de asociación
    errors.newAssociation = {
      template_email_id: "",
      class_type: "",
      class_method: "",
      action_type: "",
    };
  } else if (form === "template") {
    errors.newTemplate = { name: "", slug: "", category: "" };
  } else if (form === "templateExisting") {
    errors.templateExisting = { template: "" };
  } else if (form === "emailForm") {
    errors.emailForm = { subject: "", hasEmails: "" };
  }
};

// Funciones de CRUD con validaciones (actualizadas para manejar errores de .test)
const saveNewAssociation = async () => {
  resetErrors("association");
  try {
    // Validar los datos según el tab activo
    await associationSchema.validate(newAssociation.value, {
      abortEarly: false,
      context: { activeTab: activeTab.value },
    });

    // Crear objeto de datos base con solo la plantilla
    const eventData: any = {
      template_email_id: newAssociation.value.template_email_id,
    };

    // Añadir campos según el tab activo
    if (activeTab.value === 0) {
      // Tab de Clase y Método
      eventData.class_type = newAssociation.value.class_type;
      eventData.class_method = newAssociation.value.class_method;
      // No incluimos action_type
    } else {
      // Tab de Tipo de Acción
      eventData.action_type = newAssociation.value.action_type;
      // No incluimos class_type ni class_method
    }

    const res = await templateEmailStore.createEvent(eventData);
    console.log(res);
    toastService.success("Asociación creada con éxito", "Éxito");
    await templateEmailStore.fetchEvents();
    addAssociationDialogVisible.value = false;
  } catch (e: any) {
    if (e.inner) {
      // Es un error de validación de Yup
      handleValidationErrors(e, "association");
    } else {
      console.log(e);
      toastService.error("No se pudo crear la asociación", "Error");
    }
  }
};

const updateAssociation = async () => {
  resetErrors("association");
  try {
    // Validar los datos según el tab activo
    await associationSchema.validate(newAssociation.value, {
      abortEarly: false,
      context: { activeTab: activeTab.value },
    });

    // Crear objeto de datos base con ID y plantilla
    const eventData: any = {
      id: newAssociation.value.id,
      template_email_id: newAssociation.value.template_email_id,
    };

    // Añadir campos según el tab activo
    if (activeTab.value === 0) {
      // Tab de Clase y Método
      eventData.class_type = newAssociation.value.class_type;
      eventData.class_method = newAssociation.value.class_method;
      // No incluimos action_type
    } else {
      // Tab de Tipo de Acción
      eventData.action_type = newAssociation.value.action_type;
      // No incluimos class_type ni class_method
    }

    const res = await templateEmailStore.updateEvent(eventData);
    console.log(res);
    toastService.success("Asociación actualizada con éxito", "Éxito");
    await templateEmailStore.fetchEvents();
    addAssociationDialogVisible.value = false;
  } catch (e: any) {
    if (e.inner) {
      // Es un error de validación de Yup
      handleValidationErrors(e, "association");
    } else {
      console.log(e);
      toastService.error("No se pudo actualizar la asociación", "Error");
    }
  }
};

const saveNewTemplate = async () => {
  resetErrors("template");
  try {
    await templateSchema.validate(newTemplate.value, { abortEarly: false });
    await executeSaveNewTemplate();
  } catch (validationError: any) {
    handleValidationErrors(validationError, "template");
  }
};

const updateTemplate = async () => {
  resetErrors("template");
  try {
    await templateSchema.validate(newTemplate.value, { abortEarly: false });
    await executeUpdateTemplate();
  } catch (validationError: any) {
    handleValidationErrors(validationError, "template");
  }
};

const saveTemplateExisting = async () => {
  resetErrors("templateExisting");
  try {
    await templateExistingSchema.validate(templateExisting.value, {
      abortEarly: false,
    });
    await executeSaveTemplateExisting();
  } catch (validationError: any) {
    handleValidationErrors(validationError, "templateExisting");
  }
};

// Funciones auxiliares para ejecutar la lógica de guardado/actualización
const executeSaveNewTemplate = async () => {
  try {
    const template = await emailMicroserviceStore.templateDuplicate(
      1,
      newTemplate.value.name,
      newTemplate.value.slug,
    );
    if (template?.success !== true) {
      toastService.error(
        "No se pudo crear la plantilla en el microservicio",
        "Error",
      );
      return;
    }
    const res = await templateEmailStore.createTemplate({
      template_id: template.data.id,
      name: template.data.name,
      slug: template.data.slug,
      name_unique: template.data.name_unique,
      category: newTemplate.value.category,
    } as TemplateEmailT);
    console.log(res);
    toastService.success("Plantilla creada con éxito", "Éxito");
    addTemplateDialogVisible.value = false;
    await templateEmailStore.fetchTemplates();
  } catch (e) {
    console.log(e);
    toastService.error("No se pudo crear la plantilla", "Error");
  }
};

const executeUpdateTemplate = async () => {
  try {
    if (updateRef.value.name != newTemplate.value.name) {
      const template = await emailMicroserviceStore.templateRename(
        updateRef.value.id,
        newTemplate.value.name,
      );
      if (template?.success !== true) {
        toastService.error(
          "No se pudo renombrar la plantilla en el microservicio",
          "Error",
        );
        return;
      }
    }
    const res = await templateEmailStore.updateTemplate({
      id: selectTemplate.value.id,
      name: newTemplate.value.name,
      slug: newTemplate.value.slug,
      category: newTemplate.value.category,
    } as TemplateEmailT);
    console.log(res);
    toastService.success("Plantilla actualizada con éxito", "Éxito");
    addTemplateDialogVisible.value = false;
    await templateEmailStore.fetchTemplates();
  } catch (e) {
    console.log(e);
    toastService.error("No se pudo actualizar la plantilla", "Error");
  }
};

const executeSaveTemplateExisting = async () => {
  try {
    const template = templateExisting.value.template;
    await templateEmailStore.createTemplate({
      template_id: template?.id,
      name: template?.name,
      slug: template?.slug,
      name_unique: template?.name_unique,
      category: templateExisting.value.category,
    } as TemplateEmailT);
    toastService.success("Plantilla creada con éxito", "Éxito");
    addTemplateExistingDialogVisible.value = false;
    await templateEmailStore.fetchTemplates();
  } catch (e) {
    console.log(e);
    toastService.error("No se pudo crear la plantilla", "Error");
  }
};

// Función centralizada para manejar errores de validación
const handleValidationErrors = (validationError: any, formType: string) => {
  if (validationError.inner) {
    validationError.inner.forEach((error: any) => {
      if (formType === "association") {
        errors.newAssociation[
          error.path as keyof typeof errors.newAssociation
        ] = error.message;
      } else if (formType === "template") {
        errors.newTemplate[error.path as keyof typeof errors.newTemplate] =
          error.message;
      } else if (formType === "templateExisting") {
        // Manejar el error para el campo 'template' que es un objeto
        if (error.path === "template" || error.path === "template.id") {
          errors.templateExisting.template = error.message;
        } else {
          errors.templateExisting[
            error.path as keyof typeof errors.templateExisting
          ] = error.message; // Para otros campos si los hubiera
        }
      } else if (formType === "emailForm") {
        errors.emailForm[error.path as keyof typeof errors.emailForm] =
          error.message;
      }
    });
  } else {
    // Manejar error general del .test() si no hay errores internos específicos
    if (formType === "association" && validationError.path === undefined) {
      // Podríamos mostrar un error general o asignar a un campo específico si tiene sentido
      toastService.error(
        validationError.message || "Error de validación condicional",
        "Error",
      );
    } else if (formType === "emailForm" && validationError.path === undefined) {
      toastService.error(
        validationError.message || "Error en el formulario de email",
        "Error",
      );
    }
    console.error("Validation Error (non-inner):", validationError);
  }
};

// Otras funciones y eventos
const confirm1 = (event: any) => {
  confirm.require({
    target: event.currentTarget,
    message: "¿Estás seguro de eliminar este registro?",
    icon: "pi pi-exclamation-triangle",
    rejectProps: { label: "Cancelar", severity: "secondary", outlined: true },
    acceptProps: { label: "Eliminar" },
    accept: async () => await deleteTemplate(selectTemplate.value.id ?? 0),
    reject: () => toastService.info("Operación cancelada", "Información"),
  });
};

const confirm2 = (event: any) => {
  confirm.require({
    target: event.currentTarget,
    message:
      "¿Estás seguro de eliminar este registro y la plantilla en el microservicio permanentemente?",
    icon: "pi pi-info-circle",
    rejectProps: { label: "Cancelar", severity: "secondary", outlined: true },
    acceptProps: { label: "Eliminar permanentemente", severity: "danger" },
    accept: async () =>
      await deletePermanentlyTemplate(
        selectTemplate.value.id ?? 0,
        selectTemplate.value.template_id ?? 0,
      ),
    reject: () => toastService.info("Operación cancelada", "Información"),
  });
};

const confirm3 = (event: any, id: number) => {
  confirm.require({
    target: event.currentTarget,
    message: "¿Estás seguro de eliminar este evento?",
    icon: "pi pi-info-circle",
    rejectProps: { label: "Cancelar", severity: "secondary", outlined: true },
    acceptProps: { label: "Eliminar", severity: "danger" },
    accept: async () => await deleteAssociation(id),
    reject: () => toastService.info("Operación cancelada", "Información"),
  });
};

const toggleRegistro = (event: any, data: any) => {
  opRegistro.value.toggle(event);
  selectTemplate.value = data;
  shareTemplate.value = emailMicroserviceStore.externalLinkPreview(
    data.template_id,
  );
  editorOpen.value = emailMicroserviceStore.externalLinkEditor(data.slug);
};

const updateClick = async () => {
  resetErrors("template");
  try {
    const ts = await emailMicroserviceStore.templateById(
      selectTemplate.value.template_id ?? 0,
    );
    updateRef.value = ts.data;
    newTemplate.value = {
      name: ts.data.name,
      slug: selectTemplate.value.slug ?? "",
      category: selectTemplate.value.category ?? "",
    };
    addTemplateDialogVisible.value = true;
    opRegistro.value.toggle(false);
  } catch (e) {
    console.log(e);
    toastService.error(
      "No se pudieron obtener los datos de la plantilla",
      "Error",
    );
    addTemplateDialogVisible.value = false;
    opRegistro.value.toggle(false);
  }
};

const updateClickAssociation = async (data: any) => {
  resetErrors("association");
  selectAssociation.value = data;

  // Determinar qué tab debe estar activo según los datos
  if (data.action_type && data.action_type.trim() !== "") {
    // Si tiene action_type, activar el segundo tab
    activeTab.value = 1;
  } else {
    // Si no tiene action_type o está vacío, activar el primer tab
    activeTab.value = 0;
  }

  addAssociationDialogVisible.value = true;
  newAssociation.value = data;
};

const toggleMicroservicio = (event: any, data: any) => {
  opMicroservicio.value.toggle(event);
  selectTemplate.value = data;
  shareTemplate.value = emailMicroserviceStore.externalLinkPreview(
    data.template_id,
  );
  editorOpen.value = emailMicroserviceStore.externalLinkEditor(data.slug);
};

const showAddTemplateDialog = () => {
  resetErrors("template");
  selectTemplate.value = {};
  addTemplateDialogVisible.value = true;
  newTemplate.value = { name: "", slug: "", category: "" };
};

const showAddTemplateExistingDialog = async () => {
  resetErrors("templateExisting");

  // Mostrar toast informando que se están cargando las plantillas
  toastService.info(
    "Cargando plantillas desde el microservicio...",
    "Información",
  );

  try {
    // Cargar las plantillas desde el microservicio
    await emailMicroserviceStore.templateByUser(100000, 0);

    // Filtrar usando los datos cargados
    const ts = templatesMicro.value;
    if (!ts) {
      toastService.error(
        "La lista de plantillas del microservicio no está cargada.",
        "Error",
      );
      return;
    }
    const ts2 = templates.value;
    const ts3 = ts.filter(
      (elem) => !ts2.some((elem2) => elem2.slug === elem.slug),
    );
    templateAll.value = ts3;

    templateExisting.value = {
      template: {} as TemplateEmailMicroT,
      category: "",
    };
    addTemplateExistingDialogVisible.value = true;

    // Notificar que se completó la carga
    toastService.success("Plantillas cargadas correctamente.", "Éxito");
  } catch (e) {
    console.error("Error al preparar modal de plantilla existente:", e);
    toastService.error(
      "Error al cargar las plantillas del microservicio.",
      "Error",
    );
  }
};

const generateSlug = (text: string): string => {
  return text
    .toString()
    .toLowerCase()
    .trim()
    .replace(/\s+/g, "_") // Replace spaces with _
    .replace(/[^\w-]+/g, "") // Remove all non-word chars
    .replace(/__+/g, "_") // Replace multiple _ with single _
    .replace(/^_+/, "") // Trim _ from start of text
    .replace(/_+$/, ""); // Trim _ from end of text
};

const changeSlug = () => {
  newTemplate.value.slug = generateSlug(newTemplate.value.name);
};

const previewTemplate = () => {
  const url = shareTemplate.value;
  if (url) {
    window.open(url, "_blank");
  } else {
    toastService.warning(
      "No se pudo generar la URL de previsualización.",
      "Advertencia",
    );
  }
};

const copyLink = async () => {
  const url = shareTemplate.value;
  if (!url) {
    toastService.error("No se pudo generar la URL para copiar.", "Error");
    return;
  }
  try {
    await navigator.clipboard.writeText(url);
    toastService.success("Enlace copiado al portapapeles.", "Éxito");
  } catch (err) {
    console.error("Error al copiar el enlace: ", err);
    toastService.error("No se pudo copiar el enlace al portapapeles.", "Error");
  }
};

const deleteTemplate = async (id: number) => {
  try {
    await templateEmailStore.deleteTemplate(id);
    toastService.success("Plantilla eliminada con éxito", "Éxito");
  } catch (e) {
    console.log(e);
    toastService.error("No se pudo eliminar la plantilla", "Error");
  }
  await templateEmailStore.fetchTemplates();
};

const deletePermanentlyTemplate = async (id: number, template_id: number) => {
  try {
    await templateEmailStore.deleteTemplate(id);
    try {
      await emailMicroserviceStore.templateDelete(template_id);
      toastService.success("Plantilla eliminada con éxito", "Éxito");
    } catch (e) {
      console.log(e);
      toastService.error(
        "No se pudo eliminar la plantilla pero se eliminó el registro",
        "Error",
      );
    }
  } catch (e) {
    console.log(e);
    toastService.error("No se pudo eliminar el registro", "Error");
  }
  await templateEmailStore.fetchTemplates();
};

const showAddAssociationDialog = () => {
  resetErrors("association");
  addAssociationDialogVisible.value = true;
  newAssociation.value = {} as EventT;
  activeTab.value = 0; // Iniciamos con el primer tab activo por defecto
};

const deleteAssociation = async (id: number) => {
  try {
    const res = await templateEmailStore.deleteEvent(id);
    console.log(res);
    toastService.success("Asociación eliminada con éxito", "Éxito");
  } catch (e) {
    console.log(e);
    toastService.error("No se pudo eliminar la asociación", "Error");
  }
  await templateEmailStore.fetchEvents();
  addAssociationDialogVisible.value = false;
};

const showSendEmailDialog = (env: string) => {
  currentEnv.value = env;
  emailData.value = {
    subject: "",
    to: "",
    vars: null,
  };
  emailList.value = [];
  resetErrors("emailForm");
  sendEmailDialogVisible.value = true;
  opMicroservicio.value.toggle(false); // Cerrar el popover
};

const addEmail = () => {
  const email = emailData.value.to.trim();
  if (email && !emailList.value.includes(email)) {
    emailList.value.push(email);
    emailData.value.to = ""; // Limpiar el campo después de agregar
  }
};

const removeEmail = (index: number) => {
  emailList.value.splice(index, 1);
};

const sendEmail = async () => {
  try {
    resetErrors("emailForm");

    // Si hay texto en el campo de email, añadirlo a la lista
    if (emailData.value.to.trim()) {
      addEmail();
    }

    // Preparar los datos para validación
    const formData = {
      subject: emailData.value.subject.trim(),
      hasEmails: emailList.value.length > 0,
    };

    // Validar los datos
    try {
      await emailFormSchema.validate(formData, { abortEarly: false });
    } catch (validationError: any) {
      // Usar la función existente para manejar errores de validación
      handleValidationErrors(validationError, "emailForm");
      return;
    }

    // Verificar que el template_id existe
    const templateId = selectTemplate.value.template_id;
    if (!templateId) {
      toastService.error("No se ha seleccionado una plantilla válida", "Error");
      return;
    }

    // Verificar si el token está actualizado
    await emailMicroserviceStore.init();

    console.log("Enviando correo para plantilla ID:", templateId);
    console.log("Destinatarios:", emailList.value);
    console.log("Entorno:", currentEnv.value);

    const response = await emailMicroserviceStore.templateSendEmail(
      templateId,
      emailList.value,
      emailData.value.subject,
      currentEnv.value,
      emailData.value.vars,
    );

    console.log("Respuesta completa de envío de correo:", response);

    if (response && response.success) {
      toastService.success(
        `Correo enviado correctamente en entorno ${currentEnv.value}`,
        "Éxito",
      );
      sendEmailDialogVisible.value = false;
    } else {
      // Extraer mensaje de error detallado si está disponible
      let errorMsg = "Error al enviar el correo";

      if (response && response.message) {
        errorMsg = response.message;
      } else if (response && response.error && response.error.message) {
        errorMsg = response.error.message;
      }

      console.error("Error detallado:", errorMsg);
      toastService.error(`${errorMsg} (${currentEnv.value})`, "Error");
    }
  } catch (error) {
    console.error("Error no controlado al enviar el correo:", error);
    toastService.error(
      `Error de conexión al enviar el correo (${currentEnv.value})`,
      "Error",
    );
  }
};

// Lifecycle hooks
onMounted(async () => {
  dashboardStore.isLoaded = false;

  await emailMicroserviceStore.init();
  await templateEmailStore.init();

  dashboardStore.isLoaded = true;

  // try {
  //     // Inicializar stores y luego pre-cargar plantillas del microservicio
  //     // await emailMicroserviceStore.init();
  //     await templateEmailStore.init();
  //     await emailMicroserviceStore.templateByUser(100000, 0); // Pre-cargar aquí
  //     toastService.info('Datos de plantillas pre-cargados.', 'Información');
  // } catch (error) {
  //     console.error("Error al montar EmailComponent y pre-cargar datos:", error);
  //     toastService.error('No se pudieron cargar los datos iniciales.', 'Error');
  // }
});

onUnmounted(() => {
  dashboardStore.isLoaded = false;
});
</script>

<template>
  <div class="rounded-lg bg-white p-6 pb-10 shadow">
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h5 class="mb-2 text-xl font-semibold text-gray-800">
          Gestión de plantillas de correos electrónicos
        </h5>
        <p class="text-sm text-gray-600">
          Microservicio: <b>Autogest e-mail</b>
        </p>
      </div>
      <div class="flex gap-2">
        <Button
          :label="mostrarColumnasID ? 'Ocultar IDs' : 'Mostrar IDs'"
          :icon="mostrarColumnasID ? 'pi pi-eye-slash' : 'pi pi-eye'"
          class="p-button-help"
          @click="mostrarColumnasID = !mostrarColumnasID"
        />
        <Button
          label="Plantilla existente"
          icon="pi pi-file-plus"
          class="p-button-info"
          @click="showAddTemplateExistingDialog"
        />
        <Button
          label="Nueva Plantilla"
          icon="pi pi-plus"
          class="p-button-success"
          @click="showAddTemplateDialog"
        />
      </div>
    </div>

    <div class="mb-4">
      <template v-if="templates.length === 0">
        <div class="py-6">
          <ErrorAlertComponent
            title="Sin Registros"
            description="No hay plantillas de correo electrónico existentes."
          />
        </div>
      </template>
      <DataTable
        v-else
        :value="templates"
        paginator
        :rows="rowsTemplates"
        :rowsPerPageOptions="[10, 20, 50]"
        class="p-datatable-sm"
        currentPageReportTemplate="Mostrando {first} a {last} de {totalRecords} plantillas"
        paginatorTemplate="RowsPerPageDropdown FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport"
        responsiveLayout="scroll"
      >
        <Column v-if="mostrarColumnasID" field="id" header="ID"></Column>
        <Column field="template_id" header="Template ID"></Column>
        <Column field="name_unique" header="Nombre Único"></Column>
        <Column field="slug" header="Slug"></Column>
        <Column header="Acciones">
          <template #body="slotProps">
            <Button
              v-tooltip.top="{
                value: 'Registro',
                showDelay: 1000,
                hideDelay: 300,
              }"
              icon="pi pi-pen-to-square"
              @click="toggleRegistro($event, slotProps.data)"
              class="mr-2"
            />
            <Button
              v-tooltip.top="{
                value: 'Gestionar plantilla (Microservicio)',
                showDelay: 1000,
                hideDelay: 300,
              }"
              icon="pi pi-link"
              @click="toggleMicroservicio($event, slotProps.data)"
            />

            <Popover ref="opRegistro">
              <div class="flex w-[15rem] flex-col gap-4">
                <ConfirmPopup></ConfirmPopup>
                <ul class="m-0 flex list-none flex-col p-0">
                  <li
                    v-tooltip.top="
                      'Actualiza el registro y la plantilla en el microservicio'
                    "
                    class="hover:bg-emphasis rounded-border flex cursor-pointer items-center gap-2 px-2 py-3"
                    @click="updateClick"
                  >
                    <span class="pi pi-pencil mr-1"></span>
                    Actualiza registro
                  </li>
                  <li
                    @click="confirm1($event)"
                    v-tooltip.top="
                      'Elimina el registro pero conserva la plantilla en el microservicio'
                    "
                    class="hover:bg-emphasis rounded-border flex cursor-pointer items-center gap-2 px-2 py-3"
                  >
                    <span class="pi pi-trash mr-1"></span>
                    Eliminar registro
                  </li>
                  <li
                    @click="confirm2($event)"
                    v-tooltip.top="
                      'Elimina el registro y la plantilla en el microservicio'
                    "
                    class="hover:bg-emphasis rounded-border flex cursor-pointer items-center gap-2 px-2 py-3"
                  >
                    <span class="pi pi-trash mr-1"></span>
                    Eliminar permanentemente
                  </li>
                </ul>
              </div>
            </Popover>
            <Popover ref="opMicroservicio">
              <div class="flex w-[25rem] flex-col gap-4">
                <div>
                  <span class="mb-2 block font-medium"
                    >Compartir plantilla</span
                  >
                  <InputGroup>
                    <InputText
                      :value="shareTemplate"
                      readonly
                      class="w-[25rem]"
                    ></InputText>
                    <InputGroupAddon
                      v-tooltip.bottom="'Previsualizar'"
                      @click="previewTemplate()"
                    >
                      <i class="pi pi-external-link"></i>
                    </InputGroupAddon>
                    <InputGroupAddon
                      v-tooltip.bottom="'Copiar enlace'"
                      @click="copyLink()"
                    >
                      <i class="pi pi-copy"></i>
                    </InputGroupAddon>
                  </InputGroup>
                </div>
                <ul class="m-0 flex list-none flex-col p-0">
                  <li
                    @click="showSendEmailDialog('production')"
                    class="hover:bg-emphasis rounded-border flex cursor-pointer items-center gap-2 px-2 py-3"
                  >
                    <span class="pi pi-envelope mr-1"></span>
                    Enviar por correo electrónico (prod)
                  </li>
                  <li
                    @click="showSendEmailDialog('development')"
                    class="hover:bg-emphasis rounded-border flex cursor-pointer items-center gap-2 px-2 py-3"
                  >
                    <span class="pi pi-envelope mr-1"></span>
                    Enviar por correo electrónico (dev)
                  </li>

                  <li
                    class="hover:bg-emphasis rounded-border flex cursor-pointer items-center gap-2 px-2 py-3"
                  >
                    <a :href="editorOpen" target="_blank">
                      <span class="pi pi-external-link mr-1"></span>
                      Abrir en el editor
                    </a>
                  </li>
                </ul>
              </div>
            </Popover>
          </template>
        </Column>
      </DataTable>
    </div>

    <div>
      <div class="mb-6 flex items-center justify-between pt-10">
        <h5 class="mb-2 text-xl font-semibold text-gray-800">Eventos</h5>
        <div>
          <Button
            label="Asociar Evento"
            icon="pi pi-link"
            class="p-button-warning"
            @click="showAddAssociationDialog"
          />
          <!-- <Button label="Test evento" icon="pi pi-link" class="p-button-warning ml-2" @click="testEmail()" /> -->
        </div>
      </div>
      <template v-if="associations.length === 0">
        <div class="py-6">
          <ErrorAlertComponent
            title="Sin Asociaciones"
            description="No hay plantillas asociadas a eventos."
          />
        </div>
      </template>
      <DataTable
        v-else
        :value="associations"
        paginator
        :rows="rowsEvents"
        :rowsPerPageOptions="[10, 20, 50]"
        class="p-datatable-sm"
        currentPageReportTemplate="Mostrando {first} a {last} de {totalRecords} eventos"
        paginatorTemplate="RowsPerPageDropdown FirstPageLink PrevPageLink PageLinks NextPageLink LastPageLink CurrentPageReport"
        responsiveLayout="scroll"
      >
        <Column field="template_email_id" header="Template ID"></Column>
        <Column field="class_type" header="Clase"></Column>
        <Column field="class_method" header="Método"></Column>
        <Column field="action_type" header="Tipo de Acción"></Column>
        <Column header="Acciones">
          <template #body="slotProps">
            <ConfirmPopup></ConfirmPopup>
            <Button
              icon="pi pi-pencil"
              class="p-button-rounded p-button-success mr-2"
              @click="updateClickAssociation(slotProps.data)"
            />
            <Button
              icon="pi pi-trash"
              class="p-button-rounded p-button-danger"
              @click="confirm3($event, slotProps.data.id)"
            />
          </template>
        </Column>
      </DataTable>
    </div>

    <Dialog
      v-model:visible="addTemplateExistingDialogVisible"
      header="Agregar Plantilla existente"
      modal
      class="w-full md:w-1/2"
    >
      <div class="mb-4">
        <label
          for="template-name"
          class="mb-2 block text-sm font-bold text-gray-700"
          >Seleccione la plantilla <span class="text-red-500">*</span></label
        >
        <Select
          v-model="templateExisting.template"
          :options="templateAll"
          optionLabel="name"
          placeholder="Seleccione la plantilla"
          class="db-field-control w-full"
          :class="{ 'p-invalid': errors.templateExisting.template }"
        />
        <small v-if="errors.templateExisting.template" class="p-error">{{
          errors.templateExisting.template
        }}</small>
      </div>
      <div class="mb-4">
        <label
          for="template-category"
          class="mb-2 block text-sm font-bold text-gray-700"
          >Categoría</label
        >
        <InputText
          id="template-category"
          v-model="templateExisting.category"
          class="focus:shadow-outline w-full appearance-none rounded border px-3 py-2 leading-tight text-gray-700 shadow focus:outline-none"
        />
      </div>
      <template #footer>
        <Button
          label="Cancelar"
          icon="pi pi-times"
          class="p-button-secondary"
          @click="
            addTemplateExistingDialogVisible = false;
            resetErrors('templateExisting');
          "
        />
        <Button
          label="Guardar"
          icon="pi pi-check"
          class="p-button-primary"
          @click="saveTemplateExisting"
        />
      </template>
    </Dialog>

    <Dialog
      v-model:visible="addTemplateDialogVisible"
      :header="
        selectTemplate.id != null
          ? 'Actualizar Plantilla'
          : 'Agregar Nueva Plantilla'
      "
      modal
      class="w-full md:w-1/2"
    >
      <div class="mb-4">
        <label
          for="template-name"
          class="mb-2 block text-sm font-bold text-gray-700"
          >Nombre <span class="text-red-500">*</span></label
        >
        <InputText
          id="template-name"
          @value-change="changeSlug"
          v-model="newTemplate.name"
          class="focus:shadow-outline w-full appearance-none rounded border px-3 py-2 leading-tight text-gray-700 shadow focus:outline-none"
          :class="{ 'p-invalid': errors.newTemplate.name }"
        />
        <small v-if="errors.newTemplate.name" class="p-error">{{
          errors.newTemplate.name
        }}</small>
      </div>
      <div class="mb-4">
        <label
          for="template-slug"
          class="mb-2 block text-sm font-bold text-gray-700"
          >Slug <span class="text-red-500">*</span></label
        >
        <InputText
          id="template-slug"
          v-model="newTemplate.slug"
          class="focus:shadow-outline w-full appearance-none rounded border px-3 py-2 leading-tight text-gray-700 shadow focus:outline-none"
          :class="{ 'p-invalid': errors.newTemplate.slug }"
        />
        <small v-if="errors.newTemplate.slug" class="p-error">{{
          errors.newTemplate.slug
        }}</small>
      </div>
      <div class="mb-4">
        <label
          for="template-category"
          class="mb-2 block text-sm font-bold text-gray-700"
          >Categoría</label
        >
        <InputText
          id="template-category"
          v-model="newTemplate.category"
          class="focus:shadow-outline w-full appearance-none rounded border px-3 py-2 leading-tight text-gray-700 shadow focus:outline-none"
        />
      </div>

      <template #footer>
        <Button
          label="Cancelar"
          icon="pi pi-times"
          class="p-button-secondary"
          @click="
            addTemplateDialogVisible = false;
            resetErrors('template');
          "
        />
        <Button
          label="Guardar"
          icon="pi pi-check"
          class="p-button-primary"
          @click="
            selectTemplate.id != null ? updateTemplate() : saveNewTemplate()
          "
        />
      </template>
    </Dialog>

    <Dialog
      v-model:visible="addAssociationDialogVisible"
      :header="
        selectAssociation.id != null
          ? 'Actualizar Asociación de Plantilla'
          : 'Asociar Plantilla a Evento'
      "
      modal
      class="w-full md:w-1/2"
    >
      <div class="mb-4">
        <label
          for="association-template-id"
          class="mb-2 block text-sm font-bold text-gray-700"
          >Seleccione la plantilla <span class="text-red-500">*</span></label
        >
        <Select
          v-model="newAssociation.template_email_id"
          :options="templates"
          option-value="id"
          optionLabel="slug"
          placeholder="Seleccione la plantilla"
          class="db-field-control w-full"
          :class="{ 'p-invalid': errors.newAssociation.template_email_id }"
        />
        <small v-if="errors.newAssociation.template_email_id" class="p-error">{{
          errors.newAssociation.template_email_id
        }}</small>
      </div>

      <TabView v-model:activeIndex="activeTab">
        <TabPanel header="Por Clase y Método" :value="0">
          <div class="mb-4">
            <label
              for="association-class-type"
              class="mb-2 block text-sm font-bold text-gray-700"
              >Clase (Modelo)
              <span class="text-red-500" v-if="activeTab === 0">*</span></label
            >
            <InputText
              id="association-class-type"
              v-model="newAssociation.class_type"
              class="focus:shadow-outline w-full appearance-none rounded border px-3 py-2 leading-tight text-gray-700 shadow focus:outline-none"
              :class="{ 'p-invalid': errors.newAssociation.class_type }"
            />
            <small v-if="errors.newAssociation.class_type" class="p-error">{{
              errors.newAssociation.class_type
            }}</small>
          </div>
          <div class="mb-4">
            <label
              for="association-class-method"
              class="mb-2 block text-sm font-bold text-gray-700"
              >Método (Acción)
              <span class="text-red-500" v-if="activeTab === 0">*</span></label
            >
            <InputText
              id="association-class-method"
              v-model="newAssociation.class_method"
              class="focus:shadow-outline w-full appearance-none rounded border px-3 py-2 leading-tight text-gray-700 shadow focus:outline-none"
              :class="{ 'p-invalid': errors.newAssociation.class_method }"
            />
            <small v-if="errors.newAssociation.class_method" class="p-error">{{
              errors.newAssociation.class_method
            }}</small>
          </div>
        </TabPanel>
        <TabPanel header="Por Tipo de Acción" :value="1">
          <div class="mb-4">
            <label
              for="association-action-type"
              class="mb-2 block text-sm font-bold text-gray-700"
              >Tipo de Acción (Ej: send_invoice)
              <span class="text-red-500" v-if="activeTab === 1">*</span></label
            >
            <InputText
              id="association-action-type"
              v-model="newAssociation.action_type"
              class="focus:shadow-outline w-full appearance-none rounded border px-3 py-2 leading-tight text-gray-700 shadow focus:outline-none"
              :class="{ 'p-invalid': errors.newAssociation.action_type }"
            />
            <small v-if="errors.newAssociation.action_type" class="p-error">{{
              errors.newAssociation.action_type
            }}</small>
          </div>
        </TabPanel>
      </TabView>

      <template #footer>
        <Button
          label="Cancelar"
          icon="pi pi-times"
          class="p-button-secondary"
          @click="
            addAssociationDialogVisible = false;
            resetErrors('association');
          "
        />
        <Button
          label="Guardar"
          icon="pi pi-check"
          class="p-button-primary"
          @click="
            selectAssociation.id != null
              ? updateAssociation()
              : saveNewAssociation()
          "
        />
      </template>
    </Dialog>

    <!-- Diálogo para enviar correo -->
    <Dialog
      v-model:visible="sendEmailDialogVisible"
      :header="'Enviar plantilla por correo (' + currentEnv.toUpperCase() + ')'"
      modal
      class="w-full md:w-1/3"
    >
      <div class="mb-4">
        <label
          for="email-subject"
          class="mb-2 block text-sm font-bold text-gray-700"
          >Asunto</label
        >
        <InputText
          id="email-subject"
          v-model="emailData.subject"
          class="focus:shadow-outline w-full appearance-none rounded border px-3 py-2 leading-tight text-gray-700 shadow focus:outline-none"
          :class="{ 'p-invalid': errors.emailForm.subject }"
        />
        <small v-if="errors.emailForm.subject" class="p-error">{{
          errors.emailForm.subject
        }}</small>
      </div>
      <div class="mb-4">
        <label for="email-to" class="mb-2 block text-sm font-bold text-gray-700"
          >Email</label
        >
        <InputText
          id="email-to"
          v-model="emailData.to"
          @keydown.enter.prevent="addEmail"
          class="focus:shadow-outline w-full appearance-none rounded border px-3 py-2 leading-tight text-gray-700 shadow focus:outline-none"
          :class="{ 'p-invalid': errors.emailForm.hasEmails }"
        />
        <small class="text-gray-500"
          >Presiona Enter para agregar múltiples emails</small
        >
        <small v-if="errors.emailForm.hasEmails" class="p-error mt-1 block">{{
          errors.emailForm.hasEmails
        }}</small>
        <div v-if="emailList.length > 0" class="mt-2 flex flex-wrap gap-1">
          <div
            v-for="(email, index) in emailList"
            :key="index"
            class="flex items-center rounded-full bg-blue-100 px-2 py-1 text-sm text-blue-800"
          >
            {{ email }}
            <span
              @click="removeEmail(index)"
              class="ml-1 cursor-pointer text-blue-500 hover:text-blue-700"
              >&times;</span
            >
          </div>
        </div>
      </div>
      <template #footer>
        <Button
          label="Cancelar"
          icon="pi pi-times"
          class="p-button-secondary"
          @click="sendEmailDialogVisible = false"
        />
        <Button
          label="Enviar"
          icon="pi pi-check"
          class="p-button-primary"
          @click="sendEmail"
        />
      </template>
    </Dialog>
  </div>
</template>
