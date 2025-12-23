<template>
    <LoadingComponent :props="loading" />

    <button
        type="button"
        @click="add"
        data-modal="#addonModal"
        class="db-btn h-[37px] text-white bg-primary"
    >
        <i class="lab lab-add-circle-line"></i>
        <span>{{ addButton.title }}</span>
    </button>

    <div id="addonModal" class="modal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 class="modal-title">{{ $t("menu.menu_foods") }}</h3>
                <button
                    class="modal-close fa-solid fa-xmark text-xl text-slate-400 hover:text-red-500"
                    @click="reset"
                ></button>
            </div>
            <div class="modal-body">
                <div class="form-row" v-if="message">
                    <div class="form-col-12 db-field-alert">
                        {{ message }}
                    </div>
                </div>
                <form @submit.prevent="save">
                    <div class="form-row">
                        <div class="form-col-12 sm:form-col-12">
                            <label
                                for="menu_food_id"
                                class="db-field-title required"
                            >
                                {{ $t("label.menu_food") }}
                            </label>
                            <Select
                                id="site_default_branch"
                                v-model="props.form.menu_food_id"
                                :options="items"
                                optionLabel="name"
                                optionValue="id"
                                :class="errors.menu_food_id ? 'invalid' : ''"
                                placeholder="--"
                                class="db-field-control f-b-custom-select"
                            />
                            <small
                                class="db-field-alert"
                                v-if="errors.menu_food_id"
                            >
                                {{ errors.menu_food_id[0] }}
                            </small>
                        </div>

                        <div class="form-col-12">
                            <div class="modal-btns">
                                <button
                                    type="button"
                                    class="modal-btn-outline modal-close"
                                    @click="reset"
                                >
                                    <i class="lab lab-close"></i>
                                    <span>{{ $t("button.close") }}</span>
                                </button>

                                <button
                                    type="submit"
                                    class="db-btn py-2 text-white bg-primary"
                                >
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
import Select from 'primevue/select';
import LoadingComponent from "../../components/LoadingComponent.vue";
import alertService from "../../../../services/alertService";
import appService from "../../../../services/appService";
import statusEnum from "../../../../enums/modules/statusEnum";
import { ref, reactive, computed, onMounted } from "vue";
import { useI18n } from "vue-i18n";
import { useStore } from "vuex";

const { t: $t } = useI18n();
const store = useStore();

const loading = reactive({
    isActive: false,
});

const addButton = reactive({
    title: $t("button.add_menu_food"),
});

const enums = reactive({
    statusEnum: statusEnum,
    statusEnumArray: {
        [statusEnum.ACTIVE]: $t("label.active"),
        [statusEnum.INACTIVE]: $t("label.inactive"),
    },
});

const errors = ref({});
const message = ref(null);

const props = defineProps({
    props: {
        type: Object,
        required: true
    }
});

onMounted(() => {
    loading.isActive = true;
    store.dispatch("menuFood/lists", {
        paginate: 0,
        order_column: "id",
        order_type: "asc",
        status: statusEnum.ACTIVE,
    });
    loading.isActive = false;
});

const add = () => {
    appService.modalShow();
};

const numberOnly = (e) => {
    return appService.floatNumber(e);
};

const reset = () => {
    appService.modalHide();
    store.dispatch("offerMenuFood/reset").then().catch();
    errors.value = {};
    props.props.form = {
        menu_food_id: null,
    };
    message.value = null;
};

const save = () => {
    try {
        const tempId =
            store.getters["offerMenuFood/temp"].temp_id;
        loading.isActive = true;
        store
            .dispatch("offerMenuFood/save", props)
            .then((res) => {
                appService.modalHide();
                loading.isActive = false;
                alertService.successFlip(
                    tempId === null ? 0 : 1,
                    $t("label.menu_food")
                );
                props.props.form = {
                    menu_food_id: null,
                };
                errors.value = {};
                message.value = null;
            })
            .catch((err) => {
                loading.isActive = false;
                if (err.response.data.errors === undefined) {
                    if (err.response.data.message) {
                        errors.value = {};
                        message.value = err.response.data.message;
                    } else {
                        message.value = null;
                    }
                } else {
                    message.value = null;
                    errors.value = err.response.data.errors;
                }
            });
    } catch (err) {
        loading.isActive = false;
        alertService.error(err);
    }
};
defineOptions({
    name: "OfferMenuFoodCreateComponent",
    components: { LoadingComponent, Select },
});
</script>
