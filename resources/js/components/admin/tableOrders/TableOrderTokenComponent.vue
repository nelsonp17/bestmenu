<template>
    <LoadingComponent :props="loading" />
    <button type="button" @click="tokenModal" data-modal="#tokenModal" class="db-btn h-[37px] text-white bg-primary">
        <i class="lab lab-add-circle-line"></i>
        <span class="text-sm capitalize text-white">{{ $t("button.deliveries") }}</span>
    </button>

    <div id="tokenModal" class="modal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 class="modal-title">{{ $t("label.token") }}</h3>
                <button class="modal-close fa-solid fa-xmark text-xl text-slate-400 hover:text-red-500"
                    @click.prevent="resetModal"></button>
            </div>
            <div class="modal-body">
                <form @submit.prevent="rejectOrder">
                    <div class="form-row">
                        <div class="form-col-12">
                            <label for="name" class="db-field-title">
                                {{ $t("label.token_no") }}
                            </label>
                            <input v-model="form.token" v-bind:class="error ? 'invalid' : ''" type="text" id="name"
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
// import orderStatusEnum from "../../../enums/modules/orderStatusEnum";
import LoadingComponent from "../components/LoadingComponent.vue";
import { ref, reactive } from "vue";
import { useRoute } from "vue-router";
import { useTableOrderStore } from "../../../stores";
import { useI18n } from 'vue-i18n';

const { t: $t } = useI18n();

const route = useRoute();
const tableOrderStore = useTableOrderStore();

const loading = reactive({
    isActive: false,
});
const form = ref({
    token: "",
});
const error = ref("");

const tokenModal = () => {
    appService.modalShow("#tokenModal");
};
const resetModal = () => {
    appService.modalHide("#tokenModal");
    form.value.token = "";
    error.value = "";
};
const rejectOrder = async () => {
    try {
        loading.isActive = true;
        await tableOrderStore.tokenCreateAction({
            id: route.params.id,
            token: form.value.token,
        });
        loading.isActive = false;
        appService.modalHide();
        form.value = {
            token: "",
        };
        error.value = "";
        alertService.successFlip(0, $t("label.token"));
    } catch (err) {
        loading.isActive = false;
        error.value = err.response.data.message;
    }
};
</script>
