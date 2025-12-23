<script setup>
import { ref, watch } from "vue";
import ColorPicker from "primevue/colorpicker";

// Recibir las props del componente padre
const props = defineProps({
    mainColor: String,
    titleColor: String,
    secondaryColor: String,
    textColor: String,
    restaurantName: String,
    textOne: String,
    textTwo: String,
    selectedImage: String,
});

// Emitir eventos al componente padre
const emit = defineEmits([
    "update:mainColor",
    "update:titleColor",
    "update:secondaryColor",
    "update:textColor",
    "update:restaurantName",
    "update:textOne",
    "update:textTwo",
    "update:selectedImage",
    "close",
]);

// Variables locales para v-model
const localMainColor = ref(props.mainColor);
const localTitleColor = ref(props.titleColor);
const localSecondaryColor = ref(props.secondaryColor);
const localTextColor = ref(props.textColor);
const localRestaurantName = ref(props.restaurantName);
const localTextOne = ref(props.textOne);
const localTextTwo = ref(props.textTwo);
const localSelectedImage = ref(props.selectedImage);

// Emitir cambios al componente padre
watch(localMainColor, (newValue) => {
    emit("update:mainColor", newValue);
});
watch(localTitleColor, (newValue) => {
    emit("update:titleColor", newValue);
});
watch(localSecondaryColor, (newValue) => {
    emit("update:secondaryColor", newValue);
});
watch(localTextColor, (newValue) => {
    emit("update:textColor", newValue);
});
watch(localRestaurantName, (newValue) => {
    emit("update:restaurantName", newValue);
});
watch(localTextOne, (newValue) => {
    emit("update:textOne", newValue);
});
watch(localTextTwo, (newValue) => {
    emit("update:textTwo", newValue);
});

// * Methods
const reset = () => {
    emit("close");
};

const onImageSelected = (event) => {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            localSelectedImage.value = e.target.result;
            emit("update:selectedImage", e.target.result);
        };
        reader.readAsDataURL(file);
    }
};
</script>

<template>
    <div class="w-[40%]">
        <div class="drawer-header">
            <h3 class="drawer-title">Vista de edición</h3>
            <button class="fa-solid fa-xmark close-btn" @click="reset"></button>
        </div>
        <div class="drawer-body">
            <form>
                <div class="form-row">
                    <!-- * Colores -->
                    <div class="col-12 xl:col-12 px-1 py-2">
                        <label class="db-field-title"> Colores </label>
                        <div class="">
                            <ColorPicker
                                v-model="localMainColor"
                                class="mb-4"
                            />
                            <label class="db-field-label">
                                Color principal
                            </label>
                        </div>
                        <div class="mt-1">
                            <ColorPicker
                                v-model="localTitleColor"
                                class="mb-4"
                            />
                            <label class="db-field-label"> Color título </label>
                        </div>
                        <div class="mt-1">
                            <ColorPicker
                                v-model="localSecondaryColor"
                                class="mb-4"
                            />
                            <label class="db-field-label">
                                Color secundario
                            </label>
                        </div>
                        <div class="mt-1">
                            <ColorPicker
                                v-model="localTextColor"
                                class="mb-4"
                            />
                            <label class="db-field-label"> Color texto </label>
                        </div>
                    </div>

                    <!-- * Textos -->
                    <div class="form-col-12 sm:form-col-12">
                        <label for="restaurant_name" class="db-field-title">
                            Nombre del Restaurante
                        </label>
                        <input
                            id="restaurant_name"
                            type="text"
                            v-model="localRestaurantName"
                            class="db-field-control"
                        />
                    </div>
                    <!-- * Texto 1 -->
                    <div class="form-col-12 sm:form-col-12">
                        <label for="text_one" class="db-field-title">
                            Texto 1
                        </label>
                        <input
                            id="text_one"
                            type="text"
                            v-model="localTextOne"
                            class="db-field-control"
                        />
                    </div>
                    <!-- * Texto 2 -->
                    <div class="form-col-12 sm:form-col-12">
                        <label for="text_two" class="db-field-title">
                            Texto 2
                        </label>
                        <input
                            id="text_two"
                            type="text"
                            v-model="localTextTwo"
                            class="db-field-control"
                        />
                    </div>

                    <!-- * Imagen -->
                    <div class="form-col-12 sm:form-col-12">
                        <label for="template_image" class="db-field-title">
                            {{ $t("label.image") }}
                        </label>
                        <input
                            @change="onImageSelected"
                            id="template_image"
                            type="file"
                            class="db-field-control"
                            accept="image/png, image/jpeg, image/jpg"
                        />
                    </div>
                    <div class="col-12">
                        <div class="mt-4 flex flex-wrap gap-3">
                            <button
                                type="submit"
                                class="db-btn bg-primary py-2 text-white"
                            >
                                <i class="lab lab-save"></i>
                                <span>{{ $t("label.save") }}</span>
                            </button>
                            <button
                                type="button"
                                class="modal-btn-outline modal-close"
                                @click="reset"
                            >
                                <i class="lab lab-close"></i>
                                <span>{{ $t("button.close") }}</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</template>
