<script setup>
import { ref, reactive, computed, onMounted, watch } from "vue";
import { useRoute } from "vue-router";
import LoadingComponent from "../components/LoadingComponent.vue";
import MenuFoodSaladListComponent from "./salad/MenuFoodSaladListComponent.vue";
import MenuFoodEntreeListComponent from "./entree/MenuFoodEntreeListComponent.vue";
import MenuFoodMainDishListComponent from "./mainDish/MenuFoodMainDishListComponent.vue";
import MenuFoodDessertListComponent from "./dessert/MenuFoodDessertListComponent.vue";
import MenuFoodDrinkListComponent from "./drink/MenuFoodDrinkListComponent.vue";
import MenuFoodEditComponent from "./MenuFoodEditComponent.vue";
// import ModalEditNameMenuCategory from "./ModalEditNameMenuCategory.vue";
import { useI18n } from "vue-i18n";
import { useMenuEditStore } from "@/stores/menuEdit";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";
import { useToastHandlerTenantStore } from "@/stores/tenant/toast_handler";
import ModalAlert from "@/components/ModalAlert.vue";
import { useToast } from "vue-toastification";
import { useGlobalStateStore, useBranchStore } from "@/stores";

// Inicialización de i18n
const { t: $t } = useI18n();

// Toast Service
const globalState = useGlobalStateStore();
const branchStore = useBranchStore();
const toastService = useToastServiceTenant();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const toast = useToast();

// Stores
const menuEditStore = useMenuEditStore();

// Estado reactivo
const loading = reactive({
  isActive: false,
});

const props = reactive({
  form: {
    food_prep: 5,
  },
});

// * Data
const showEditModal = ref(null);
const showAlertModal = ref(null);
const itemInfo = ref();
const disabledButtonSaveImage = ref(false);

const mainImage = ref(false);
const defaultImage = ref(null);
const previewImage = ref(null);
const uploadButton = ref(true);
const resetButton = ref(false);
const saveButton = ref(false);
const imageProperty = ref(null); // Referencia para el input de imagen
const newImage = ref(null);

// Inicialización de Vuex router
const route = useRoute();

// * Computed
const menuFood = computed(() => menuEditStore.menuShow || {});

const currentBranchData = computed(() => {
  return branchStore.show;
});

const orderedMenuCategories = computed(() => {
  const categories = Object.entries(menuEditStore.menuCategories);

  // Definir el orden deseado: main_dish en 3er lugar
  const order = ['salads', 'starters', 'main_dish', 'desserts', 'drinks'];

  // Crear un mapa para ordenar las categorías
  const orderedCategories = [];

  // Primero agregar las categorías en el orden especificado
  order.forEach(key => {
    const category = categories.find(([catKey]) => catKey === key);
    if (category) {
      orderedCategories.push(category);
    }
  });

  // Luego agregar cualquier categoría que no esté en la lista de orden
  categories.forEach(category => {
    if (!order.includes(category[0])) {
      orderedCategories.push(category);
    }
  });

  return orderedCategories;
});

// Montado
onMounted(async() => {
  globalState.isLoading = true;
  await list();

  showEditModal.value = ref(null);
  showAlertModal.value = ref(null);
  toastHandlerTenantStore.toastServiceTenant = toastService;
  globalState.isLoading = false;
});

// * Methods
const list = async () => {
  let res;
  try {
    loading.isActive = true;
    // Assuming fetchMenuCategories is a prerequisite and doesn't need its own toast unless it fails.
    await menuEditStore.fetchMenuCategories();
    const menuData = await menuEditStore.fetchMenuById(route.params.id);
    res = menuData;

    // Verificar si la respuesta es exitosa antes de acceder a las propiedades
    if (menuData && menuData.data && menuData.data.data) {
      defaultImage.value = menuData.data.data.thumb;
      previewImage.value = menuData.data.data.thumb;
      mainImage.value = menuData.data.data.is_main_image;
    }
  } catch (error) {
    res = error; // Store error for toast handler
  } finally {
    loading.isActive = false;
    toastHandlerTenantStore.handleAlertRes(res, ""); // No success message for list, error will be shown
  }
};

const showInfo = (name, slug) => {
  if (showEditModal.value) {
    itemInfo.value = {
      name: name,
      slug: slug,
    };
    showEditModal.value.infoModalShow();
  }
};

const changePreviewImage = (e) => {
  if (e.target.files[0]) {
    previewImage.value = URL.createObjectURL(e.target.files[0]);
    saveButton.value = true;
    resetButton.value = true;

    newImage.value = imageProperty.value.files[0];

    // Restablecer el valor del input de archivo
    e.target.value = null;
  }
};

