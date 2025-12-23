<script setup lang="ts">
import { ref, onMounted, onUnmounted } from "vue";
import Button from "primevue/button";
import DataTable from "primevue/datatable";
import Column from "primevue/column";
import Dialog from "primevue/dialog";
import InputText from "primevue/inputtext";
import ConfirmDialog from "primevue/confirmdialog";
import { useConfirm } from "primevue/useconfirm";
import axios from "axios";
import { useToastService } from "@/components_central/services/useToastService";
import * as Yup from "yup";
import { useDashboardStore } from "@/stores/central/dashboard";
import WarningAlertComponent from "../../alerts/WarningAlertComponent.vue";

// Definir la interfaz para un usuario
interface User {
  id?: string;
  name: string;
  username: string;
  email: string;
  country_code: string;
  phone: string;
  dni: string;
  password?: string;
  code?: string;
  email_verified?: boolean;
  created_at?: string; // Añadimos created_at como opcional
}

// Store
const dashboardStore = useDashboardStore();
const toastService = useToastService();
const confirmService = useConfirm();

// Estado
const isLoaded = ref(false);
const selectedUsers = ref<User[]>([]);
const users = ref<User[]>([]);
const showModal = ref(false);
const isEditing = ref(false);
const modalTitle = ref("Registrar usuario");
const errors = ref<Record<string, string>>({});
const showPassword = ref(false);
const formBeingSent = ref(false);
const showConfigState = ref(true);

// Nuevo usuario
const newUser = ref<User>({
  name: "",
  username: "",
  email: "",
  country_code: "",
  phone: "",
  dni: "",
  password: "",
  code: "",
});

// Schema de validación con Yup
const validationSchema = Yup.object().shape({
  name: Yup.string().required("El nombre completo es requerido"),
  username: Yup.string().required("El nombre de usuario es requerido"),
  email: Yup.string()
    .email("Debe ser un correo electrónico válido")
    .required("El email es requerido"),
  phone: Yup.string().nullable(),
  dni: Yup.string().nullable(),
  password: Yup.string().when("$isEditing", {
    is: false,
    then: () =>
      Yup.string()
        .required("La contraseña es requerida")
        .min(6, "La contraseña debe tener al menos 6 caracteres"),
    otherwise: () => Yup.string().nullable(),
  }),
});

// Cargar los usuarios reales desde la API
const fetchUsers = async () => {
  isLoaded.value = false;
  try {
    // Asumimos que hay un endpoint similar para obtener todos los usuarios
    const response = await axios.get("/dashboard/central-users/");

    // Ordenar usuarios por fecha de creación en orden descendente (más recientes primero)
    users.value = [...response.data.data].sort((a, b) => {
      // Verificar si ambos objetos tienen created_at
      const dateA = a.created_at ? new Date(a.created_at).getTime() : 0;
      const dateB = b.created_at ? new Date(b.created_at).getTime() : 0;
      return dateB - dateA; // Orden descendente (más recientes primero)
    });
  } catch (error) {
    console.error("Error al cargar usuarios:", error);
    toastService.error("No se pudieron cargar los usuarios", "Error");

    // Si hay error, cargamos al menos el usuario actual como respaldo
    try {
      const userResponse = await axios.get("/dashboard/central-profile/get");
      if (userResponse.status === 200) {
        const userData = userResponse.data.user;
        users.value = [
          {
            id: userData.id, // UUID no debe tener fallback
            name: userData.name || "",
            username: userData.username || "",
            email: userData.email || "Sin email",
            country_code: userData.country_code || "Sin código",
            phone: userData.phone || "Sin teléfono",
            dni: userData.dni || "Sin DNI",
            email_verified: userData.email_verified || false,
          },
        ];
      }
    } catch (err) {
      console.error("Error al cargar el usuario actual:", err);
      users.value = [];
    }
  } finally {
    isLoaded.value = true;
  }
};

// Abre el modal para añadir usuario
const openModal = () => {
  // Resetear errores al abrir el modal
  errors.value = {};
  // Resetear datos del formulario
  newUser.value = {
    name: "",
    username: "",
    email: "",
    country_code: "",
    phone: "",
    dni: "",
    password: "",
  };
  isEditing.value = false;
  modalTitle.value = "Registrar usuario";
  showModal.value = true;
  formBeingSent.value = false;
};

