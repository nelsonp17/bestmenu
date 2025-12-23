<template>
    <LoadingComponent :props="loading" />
    <SmModalCreateComponent :props="addButton" />

    <div id="modal" class="modal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 class="modal-title">{{ $t("menu.kitchen") }}</h3>
                <button
                    class="modal-close fa-solid fa-xmark text-xl text-slate-400 hover:text-red-500"
                    @click="reset"
                ></button>
            </div>
            <div class="modal-body">
                <template v-if="toastHandlerTenantStore.errorMain != ''">
                    <div class="flex items-center p-4 mb-4 text-red-700 bg-red-100 border-l-4 border-red-500 rounded-md" role="alert">
                        <div class="flex-grow text-sm">
                            {{ toastHandlerTenantStore.errorMain }}
                        </div>
                        <button
                            type="button"
                            class="ml-3 -mx-1.5 -my-1.5 bg-red-100 text-red-700 rounded-lg focus:ring-2 focus:ring-red-500 p-1.5 hover:bg-red-200 inline-flex items-center justify-center h-8 w-8"
                            @click="toastHandlerTenantStore.errorMain = ''"
                            :aria-label="$t('button.close_alert')"
                        >
                            <span class="sr-only">{{ $t('button.close') }}</span>
                            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 14 14">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                            </svg>
                        </button>
                    </div>
                </template>
                <form @submit.prevent="save">
                    <div class="form-row">
                        <div class="form-col-12">
                            <label
                                for="type_restaurant_id"
                                class="db-field-title required"
                            >
                                {{ $t("menu.type_restaurant") }}
                            </label>
                            <MultiSelect
                                id="type_restaurant_id"
                                v-model="props.form.type_restaurant_id"
                                :options="props.typeRestaurantList"
                                :emptyMessage="noAvailableOptions"
                                optionLabel="name"
                                optionValue="id"
                                :showToggleAll="false"
                                display="chip"
                                placeholder="--"
                                :maxSelectedLabels="3"
                                class="db-field-control"
                                dropdownIcon="pi pi-sort-down-fill"
                            />
                            <small
                                class="db-field-alert"
                                v-if="errors.type_restaurant_id"
                            >
                                {{ errors.type_restaurant_id[0] }}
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
                                    class="db-btn bg-primary py-2 text-white"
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
// Importaciones de Vue
import { ref, reactive, computed, onMounted } from "vue";

// Importaciones de plugins
import { useI18n } from "vue-i18n";
import MultiSelect from "primevue/multiselect";

// Importaciones de componentes locales
import SmModalCreateComponent from "../../components/buttons/SmModalCreateComponent.vue";
import LoadingComponent from "../../components/LoadingComponent.vue";

// Importaciones de enums, servicios y otros módulos
import appService from "../../../../services/appService";

// Importaciones pinia
import { useKitchenStore, useToastHandlerTenantStore } from "@/stores";
import { useToastServiceTenant } from "@/services/useToastServiceTenant";

// Inicialización de i18n
const { t: $t } = useI18n();
const kitchenStore = useKitchenStore();
const toastHandlerTenantStore = useToastHandlerTenantStore();
const toastService = useToastServiceTenant();

// * Props
const props = defineProps({
    form: {
        type: Object,
        default: () => ({
            type_restaurant_id: null,
            company_id: null,
        }),
    },
    typeRestaurantList: {
        type: Array,
        default: () => [],
    },
    search: {
        typeof: Object,
        default: () => ({
            paginate: 0,
            order_column: "id",
            order_type: "asc",
        }),
    },
});

const emit = defineEmits(["created"]);

// Estado reactivo
const loading = reactive({
    isActive: false,
});

// * Computed
const addButton = computed(() => {
    let $return = { title: $t("button.add") };
    if (kitchenStore.isEditing) {
        $return.title = $t("button.update_kitchen");
    }
    return $return;
});

const noAvailableOptions = computed(() => {
    return $t("label.no_available_options");
});

// * Data
const errors = ref({});

const reset = () => {
    appService.modalHide();
    props.form.type_restaurant_id = null;
    errors.value = {};
};

const getFilterIds = (objects) => {
    return Object.values(objects);

    // return objects.map((_object) => _object.id);
};

onMounted(()=>{
    toastHandlerTenantStore.toastServiceTenant = toastService;
})

// * Methods
const save = async () => {
    let res = null;

    try {
        loading.isActive = true;

        res = await kitchenStore.save({
            form: {
                type_restaurant_id: getFilterIds(props.form.type_restaurant_id),
                company_id: props.form.company_id,
            },
            search: props.search,
        });
        appService.modalHide();

        // Reiniciar formulario
        props.form.type_restaurant_id = null;

        // Emitir evento personalizado
        emit("created");

    } catch (err) {
        res = err;
    } finally {
        loading.isActive = false;
        toastHandlerTenantStore.handleAlertRes(res, $t("menu.kitchen"));
        errors.value = toastHandlerTenantStore.errorsForm;
    }
};
</script>
<style src="vue-multiselect/dist/vue-multiselect.min.css"></style>