const resetPreviewImage = () => {
  imageProperty.value = null;
  previewImage.value = defaultImage.value;
  saveButton.value = false;
  resetButton.value = false;
};

const saveImage = async () => {
  disabledButtonSaveImage.value = true;
  loading.isActive = true;
  let res = null;

  const fd = new FormData();
  fd.append("image", newImage.value);

  try {
    toast.info($t("message.loading_data_please_wait"));
    const response = await menuEditStore.changeImage(route.params.id, fd);
    res = response; // Store successful response for toast handler

    // Update images on successful save
    if (
      response &&
      response.data &&
      response.data.data &&
      response.data.data.preview
    ) {
      defaultImage.value = response.data.data.preview;
      previewImage.value = response.data.data.preview;
    }

    newImage.value = null; // Reset the new image holder
    if (imageProperty.value) imageProperty.value.value = null; // Clear file input visually

    saveButton.value = false;
    resetButton.value = false;
  } catch (error) {
    res = error;
  } finally {
    loading.isActive = false;
    disabledButtonSaveImage.value = false;
    toastHandlerTenantStore.handleAlertRes(res, $t("message.image_update"));
  }
};

const transName = (name) => {
  if (
    name == "salads" ||
    name == "entrees" ||
    name == "main_dish" ||
    name == "drinks" ||
    name == "desserts"
  ) {
    return true;
  }
  return false;
};

const revertMainImage = () => {
  mainImage.value = false;
};

watch(mainImage, (newValue) => {
  if (newValue === true && !menuFood.value.is_main_image) {
    showAlert();
  }
});

const showAlert = () => {
  if (showAlertModal.value) {
    showAlertModal.value.alertModalShow();
  }
};
</script>

