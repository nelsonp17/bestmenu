<script setup>
// Importaciones de dependencias de Vue
import { ref, reactive, computed, watch, onMounted } from "vue";
import { useI18n } from "vue-i18n";

// Importaciones de componentes locales
import SmDeleteComponent from "../../components/buttons/SmDeleteComponent.vue";
import SmModalEditComponent from "../../components/buttons/SmModalEditComponent.vue";
import SmViewComponent from "../../components/buttons/SmViewComponent.vue";
import LetterSectionsCreateComponent from "./LetterSectionsCreateComponent.vue";
import ModalConfirmDelete from "@/components/frontend/components/ModalConfirmDelete.vue";

// Importaciones de servicios y otros módulos
import alertService from "../../../../services/alertService";
import appService from "../../../../services/appService";
import statusEnum from "../../../../enums/modules/statusLetterSectionsEnum";

// Importa el store de Pinia
import {
  useLetterSectionsStore,
  useBranchStore,
  useGlobalStateStore,
} from "@/stores";

// Inicialización de i18n y Vuex store
const { t: $t } = useI18n();
const letterSectionsStore = useLetterSectionsStore();
const branchStore = useBranchStore();
const globalState = useGlobalStateStore();

const letterSections = computed(() => letterSectionsStore.lists);

// * Reactive
const letterSectionId = reactive({ value: null });
const showDeleteModal = reactive({ value: false });

const enums = reactive({
  statusEnum: statusEnum,
  statusEnumArray: {
    [statusEnum.ACTIVE]: $t("label.active"),
    [statusEnum.INACTIVE]: $t("label.inactive"),
  },
});

const props = reactive({
  form: {
    id: null,
    name: "",
    description: "",
    status: statusEnum.ACTIVE,
    // image: "",
    order: letterSections.value.length + 1,
  },
});

const branch = computed(() => branchStore.currentBranch.id || undefined);

// Métodos de utilidad
const statusClass = (status) => {
  return appService.statusClassLetterSections(status);
};

// Computed para obtener los datos completos de la sucursal actual
const currentBranchData = computed(() => {
  return branchStore.show;
});

// Métodos principales
const list = async (page = 1) => {
  if (branch > 0) return;

  globalState.isLoading = true;
  try {
    await letterSectionsStore.fetchLists({}, branchStore.currentBranch.id);
  } catch (err) {
    alertService.error(err.response.data.message);
  } finally {
    globalState.isLoading = false;
  }
};

const edit = (letterSection) => {
  appService.modalShow();

  props.form = {
    id: letterSection.id,
    name: letterSection.name,
    description: letterSection.description,
    status: letterSection.status,
    order: letterSection.order,
  };

};

const destroy = (id) => {
  infoModalShow(id);
};

const confirmDestroy = async () => {
  globalState.isLoading = true;

  try {
    await letterSectionsStore.destroy({
      id: letterSectionId.value,
      // branch_id: branchStore.currentBranch.id,
    });

    list(); // Refresca la lista después de eliminar

    alertService.successFlip(null, $t("menu.letter_sections"));
    infoModalHide();
  } catch (err) {
    alertService.error(err.response.data.message);
  } finally {
    globalState.isLoading = false;
  }
};

const infoModalShow = (letterSectionIdLocal) => {
  letterSectionId.value = letterSectionIdLocal;
  showDeleteModal.value = true;
};

const infoModalHide = () => {
  letterSectionId.value = null;
  showDeleteModal.value = false;
};

// Manejo de arrastrar y soltar
const dragItem = ref(null);
const dragOverIndex = ref(null);

const handleDragStart = (event, item) => {
  dragItem.value = item;
  event.dataTransfer.effectAllowed = "move";
};

const handleDragOver = (event, index) => {
  event.preventDefault();
  event.dataTransfer.dropEffect = "move";

  const trElement = document.getElementById(`tr-${index}`);
  if (trElement) {
    trElement.classList.add("drag-over");
  }
};

const handleDragEnter = (index) => {
  dragOverIndex.value = index;
};

const handleDragLeave = (index) => {
  dragOverIndex.value = null;

  const trElement = document.getElementById(`tr-${index}`);

  if (trElement) {
    trElement.classList.remove("drag-over");
  }
};