// Editar usuario
const editUser = (user: User) => {
  // Resetear errores
  errors.value = {};
  formBeingSent.value = false;

  // Cargar datos del usuario seleccionado (sin incluir la contraseña)
  newUser.value = {
    id: user.id,
    name: user.name,
    username: user.username,
    email: user.email,
    country_code: user.country_code || "",
    phone: user.phone || "",
    dni: user.dni || "",
    code: "",
  };

  // Indicar que estamos en modo edición
  isEditing.value = true;
  modalTitle.value = "Editar usuario";

  // Mostrar el modal
  showModal.value = true;
};

const showConfig = async () => {
  try {
    await validationSchema.validate(newUser.value, {
      abortEarly: false,
      context: { isEditing: isEditing.value },
    });
  } catch (err: any) {
    // Capturar y formatear errores de validación
    const validationErrors: Record<string, string> = {};
    err.inner.forEach(
      (error: { path: string | number; message: string; type: string }) => {
        // Si ya hay un error de required, no sobrescribir
        if (!validationErrors[error.path] || error.type === "required") {
          validationErrors[error.path] = error.message;
        }
      },
    );
    errors.value = validationErrors;
    return;
  }

  showModal.value = false;
  showSecurityDialog.value = true;
  showConfigState.value = false;
  securityForm.value.code = "";
};

const hideConfig = () => {
  showSecurityDialog.value = false;
  showConfigState.value = true;
  securityForm.value.code = "";
};

// Guardar usuario (añadir o actualizar)
const saveUser = async () => {
  formBeingSent.value = true;
  newUser.value.code = securityForm.value.code;

  if (isEditing.value) {
    // Actualizar usuario existente

    try {
      await axios.put(
        `/dashboard/central-users/update/${newUser.value.id}`,
        newUser.value,
      );
      // Actualizar el usuario en la lista local
      const index = users.value.findIndex((u) => u.id === newUser.value.id);
      if (index !== -1) {
        users.value[index] = { ...newUser.value };

        // Reordenar la lista después de actualizar
        users.value = [...users.value].sort((a, b) => {
          // Verificar si ambos objetos tienen created_at
          const dateA = a.created_at ? new Date(a.created_at).getTime() : 0;
          const dateB = b.created_at ? new Date(b.created_at).getTime() : 0;
          return dateB - dateA; // Orden descendente (más recientes primero)
        });
      }

      toastService.success("Usuario actualizado correctamente");
      showModal.value = false;
    } catch (error: any) {
      if (error?.response?.data?.message) {
        toastService.error(
          error.response?.data?.message,
          "Error en la operación",
        );
      } else {
        toastService.error(
          "No se pudo actualizar el usuario",
          "Error desconocido",
        );
      }
      return;
    }
  } else {
    // Crear nuevo usuario
    try {
      const response = await axios.post(
        "/dashboard/central-users",
        newUser.value,
      );

      // Añadir el nuevo usuario al principio de la lista (más reciente)
      users.value.unshift(response.data.data);

      toastService.success("Usuario creado correctamente");
      showModal.value = false;
    } catch (error: any) {
      if (error?.response?.data?.message) {
        toastService.error(
          error.response?.data?.message,
          "Error en la operación",
        );
      } else {
        toastService.error("No se pudo crear el usuario", "Error desconocido");
      }
      return;
    }
  }
  formBeingSent.value = false;
  hideConfig();
};

// Eliminar usuario con confirmación
const confirmDeleteUser = (user: User) => {
  confirmService.require({
    message: `¿Está seguro que desea eliminar el usuario "${user.name}"?`,
    header: "Confirmación de eliminación",
    icon: "pi pi-exclamation-triangle",
    acceptClass: "p-button-danger",
    acceptLabel: "Sí, eliminar",
    rejectLabel: "No",
    accept: () => showDeleteSecurityDialog(user),
    reject: () => {
      // No hacer nada si rechaza
    },
  });
};

const sendEmailCheckAccount = async (user: User) => {
  try {
    const res = await axios.post(
      "/dashboard/central-users/send-email-check-account",
      {
        email: user.email,
        username: user.username,
      },
    );
    if (res.status === 200) {
      toastService.success("Código enviado al correo", "Éxito");
    }
  } catch (error: any) {
    if (error?.response?.data?.message) {
      toastService.error(
        error.response?.data?.message,
        "Error en la operación",
      );
    } else {
      toastService.error("No se pudo enviar el correo", "Error desconocido");
    }
  }
};

