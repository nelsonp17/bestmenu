<template>
    <!-- @mouseleave="
            mouseOverSpan = false;
            maybeCloseModal(menuFoodIndex);
        " -->
    <!-- * Modal de zonas -->
    <div
        :id="`info${menuFoodIndex}${modalTitle}`"
        class="modal h-auto w-auto top-16 bg-transparent"
        v-show="menuFood.length > 0"
    >
        <div
            class="hidden lg:flex modal-dialog w-[400px] h-[200px] border-[1px] border-black sin-margin"
        >
            <!-- <div class="modal-header"> -->
            <!-- <h3 class="modal-title">
                        {{ $t(`label.${modalTitle}`) }}
                    </h3> -->
            <!-- <button
                        type="button"
                        class="modal-close fa-solid fa-xmark text-xl text-slate-400 hover:text-red-500"
                        @click="closeModal(menuFoodIndex)"
                    ></button> -->
            <!-- </div> -->
            <div class="modal-body">
                <div v-for="(menu, menuIndex) in menuFood.slice(0, 8)" :key="menuIndex">
                    <p>
                        <b>Nombre: </b>
                        <span class="text-primary">{{ menu.name }}</span>
                        <b v-show="menu.flat_price > 0"> | Precio Extra: </b>
                        <span v-show="menu.flat_price > 0" class="text-primary">
                            {{ menu.flat_price }}
                        </span>
                    </p>
                    <!-- <br /> -->
                </div>
            </div>
        </div>
    </div>

    <span
        class="text-primary cursor-pointer"
        :data-modal="`#info${menuFoodIndex}${modalTitle}`"
        @click="openModal(menuFoodIndex)"
        @mouseenter="
            mouseOverSpan = true;
            openModal(menuFoodIndex, modalTitle);
        "
        @mouseleave="
            mouseOverSpan = false;
            maybeCloseModal(menuFoodIndex, modalTitle);
        "
        >{{ menuFood.length }}
    </span>
</template>

<script setup>
import appService from "../../../services/appService";
import { ref } from "vue";

const props = defineProps({
    menuFood: Object,
    menuFoodIndex: Number,
    modalTitle: String,
});

const mouseOverSpan = ref(false);
const mouseOverModal = ref(false);

const openModal = (index, menu) => {
    appService.modalShow(`#info${index}${menu}`);
};

const closeModal = (index, menu) => {
    appService.modalHide(`#info${index}${menu}`);
};

const maybeCloseModal = (index, menu) => {
    // Esta función espera un poco para dar tiempo a que el mouse entre al modal.
    // Si el mouse no está sobre el modal o el span, entonces cierra el modal.
    setTimeout(() => {
        if (!mouseOverModal.value && !mouseOverSpan.value) {
            closeModal(index, menu);
        }
    }, 100); // Ajusta este tiempo según sea necesario.
};
</script>

<style>
.sin-margin {
    margin: 0px !important;
}
</style>
