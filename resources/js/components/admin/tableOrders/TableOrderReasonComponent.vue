<template>
    <LoadingComponent :props="loading" />
    <button type="button" @click="reasonModal" data-modal="#reasonModal"
        class="flex items-center justify-center text-white gap-2 px-4 h-[38px] rounded shadow-db-card bg-[#FB4E4E]">
        <i class="lab lab-close"></i>
        <span class="text-sm capitalize text-white">{{ $t("button.reject") }}</span>
    </button>

    <div id="reasonModal" class="modal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 class="modal-title">{{ $t("label.reason") }}</h3>
                <button class="modal-close fa-solid fa-xmark text-xl text-slate-400 hover:text-red-500"
                    @click.prevent="resetModal"></button>
            </div>
            <div class="modal-body">
                <form @submit.prevent="rejectOrder">
                    <div class="form-row">
                        <div class="form-col-12">
                            <label for="name" class="db-field-title">
                                {{ $t("label.reason") }}
                            </label>
                            <input v-model="form.reason" v-bind:class="error ? 'invalid' : ''" type="text" id="name"
                                class="db-field-control" />
                            <small class="db-field-alert" v-if="error">
                                {{ error }}
                            </small>
                        </div>
                        <div class="form-col-12">
                            <div class="modal-btns">
                                <button type="button" class="modal-btn-outline modal-close" @click.prevent="resetModal">
                                    <i class="lab lab-close"></i>
                                    <span>{{ $t("button.close") }}</span>
                                </button>

                                <button type="submit" class="db-btn py-2 text-white bg-primary">
                                    <i class="lab lab-save"></i>
                                    <span>{{ $t("button.save") }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import appService from "../../../services/appService";
import alertService from "../../../services/alertService";
import orderStatusEnum from "../../../enums/modules/orderStatusEnum";
import LoadingComponent from "../components/LoadingComponent.vue";
import { ref, reactive } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useTableOrderStore } from "../../../stores";
import { useI18n } from 'vue-i18n';

const { t: $t } = useI18n();

const route = useRoute();
const router = useRouter();
const tableOrderStore = useTableOrderStore();

const loading = reactive({
    isActive: false,
});
const form = ref({
    reason: "",
});
const error = ref("");

const reasonModal = () => {
    appService.modalShow("#reasonModal");
};
const resetModal = () => {
    appService.modalHide("#reasonModal");
    form.value.reason = "";
    error.value = "";
};
const rejectOrder = async () => {
    try {
        loading.isActive = true;
        await tableOrderStore.changeStatusAction({
            id: route.params.id,
            status: orderStatusEnum.REJECTED,
            reason: form.value.reason,
        });
        loading.isActive = false;
        appService.modalHide();
        form.value = {
            reason: "",
        };
        error.value = "";
        alertService.successFlip(1, $t("label.status"));
    } catch (err) {
        loading.isActive = false;
        error.value = err.response.data.message;
    }
};
</script>