// Variables para el control del diálogo de seguridad
const showSecurityDialog = ref(false);
const userToDelete = ref<User | null>(null);
const securityForm = ref({
  code: "",
  otp: "",
});
const securityErrors = ref<Record<string, string>>({});
const securityFormBeingSent = ref(false);

// Mostrar diálogo de seguridad para eliminar usuario
const showDeleteSecurityDialog = (user: User) => {
  userToDelete.value = user;
  securityForm.value = {
    code: "",
    otp: "",
  };
  securityErrors.value = {};
  showSecurityDialog.value = true;
};

// Simulación del envío de código al correo
const sendDeleteEmailCode = async () => {
  securityFormBeingSent.value = true;

  try {
    formBeingSent.value = true;
    // Aquí deberías ajustar la URL según tu backend
    const res = await axios.post("/dashboard/send/email/otp-email", {
      email: userToDelete.value?.email,
    });
    if (res.status == 200) {
      toastService.success("Código de verificación enviado al correo", "Éxito");
    } else {
      toastService.error("No se pudo enviar la clave", "Error");
    }
  } catch (e) {
    toastService.error("No se pudo enviar la clave", "Error");
    console.log(e);
  }
  securityFormBeingSent.value = false;
};

// Simulación de validación y eliminación
const validateSecurityAndDelete = async () => {
  try {
    securityFormBeingSent.value = true;
    securityErrors.value = {};

    // Esquema de validación para los códigos de seguridad
    const securitySchema = Yup.object().shape({
      code: Yup.string().required("El código de doble factor es obligatorio"),
      otp: Yup.string().required("El código enviado al correo es obligatorio"),
    });

    // Validar formulario
    await securitySchema.validate(securityForm.value, { abortEarly: false });

    try {
      if (userToDelete.value) {
        try {
          await axios.post(
            "dashboard/central-users/delete/" + userToDelete.value.id,
            {
              code: securityForm.value.code,
              otp: securityForm.value.otp,
              email: userToDelete.value.email,
            },
          );
          // Encontrar el índice de la moneda a eliminar por ID para mayor precisión
          // Simular eliminación local
          users.value = users.value.filter(
            (u) => u.id !== userToDelete.value?.id,
          );
          toastService.success(
            `Usuario "${userToDelete.value.name}" eliminado correctamente`,
          );
          showSecurityDialog.value = false;
          securityFormBeingSent.value = false;
        } catch (error: any) {
          if (error?.response?.data?.message) {
            toastService.error(error?.response?.data?.message, "Error");
          } else {
            toastService.error(
              "No se pudo borrar el usuario",
              "Error desconocido",
            );
          }
        }
      } else {
        toastService.error("No se pudo borrar el usuario");
      }
    } catch (error) {
      if (axios.isAxiosError(error)) {
        // Aquí error es de tipo AxiosError
        toastService.error(error.response?.data?.message);
        console.log(error.response?.data?.message);
      } else {
        // Otro tipo de error
        console.log(error);
      }
    }

    securityFormBeingSent.value = false;
  } catch (err: any) {
    if (err.inner) {
      // Capturar errores de validación de Yup
      const validationErrors: Record<string, string> = {};
      err.inner.forEach((error: { path: string | number; message: string }) => {
        validationErrors[error.path] = error.message;
      });
      securityErrors.value = validationErrors;
    } else {
      toastService.error("No se pudo eliminar el usuario", "Error");
    }
    securityFormBeingSent.value = false;
  }
};

onMounted(async () => {
  dashboardStore.isLoaded = false;
  await fetchUsers();
  dashboardStore.isLoaded = true;
});

onUnmounted(() => {
  dashboardStore.isLoaded = false;
});
</script>

