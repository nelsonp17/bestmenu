<template>
    <div
        class="flex items-center justify-between db-field-control f-b-custom-select cursor-pointer bg-[#F7F7FC] select-none"
        :class="{ 'border-[#DCEAFF]': showDropdown }"
        data-modal="#priceModal"
        @click="openModal"
    >
        <span>Precio con modal</span>

        <span
            class="icon arrow-downward ml-2"
            :class="{ 'rotate-180': showDropdown }"
        ></span>
    </div>

    <!-- * Modal de Precios -->

    <div class="modal absolute top-0 left-0 z-50 mt-[48px] overflow-hidden rounded-md bg-white border-[1px] border-[#DCEAFF] bg-transparent" id="priceModal">
        <div
            class="modal-dialog w-[400px] h-auto border-[1px] border-black sin-margin"
        >
            <div class="modal-body">
                <div class="p-2 flex w-[400px]">
                    <div class="form-col-12 sm:form-col-6">
                        <label
                            for="table_number"
                            class="db-field-title required"
                            >Mínimo</label
                        >
                        <input
                            type="number"
                            id="table_number"
                            class="db-field-control"
                        />
                    </div>
                    <div class="form-col-12 sm:form-col-6">
                        <label
                            for="table_number"
                            class="db-field-title required"
                            >Máximo</label
                        >
                        <input
                            type="number"
                            id="table_number"
                            class="db-field-control"
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import appService from "../../../services/appService";
import { reactive } from "vue";

const showDropdown = reactive(false);

const openModal = () => {
    appService.modalShow("#priceModal");
};

defineOptions({
    name: "PriceModalComponent",
});
</script>

<style>
.sin-margin {
    margin: 0px !important;
}
</style>
