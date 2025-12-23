<script setup>
import { reactive, computed, onMounted } from "vue";
import { useI18n } from "vue-i18n";
import { useRoleStore, useGlobalStateStore } from "@/stores"; // Assuming useRoleStore is the correct Pinia store
import LoadingComponent from "../../components/LoadingComponent.vue";
import RoleCreateComponent from "./RoleCreateComponent.vue";
import PaginationTextComponent from "../../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../../components/pagination/PaginationSMBox.vue";
import appService from "../../../../services/appService";
import TableLimitComponent from "../../components/TableLimitComponent.vue";
import SmDeleteComponent from "../../components/buttons/SmDeleteComponent.vue";
import SmModalEditComponent from "../../components/buttons/SmModalEditComponent.vue";
import roleEnum from "../../../../enums/modules/roleEnum";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import ModalConfirmDelete from "../../../frontend/components/ModalConfirmDelete.vue";

const { t: $t, te } = useI18n();
const roleStore = useRoleStore();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const globalState = useGlobalStateStore();

const loading = reactive({
  isActive: false,
});

const deleteModal = reactive({
  isVisible: false,
  roleId: null,
  roleName: "",
});

const props = reactive({
  form: {
    name: "",
  },
  search: {
    paginate: 1,
    page: 1,
    per_page: 10,
    order_column: "id",
    order_type: "asc",
  },
});

const enums = reactive({
  roleEnumArray: [
    roleEnum.ADMIN,
    roleEnum.CUSTOMER,
    roleEnum.WAITER,
    roleEnum.CHEF,
    roleEnum.SUPERADMIN,
  ],
});

const roles = computed(() => {
  const allRoles = roleStore.lists || [];
  return allRoles.filter(
    (role) =>
      role.name !== "Admin" && role.name !== "Administrador"
  );
});

const pagination = computed(() => roleStore.pagination || []);
const paginationPage = computed(() => roleStore.page || {});

// Obtiene el nombre del rol con traducción fallback
const getRoleName = (roleName) => {
  return te(roleName) ? $t(roleName) : roleName;
};

const list = async (page = 1) => {
  globalState.isLoading = true;
  loading.isActive = true;
  props.search.page = page;
  try {
      await roleStore.fetchLists(props.search);
  } catch (err) {
      //
  } finally {
      loading.isActive = false;
      globalState.isLoading = false;
  }
};

const edit = (role) => {
  appService.modalShow();
  loading.isActive = true;
  props.form.name = role.name;
  roleStore.edit(role.id);
  loading.isActive = false;
};

const showDeleteModal = (role) => {
  deleteModal.roleId = role.id;
  deleteModal.roleName = getRoleName(role.name);
  deleteModal.isVisible = true;
};

const confirmDelete = async () => {
  let res;
  globalState.isLoading = true;

  // Verificar si solo hay 1 elemento en la página actual antes de eliminar
  const currentPageHasOnlyOneItem = roles.value.length === 1;

  try {
    loading.isActive = true;

    res = await roleStore.destroy({
      id: deleteModal.roleId,
      search: props.search,
    });

    // Si solo había 1 elemento en la página actual y no estamos en la página 1
    if (currentPageHasOnlyOneItem && props.search.page > 1) {
      // Ir a la página anterior
      props.search.page = props.search.page - 1;
      await list(props.search.page);
    }
  } catch (err) {
    res = err;
  } finally {
    loading.isActive = false;
    deleteModal.isVisible = false;
    deleteModal.roleId = null;
    deleteModal.roleName = "";
    toastHandlerTenantStore.handleAlertRes(res);
    globalState.isLoading = false;
  }
};

const cancelDelete = () => {
  deleteModal.isVisible = false;
  deleteModal.roleId = null;
  deleteModal.roleName = "";
};

onMounted(async () => {
  globalState.isLoading = true;
  toastHandlerTenantStore.toastServiceTenant = toastService;
  await list();
  globalState.isLoading = false;
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <div id="role" class="db-card db-tab-div active">
    <div class="db-card-header">
      <h3 class="db-card-title">
        {{ $t("menu.role") }} &amp; {{ $t("label.permissions") }}
      </h3>
      <div class="db-card-filter">
        <TableLimitComponent
          :method="list"
          :search="props.search"
          :page="paginationPage"
        />
        <RoleCreateComponent :props="props" />
      </div>
    </div>
    <ul v-if="roles.length > 0">
      <li
        v-for="role in roles"
        :key="role.role"
        class="flex flex-col items-center justify-between gap-4 border-b border-solid border-slate-200 px-4 py-3 last:border-none sm:flex-row sm:justify-between"
      >
        <span
          class="text-center text-sm font-medium capitalize text-slate-500 sm:text-left"
        >
          {{ $t(`roles.${role.name}`, role.name) }}
          <span class="block whitespace-nowrap font-normal">
            ({{ role.users_count }})
            {{ $t("label.members") }}
          </span>
        </span>
        <div
          class="flex flex-wrap items-center justify-center gap-1.5 sm:items-start sm:justify-end"
        >
          <router-link
            v-if="role.name !== 'Waiter' && role.name !== 'Chef' && role.name !== 'POS Operator'"
            class="db-btn-outline sm primary modal-btn m-0.5"
            :to="{
              name: 'admin.administration.role.show',
              params: { id: role.id },
            }"
          >
            <i class="lab lab-key"></i>
            <span>{{ $t("button.permissions") }}</span>
          </router-link>
          <!-- <SmModalEditComponent @click="edit(role)" /> -->
          <SmDeleteComponent
            @click="showDeleteModal(role)"
            v-if="!enums.roleEnumArray.includes(role.id)"
          />
        </div>
      </li>
    </ul>
    <div
      class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-6"
    >
      <PaginationSMBox :pagination="pagination" :method="list" />
      <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
        <PaginationTextComponent :props="{ page: paginationPage }" />
        <PaginationBox :pagination="pagination" :method="list" />
      </div>
    </div>
  </div>

  <!-- Modal de confirmación de eliminación -->
  <ModalConfirmDelete
    :isVisible="deleteModal.isVisible"
    :message="
      $t('message.safe_to_delete_the_role', { name: deleteModal.roleName })
    "
    @confirm="confirmDelete"
    @cancel="cancelDelete"
  />
</template>
