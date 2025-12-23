<script setup>
import { ref, reactive, computed, onMounted } from "vue";
import { useRoute } from "vue-router";
import { useI18n } from "vue-i18n";
import { useGlobalStateStore, usePermissionStore, useRoleStore } from "@/stores";

import LoadingComponent from "../../components/LoadingComponent.vue";
import alertService from "../../../../services/alertService";

const route = useRoute();
const { t } = useI18n();
const permissionStore = usePermissionStore();
const roleStore = useRoleStore();

const globalState = useGlobalStateStore();
const loading = reactive({
  isActive: false,
});

const form = ref([]);
const disabledStatue = reactive({});
const checkedStatue = reactive({});
const blockAdmin = reactive({
  admin: false,
});

const permissions = computed(() => permissionStore.lists);
const role = computed(() => roleStore.show);

const list = async () => {
  loading.isActive = true;
  try {
    const res = await permissionStore.fetchLists(route.params.id); // Assumes Pinia action returns response
    let parent = res.data.data;
    let children, i, j;
    let k = 0;
    const newFormArray = []; // Build new array to assign to ref

    for (i = 0; i < parent.length; i++) {
      if (parent[i].access) {
        newFormArray[k] = parent[i].id;
        k++;

        disabledStatue[parent[i].id] = parent[i].access;
        checkedStatue[parent[i].id] = parent[i].access;
      }
      if (
        typeof parent[i].children === "object" &&
        parent[i].children != null
      ) {
        children = parent[i].children;

        for (j = 0; j < children.length; j++) {
          if (children[j].access) {
            newFormArray[k] = children[j].id;
            k++;
          }

          if (disabledStatue[parent[i].id]) {
            disabledStatue[children[j].id] = parent[i].access;
          } else {
            disabledStatue[children[j].id] = children[j].access;
          }
          checkedStatue[children[j].id] = children[j].access;
        }
      }
    }
    form.value = newFormArray;
    loading.isActive = false;
  } catch (err) {
    loading.isActive = false;
    // Consider adding error handling like:
    // alertService.error(err.response?.data?.message || err.message || t('message.unknown_error'));
  }
};

const enable = (permission, type, event) => {
  if (event.target.checked === true) {
    // Original: let length = form.length; form[length] = permission.id;
    // is equivalent to a push operation.
    form.value.push(permission.id);
  } else {
    let j = 0;
    for (j = 0; j < form.value.length; j++) {
      if (form.value[j] === permission.id) {
        form.value.splice(j, 1);
        break; // Found and removed, exit loop
      }
    }
  }

  if (typeof permission.children === "object" && permission.children != null) {
    let i,
      children = permission.children;
    for (i = 0; i < children.length; i++) {
      if (type === 0) {
        disabledStatue[children[i].id] = !disabledStatue[children[i].id];
        checkedStatue[children[i].id] = event.target.checked;
      }

      if (event.target.checked === true) {
        // Original: let length = form.length; form[length] = children[i].id;
        form.value.push(children[i].id); // Replicates original push behavior
      } else {
        let j;
        for (j = 0; j < form.value.length; j++) {
          if (form.value[j] === children[i].id) {
            form.value.splice(j, 1);
            break; // Found and removed, exit loop
          }
        }
      }
    }
  }
};

const save = async () => {
  loading.isActive = true;
  try {
    await permissionStore.save({
      form: form.value,
      id: route.params.id,
    });
    await list(); // Re-fetch list after saving, as per original logic
    loading.isActive = false;
    alertService.successFlip(1, t("label.permissions"));
  } catch (err) {
    loading.isActive = false;
    alertService.error(
      err.response?.data?.message || err.message || t("message.unknown_error"),
    );
  }
};

const getRoleName = (roleName) => {
  // Si el nombre del rol no existe o es undefined, retornar cadena vacía
  if (!roleName) {
    return "";
  }

  // Intentar obtener la traducción, si no existe usar el nombre original
  const translationKey = `label.${roleName}`;
  const translation = t(translationKey);

  // Si la traducción es igual a la clave, significa que no existe la traducción
  // En ese caso, retornar el nombre original
  if (translation === translationKey) {
    return roleName;
  }

  return translation;
};

const disable = () => {
  if (
    role.value &&
    typeof role.value.id !== "undefined" &&
    role.value.id === 1
  ) {
    blockAdmin.admin = true;
  }
};

onMounted(async () => {
  globalState.isLoading = true;
  await list();
  disable();

  loading.isActive = true;
  try {
    await roleStore.fetchShow(route.params.id);
  } catch (error) {
    alertService.error(
      error.response?.data?.message ||
        error.message ||
        t("message.unknown_error"),
    );
  } finally {
    loading.isActive = false;
  }
  globalState.isLoading = false;
});
</script>

<template>
  <LoadingComponent :props="loading" />
  <div class="col-12">
    <form @submit.prevent="save" id="form" enctype="multipart/form-data">
      <div class="db-card">
        <div class="db-card-header">
          <h3 class="db-card-title">
            {{ $t("menu.role") }} &amp;
            {{ $t("label.permissions") }}
            <span class="text-primary">
              <!-- ({{ role.name }}) -->
              ({{ getRoleName(role.name) }})
            </span>
          </h3>
        </div>
        <div class="db-table-responsive mb-8">
          <table class="db-table stripe">
            <thead class="db-table-head">
              <tr class="db-table-head-tr">
                <th class="db-table-head-th">#</th>
                <th class="db-table-head-th">
                  {{ $t("label.page") }}
                </th>
                <th class="db-table-head-th">
                  {{ $t("label.create") }}
                </th>
                <th class="db-table-head-th">
                  {{ $t("label.update") }}
                </th>
                <th class="db-table-head-th">
                  {{ $t("label.delete") }}
                </th>
                <th class="db-table-head-th">
                  {{ $t("label.view") }}
                </th>
              </tr>
            </thead>
            <tbody v-if="permissions.length > 0" class="db-table-body">
              <tr
                v-for="permission in permissions"
                :key="permission"
                class="db-table-body-tr"
              >
                <td class="db-table-body-td">
                  <div class="custom-checkbox">
                    <input
                      type="checkbox"
                      class="custom-checkbox-field"
                      :name="'feature_' + permission.id"
                      :value="permission.id"
                      :id="'feature_' + permission.id"
                      :checked="permission.access"
                      :disabled="blockAdmin && permission.id === 49"
                      @change="enable(permission, 0, $event)"
                    />
                    <i class="fa-solid fa-check custom-checkbox-icon"></i>
                  </div>
                </td>
                <td
                  :colspan="!permission.children ? 5 : ''"
                  class="db-table-body-td text-base capitalize"
                >
                  <!-- {{ permission.title }} -->
                  {{ $t(`label.${permission.title}`) }}
                </td>
                <td
                  class="db-table-body-td text-sm"
                  v-if="permission.children"
                  v-for="children in permission.children"
                  :key="children"
                >
                  <div class="custom-checkbox">
                    <input
                      class="custom-checkbox-field"
                      type="checkbox"
                      :id="'feature_' + children.id"
                      v-bind:disabled="!disabledStatue[children.id]"
                      :value="children.id"
                      :checked="checkedStatue[children.id]"
                      @change="enable(children, 1, $event)"
                    />
                    <i class="fa-solid fa-check custom-checkbox-icon"></i>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="db-card-body">
          <button class="db-btn bg-primary text-white">
            <i class="lab lab-save"></i>
            <span>{{ $t("button.save") }}</span>
          </button>
        </div>
      </div>
    </form>
  </div>
</template>