<template>
  <div class="px-4 pb-10 pt-4">
    <!-- Componente de confirmación -->
    <ConfirmDialog />

    <div class="mb-4 flex items-center justify-between">
      <div class="flex items-center gap-5">
        <h2 class="text-xl font-bold">Gestión de Usuarios</h2>

        <!-- Botón para acciones masivas (desactivado por ahora) -->
        <div
          class="inline-block transition-all duration-300 ease-in-out"
          :class="
            selectedUsers.length > 0
              ? 'pointer-events-auto opacity-100'
              : 'pointer-events-none opacity-0'
          "
        >
          <Button label="Acción masiva" icon="pi pi-cog" severity="warn" />
        </div>
      </div>

      <Button
        label="Registrar usuario"
        icon="pi pi-plus"
        class="p-button-success"
        @click="openModal"
      />
    </div>

    <WarningAlertComponent
      v-if="users.length === 0"
      description="No hay usuarios registrados."
      title="Aviso:"
    />

    <DataTable
      v-else
      :value="users"
      v-model:selection="selectedUsers"
      dataKey="id"
      class="p-datatable-sm"
    >
      <Column selectionMode="multiple" headerStyle="width: 3rem"></Column>
      <Column field="name" header="Nombre">
        <template #body="slotProps">
          <div class="flex items-center">
            <div>
              <div class="font-medium">{{ slotProps.data.name }}</div>
              <div class="text-sm text-gray-500">
                {{ slotProps.data.username }}
              </div>
            </div>
          </div>
        </template>
      </Column>
      <Column field="email" header="Email" />
      <Column field="phone" header="Teléfono" />
      <Column field="dni" header="DNI/NIF" />
      <Column field="actions" header="Acciones">
        <template #body="slotProps">
          <div class="flex gap-2">
            <Button
              v-if="!slotProps.data.email_verified"
              icon="pi pi-envelope"
              severity="info"
              class="p-button-rounded p-button-sm"
              @click="sendEmailCheckAccount(slotProps.data)"
            />
            <Button
              icon="pi pi-pencil"
              severity="info"
              class="p-button-rounded p-button-sm"
              @click="editUser(slotProps.data)"
            />
            <Button
              icon="pi pi-trash"
              severity="danger"
              class="p-button-rounded p-button-sm"
              @click="confirmDeleteUser(slotProps.data)"
            />
          </div>
        </template>
      </Column>
    </DataTable>

    <!-- Modal para añadir/editar usuario -->
    <Dialog
      v-model:visible="showModal"
      :modal="true"
      :closable="true"
      :style="{ width: '500px' }"
    >
      <template #header>
        <h3 class="text-lg font-medium">{{ modalTitle }}</h3>
      </template>
      <form @submit.prevent="showConfig">
        <div class="flex flex-col gap-4">
          <div>
            <label
              for="name"
              class="required block text-sm font-medium text-gray-700"
              >Nombre completo</label
            >
            <InputText
              id="name"
              v-model="newUser.name"
              :class="{ 'p-invalid': errors.name }"
              class="mt-1 w-full"
              :disabled="formBeingSent"
            />
            <small class="p-error block" v-if="errors.name">{{
              errors.name
            }}</small>
          </div>
          <div>
            <label
              for="username"
              class="required block text-sm font-medium text-gray-700"
              >Nombre de usuario</label
            >
            <InputText
              id="username"
              v-model="newUser.username"
              :class="{ 'p-invalid': errors.username }"
              class="mt-1 w-full"
              :disabled="formBeingSent"
            />
            <small class="p-error block" v-if="errors.username">{{
              errors.username
            }}</small>
          </div>
          <div>
            <label
              for="email"
              class="required block text-sm font-medium text-gray-700"
              >Email</label
            >
            <InputText
              id="email"
              v-model="newUser.email"
              :class="{ 'p-invalid': errors.email }"
              class="mt-1 w-full"
              :disabled="formBeingSent"
            />
            <small class="p-error block" v-if="errors.email">{{
              errors.email
            }}</small>
          </div>
          <div class="flex">
            <div class="w-2/12">
              <label
                for="country"
                class="block text-sm font-medium text-gray-700"
                >Código</label
              >

              <InputText
                id="country"
                :disabled="formBeingSent"
                v-model="newUser.country_code"
                class="mt-1 w-full"
              />
              <small class="p-error block" v-if="errors.country_code">{{
                errors.country_code
              }}</small>
            </div>
            <div class="ml-1 w-10/12">
              <label for="phone" class="block text-sm font-medium text-gray-700"
                >Teléfono</label
              >
              <InputText
                id="phone"
                v-model="newUser.phone"
                :class="{ 'p-invalid': errors.phone }"
                class="mt-1 w-full"
                :disabled="formBeingSent"
              />
              <small class="p-error block" v-if="errors.phone">{{
                errors.phone
              }}</small>
            </div>
          </div>
          <div>
            <label for="dni" class="block text-sm font-medium text-gray-700"
              >DNI/NIF</label
            >
            <InputText
              id="dni"
              v-model="newUser.dni"
              :class="{ 'p-invalid': errors.dni }"
              class="mt-1 w-full"
              :disabled="formBeingSent"
            />
            <small class="p-error block" v-if="errors.dni">{{
              errors.dni
            }}</small>
          </div>
          <div v-if="!isEditing">
            <label
              for="password"
              class="required block text-sm font-medium text-gray-700"
              >Contraseña</label
            >
            <div class="relative">
              <InputText
                :type="showPassword ? 'text' : 'password'"
                id="password"
                :disabled="formBeingSent"
                v-model="newUser.password"
                class="w-full flex-auto pr-10"
              />
              <span
                class="absolute inset-y-0 right-0 flex cursor-pointer items-center pr-3"
                @click="showPassword = !showPassword"
              >
                <i :class="showPassword ? 'pi pi-eye-slash' : 'pi pi-eye'" />
              </span>
            </div>
            <!-- <Password id="password" v-model="newUser.password" :class="{ 'p-invalid': errors.password }"
                            class="mt-1 w-full cursor-pointer" toggleMask :feedback="false" inputClass="w-full" :pt="{
                                hideIcon: {
                                    class: 'right-[0.8rem]'
                                },
                                showIcon: {
                                    class: 'right-[0.8rem]'
                                }
                        }" /> -->
            <small class="p-error block" v-if="errors.password">{{
              errors.password
            }}</small>
          </div>
          <div class="flex justify-end gap-2">
            <Button
              label="Cancelar"
              severity="secondary"
              @click="showModal = false"
              type="button"
            />
            <Button
              :label="isEditing ? 'Actualizar' : 'Guardar'"
              severity="success"
              type="submit"
            />
          </div>
        </div>
      </form>
    </Dialog>

    <!-- Diálogo de doble factor para eliminación -->
    <Dialog
      v-model:visible="showSecurityDialog"
      :modal="true"
      :closable="true"
      :style="{ width: '500px' }"
    >
      <template #header>
        <h3 class="text-lg font-medium">Verificación de seguridad</h3>
      </template>
      <div class="flex flex-col gap-4">
        <p class="text-sm text-gray-700">
          Para eliminar el usuario <strong>{{ userToDelete?.name }}</strong
          >, por favor, ingrese los códigos de verificación:
        </p>
        <div>
          <label
            for="code"
            class="required block text-sm font-medium text-gray-700"
            >Código de doble factor (2FA)</label
          >
          <InputText
            id="code"
            v-model="securityForm.code"
            :class="{ 'p-invalid': securityErrors.code }"
            :disabled="securityFormBeingSent"
            class="mt-1 w-full"
          />
          <small class="p-error block" v-if="securityErrors.code">{{
            securityErrors.code
          }}</small>
        </div>
        <div v-if="showConfigState">
          <label
            for="otp"
            class="required block text-sm font-medium text-gray-700"
            >Código enviado al correo</label
          >
          <div class="flex">
            <InputText
              id="otp"
              v-model="securityForm.otp"
              :class="{ 'p-invalid': securityErrors.otp }"
              :disabled="securityFormBeingSent"
              class="mt-1 flex-1"
            />
            <Button
              class="ml-2 mt-1"
              type="button"
              icon="pi pi-envelope"
              :disabled="securityFormBeingSent"
              @click="sendDeleteEmailCode"
            />
          </div>
          <small class="p-error block" v-if="securityErrors.otp">{{
            securityErrors.otp
          }}</small>
        </div>
        <div class="flex justify-end gap-2" v-if="showConfigState">
          <Button
            label="Cancelar"
            severity="secondary"
            @click="showSecurityDialog = false"
            type="button"
          />
          <Button
            label="Eliminar usuario"
            severity="danger"
            :disabled="securityFormBeingSent"
            @click="validateSecurityAndDelete"
          />
        </div>
        <div class="flex justify-end gap-2" v-else>
          <Button
            label="Cancelar"
            severity="secondary"
            @click="hideConfig"
            type="button"
          />
          <Button
            :label="isEditing ? 'Actualizar usuario' : 'Guardar usuario'"
            severity="info"
            :disabled="securityFormBeingSent"
            @click="saveUser"
          />
        </div>
      </div>
    </Dialog>
  </div>
</template>