<template>
  <LoadingComponent :props="loading" />

  <div class="col-12">
    <!-- Información -->
    <div class="mb-4 rounded-lg border border-blue-200 bg-blue-50 p-4">
      <div class="flex items-start">
        <i class="lab lab-information lab-font-size-16 mt-[2px] text-primary"></i>
        <div class="ml-2">
          <h3 class="text-sm text-primary">
            {{ $t("message.for_this_menu_to_be_visible") }}
          </h3>
        </div>
      </div>
    </div>

    <!-- Tabs de navegación -->
    <div class="mb-4 grid grid-cols-1 sm:mb-0 sm:grid-cols-7">
      <button type="button" class="db-tabBtn active" data-tab="#information">
        <i class="lab lab-information lab-font-size-16"></i>
        {{ $t("label.information") }}
      </button>

      <button type="button" class="db-tabBtn" data-tab="#image">
        <i class="lab lab-image lab-font-size-16"></i>
        {{ $t("label.images") }}
      </button>

      <!-- Menu categories -->
      <button
        v-for="[key, value] in orderedMenuCategories"
        type="button"
        class="db-tabBtn cursor-pointer"
        :data-tab="`#${key}`"
      >
        {{ transName(value) ? $t(`label.${value}`) : value }}
      </button>
    </div>

    <!-- Information -->
    <div class="db-tabDiv active" id="information">
      <MenuFoodEditComponent :menuFood="menuFood" @updateMenu="list" />
    </div>

    <!-- Cambiar imagen -->
    <div class="db-tabDiv" id="image">
      <div class="row py-2">
        <div class="col-12 sm:col-5">
          <img class="db-image" alt="slider" :src="previewImage" />
        </div>
        <form @submit.prevent="saveImage" v-if="currentBranchData.option != 1">
          <p class="mt-2">{{ $t("label.size") }}: (512px,512px)</p>
          <div class="flex gap-3 py-4 md:gap-4">
            <label
              for="photo"
              class="db-btn relative h-[38px] cursor-pointer bg-[#22c55e] text-white shadow-[0px_6px_10px_rgba(23,_114,_255,_0.24)]"
            >
              <i class="lab lab-upload-image"></i>
              <span class="hidden sm:inline-block">{{
                $t("button.upload_new_image")
              }}</span>
              <input
                v-if="uploadButton"
                ref="imageProperty"
                @change="changePreviewImage"
                accept="image/png, image/jpeg, image/jpg"
                type="file"
                id="photo"
                class="absolute left-0 top-0 -z-10 h-full w-full opacity-0"
              />
            </label>
            <button
              v-if="saveButton"
              type="submit"
              class="db-btn h-[38px] bg-primary text-white shadow-[0px_6px_10px_rgba(26,_183,_89,_0.24)]"
              :disabled="disabledButtonSaveImage"
            >
              <i class="lab lab-tick-circle-2"></i>
              <span class="hidden sm:inline-block">{{
                $t("button.save")
              }}</span>
            </button>
            <button
              v-if="resetButton"
              @click="resetPreviewImage"
              type="button"
              class="db-btn-outline h-[38px] !border-[#FB4E4E] !bg-white !text-[#FB4E4E] shadow-[0px_6px_10px_rgba(251,_78,_78,_0.24)]"
            >
              <i class="lab lab-reset"></i>
              <span class="hidden sm:inline-block">{{
                $t("button.reset")
              }}</span>
            </button>
          </div>

          <!-- <label class="flex items-center gap-1">
            <input :disabled="mainImage" type="checkbox" v-model="mainImage" />
            {{ $t("label.set_main_image") }}
          </label> -->
        </form>
      </div>
    </div>

    <div class="db-tabDiv" id="salads">
      <div class="mb-4 flex items-center gap-2">
        <h3 class="text-lg font-semibold">
          {{
            transName(menuEditStore.menuCategories.salads)
              ? $t(`label.${menuEditStore.menuCategories.salads}`)
              : menuEditStore.menuCategories.salads
          }}
        </h3>
        <!-- <button
          v-if="currentBranchData.option != 1"
          class="db-table-action edit"
          @click="showInfo('salads', 'salads')"
        >
          <i class="lab lab-edit-line" />
          <span class="db-tooltip">{{ $t("button.edit") }}</span>
        </button> -->
      </div>
      <!-- * Salads -->
      <MenuFoodSaladListComponent
        :item="$route.params.id"
        :food-prep="props.form.food_prep"
      />
    </div>
    <!-- * Entrees -->
    <div class="db-tabDiv" id="starters">
      <div class="mb-4 flex items-center gap-2">
        <h3 class="text-lg font-semibold">
          {{
            transName(menuEditStore.menuCategories.starters)
              ? $t(`label.${menuEditStore.menuCategories.starters}`)
              : menuEditStore.menuCategories.starters
          }}
        </h3>
        <!-- <button
          v-if="currentBranchData.option != 1"
          class="db-table-action edit"
          @click="showInfo('starters', 'starters')"
        >
          <i class="lab lab-edit-line" />
          <span class="db-tooltip">{{ $t("button.edit") }}</span>
        </button> -->
      </div>
      <MenuFoodEntreeListComponent
        :item="$route.params.id"
        :food-prep="props.form.food_prep"
      />
    </div>
    <!-- * Main dish -->
    <div class="db-tabDiv" id="main_dish">
      <div class="mb-4 flex items-center gap-2">
        <h3 class="text-lg font-semibold">
          {{
            transName(menuEditStore.menuCategories.main_dish)
              ? $t(`label.${menuEditStore.menuCategories.main_dish}`)
              : menuEditStore.menuCategories.main_dish
          }}
        </h3>
      </div>
      <MenuFoodMainDishListComponent
        :item="$route.params.id"
        :food-prep="props.form.food_prep"
      />
    </div>
    <!-- * Desserts -->
    <div class="db-tabDiv" id="desserts">
      <div class="mb-4 flex items-center gap-2">
        <h3 class="text-lg font-semibold">
          {{
            transName(menuEditStore.menuCategories.desserts)
              ? $t(`label.${menuEditStore.menuCategories.desserts}`)
              : menuEditStore.menuCategories.desserts
          }}
        </h3>
        <!-- <button
          v-if="currentBranchData.option != 1"
          class="db-table-action edit"
          @click="showInfo('desserts', 'desserts')"
        >
          <i class="lab lab-edit-line" />
          <span class="db-tooltip">{{ $t("button.edit") }}</span>
        </button> -->
      </div>
      <MenuFoodDessertListComponent
        :item="$route.params.id"
        :food-Prep="props.form.food_prep"
      />
    </div>
    <!-- * Drinks -->
    <div class="db-tabDiv" id="drinks">
      <div class="mb-4 flex items-center gap-2">
        <h3 class="text-lg font-semibold">
          {{
            transName(menuEditStore.menuCategories.drinks)
              ? $t(`label.${menuEditStore.menuCategories.drinks}`)
              : menuEditStore.menuCategories.drinks
          }}
        </h3>
        <!-- <button
          v-if="currentBranchData.option != 1"
          class="db-table-action edit"
          @click="showInfo('drinks', 'drinks')"
        >
          <i class="lab lab-edit-line" />
          <span class="db-tooltip">{{ $t("button.edit") }}</span>
        </button> -->
      </div>
      <MenuFoodDrinkListComponent
        :item="$route.params.id"
        :food-prep="props.form.food_prep"
      />
    </div>
  </div>

  <!-- Modal -->
  <!-- <ModalEditNameMenuCategory
    ref="showEditModal"
    :itemInfo="itemInfo"
    @update="list"
  /> -->

  <ModalAlert
    title="menuFood"
    ref="showAlertModal"
    @cancelMainImage="revertMainImage"
  />
</template>
