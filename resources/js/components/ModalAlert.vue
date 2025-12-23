<script setup>
import { ref, reactive } from "vue";
import { useI18n } from "vue-i18n";
import alertService from "@/services/alertService";
import { useMenuEditStore, useItemEditStore } from "@/stores";

const { t: $t } = useI18n();

// Stores
const menuEditStore = useMenuEditStore();
const itemEditStore = useItemEditStore();

const props = defineProps({
    title: {
        type: String,
        Required: true,
    },
});

// * Data
const alertModal = ref(null);

const emit = defineEmits(["cancelMainImage"]);

const loading = reactive({
    isActive: false,
});

// * Methods
const setMainImage = async () => {
    try {
        loading.isActive = true;

        if (props.title === "menuFood") {
            await menuEditStore.setMainImage();
        } else if (props.title === "item") {
            await itemEditStore.setMainImage();
        }

        alertModalHide();

        alertService.success($t("message.main_image_updated"));
    } catch (error) {
        alertService.error(error.response.data.message);
    } finally {
        loading.isActive = false;
    }
};

const alertModalShow = () => {
    alertModal.value.classList.add("active");

    document.body.style.overflowY = "hidden";
};

const handleNoClick = () => {
    alertModalHide();
    emit("cancelMainImage");
};

const alertModalHide = () => {
    if (alertModal.value) {
        alertModal.value.classList.remove("active");
    }
    document.body.style.overflowY = "auto";
};

defineExpose({
    alertModalShow,
});
</script>

<template>
    <div ref="alertModal" class="modal flex items-center justify-center">
        <div
            class="modal-cancel-div flex items-center justify-center rounded-lg bg-white"
        >
            <div class="flex flex-col gap-y-2">
                <div class="flex-col items-center justify-center">
                    <div
                        class="swal2-icon swal2-warning swal2-animate-warning-icon flex text-red-400"
                        style="color: #fb4e4e; border-color: #fb4e4e"
                    ></div>
                    <h1 class="text-center text-2xl font-semibold">
                        {{ $t("message.set_main_image") }}
                    </h1>
                </div>
                <div class="mb-4 mt-5 flex items-center justify-center gap-32">
                    <button
                        @click.prevent="setMainImage()"
                        class="rounded bg-[#696CFF] p-1 px-6 text-lg font-semibold text-white transition-transform duration-200 hover:scale-110"
                    >
                        {{ $t("label.yes") }}
                    </button>
                    <button
                        @click.stop="handleNoClick()"
                        class="rounded bg-[#8592A3] p-1 px-6 text-lg font-semibold text-white transition-transform duration-200 hover:scale-110"
                    >
                        {{ $t("label.no") }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped></style>