const handleDrop = async (event, index) => {
  event.preventDefault();
  const draggedItemIndex = letterSections.value.indexOf(dragItem.value);
  let temp;
  if (draggedItemIndex !== index) {
    temp = letterSections.value[index];
    letterSections.value[index] = dragItem.value;
    letterSections.value[draggedItemIndex] = temp;
  }

  try {
    // Llama a la acción updateOrder del store
    globalState.isLoading = true;
    await letterSectionsStore.updateOrder({
      item_one: dragItem.value,
      item_two: temp,
    });
    const trElement = document.getElementById(`tr-${index}`);

    if (trElement) {
      trElement.classList.remove("drag-over");
    }

    alertService.success($t("message.order_updated"));

    list(); // Refresca la lista después de cambiar el orden
  } catch (err) {
    alertService.error(err.response.data.message);
  } finally {
    globalState.isLoading = false;
  }

  dragItem.value = null;
  dragOverIndex.value = null;

  // Asegúrate de eliminar la clase 'drag-over' de todos los elementos
  const trElements = document.querySelectorAll(".drag-over");
  trElements.forEach((trElement) => {
    trElement.classList.remove("drag-over");
  });
};

// Watch para actualizar el valor de order cuando letterSections cambie
watch(letterSections, (newVal) => {
  props.form.order = newVal.length + 1;
});

watch(branch, async (newVal) => {

  if (newVal) {
    await list();
  }
});

// Ciclo de vida
onMounted(async () => {
  if (branchStore.currentBranch.id === undefined) return;
  globalState.isLoading = true;
  await list();
  globalState.isLoading = false;
});
</script>

<template>
  <div class="db-card db-tab-div active">
    <div class="db-card-header border-none">
      <h3 class="db-card-title">{{ $t("menu.letter_sections") }}</h3>
      <div class="db-card-filter items-center">
        <LetterSectionsCreateComponent :form="props.form" @created="list" />
      </div>
    </div>

    <div class="db-table-responsive">
      <table class="db-table stripe">
        <thead class="db-table-head">
          <tr class="db-table-head-tr">
            <th class="db-table-head-th"></th>
            <th class="db-table-head-th">{{ $t("label.name") }}</th>
            <th class="db-table-head-th">
              {{ $t("label.status") }}
            </th>
            <th class="db-table-head-th">
              {{ $t("label.action") }}
            </th>
          </tr>
        </thead>

        <tbody class="db-table-body" v-if="letterSections.length > 0">
          <tr
            class="db-table-body-tr"
            v-for="(letterSection, letterSectionIndex) in letterSections"
            :key="letterSection.id"
            :id="`tr-${letterSectionIndex}`"
            :draggable="currentBranchData.option != 1"
            @dragstart="
              currentBranchData.option != 1
                ? handleDragStart($event, letterSection)
                : null
            "
            @dragover="
              currentBranchData.option != 1
                ? handleDragOver($event, letterSectionIndex)
                : null
            "
            @dragenter="
              currentBranchData.option != 1
                ? handleDragEnter(letterSectionIndex)
                : null
            "
            @dragleave="
              currentBranchData.option != 1
                ? handleDragLeave(letterSectionIndex)
                : null
            "
            @drop="
              currentBranchData.option != 1
                ? handleDrop($event, letterSectionIndex)
                : null
            "
          >
            <td class="db-table-body-td">
              <i
                class="fas fa-grip-vertical cursor-grab"
                v-if="currentBranchData.option != 1"
              />
            </td>
            <td class="db-table-body-td">
              {{ letterSection.name }}
            </td>
            <td class="db-table-body-td">
              <span :class="statusClass(letterSection.status)">
                {{ enums.statusEnumArray[letterSection.status] }}
              </span>
            </td>
            <td class="db-table-body-td">
              <div
                class="flex items-center justify-start gap-1.5 sm:items-start sm:justify-start"
              >
                <SmViewComponent
                  :link="'admin.administrations.letter-section.show'"
                  :id="letterSection.id"
                />
                <SmModalEditComponent
                  v-if="currentBranchData.option != 1"
                  @click="edit(letterSection)"
                />
                <SmDeleteComponent
                  v-if="currentBranchData.option != 1"
                  @click="destroy(letterSection.id)"
                />
              </div>
            </td>

            <!-- <span v-if="letterSection.image">image</span> -->
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal para confirmar eliminación -->
  <ModalConfirmDelete
    :is-visible="showDeleteModal.value"
    :message="$t('message.confirm_delete_letter_section')"
    @confirm="confirmDestroy"
    @cancel="infoModalHide"
  />
</template>

<style scoped>
.drag-over {
  @apply !bg-primary-light;
}
</style>
