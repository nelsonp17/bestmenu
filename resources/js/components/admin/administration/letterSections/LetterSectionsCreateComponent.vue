<script setup>
// Importaciones de Vue
import { ref, reactive, computed } from "vue";

// Importaciones de plugins
import { useI18n } from "vue-i18n";

// Importaciones de componentes locales
import SmModalCreateComponent from "../../components/buttons/SmModalCreateComponent.vue";
import LoadingComponent from "../../components/LoadingComponent.vue";

// Importaciones de enums, servicios y otros módulos
import statusEnum from "../../../../enums/modules/statusLetterSectionsEnum";
import alertService from "../../../../services/alertService";
import appService from "../../../../services/appService";

// Importa el store de Pinia
import { useLetterSectionsStore, useBranchStore } from "@/stores";

// Inicialización de i18n y Vuex store
const { t: $t } = useI18n();
const letterSectionsStore = useLetterSectionsStore();
const branchStore = useBranchStore();

// * Props
const props = defineProps({
    form: {
        type: Object,
        default: () => ({
            id: null,
            name: "",
            description: "",
            status: statusEnum.ACTIVE,
        }),
    },
    letterSectionId: {
        type: Number,
        default: null,
    },
});

const emit = defineEmits(["created"]);

// Estado reactivo
const loading = reactive({
    isActive: false,
});

const addButton = reactive({
    title: $t("button.add_section"),
});

const enums = reactive({
    statusEnum: statusEnum,
    statusEnumArray: {
        [statusEnum.ACTIVE]: $t("label.active"),
        [statusEnum.INACTIVE]: $t("label.inactive"),
    },
});

// const image = ref("");
const imageProperty = ref(null); // Referencia para el input de imagen
const errors = ref({});

// No funciona
const reset = () => {
    appService.modalHide();
    errors.value = {};
    props.form.id = null;
    props.form.name = "";
    props.form.description = "";
    props.form.status = statusEnum.ACTIVE;

};

// Métodos principales
const save = async () => {
    try {
        const fd = new FormData();
        fd.append("name", props.form.name);

        fd.append("description", props.form.description);

        fd.append("status", props.form.status);

        fd.append("order", props.form.order);

        if (props.form.id) {
            fd.append("id", props.form.id);
        }

        fd.forEach((value, key) => {
            console.log(`${key}: ${value}`);
        });

        loading.isActive = true;

        let res;

        if (props.form.id === null) {
            res = await letterSectionsStore.saveLetterSection(fd, branchStore.currentBranch.id);
        } else {
            res = await letterSectionsStore.updateLetterSection(fd);
        }
        if(res.status === 200 || res.status === 201){
            appService.modalHide();

            loading.isActive = false;

            alertService.successFlip(
                props.form.id === null ? 0 : 1,
                $t("menu.letter_section"),
            );

            // Reiniciar formulario
            props.form.id = null;
            props.form.name = "";
            props.form.description = "";
            props.form.status = statusEnum.ACTIVE;

            // Emitir evento personalizado
            emit("created");
            errors.value = {};
        }else{
            if(res?.response?.data?.errors){
                errors.value = res.response.data.errors;
            }
        }
        


    } catch (err) {
        loading.isActive = false;
        if (err.response && err.response.data) {
            errors.value = err.response.data.errors;
        } else {
            alertService.error(err);
        }
    }
};

const currentBranchData = computed(() => {
  return branchStore.show;
});
</script>

<template>
    <LoadingComponent :props="loading" />
    <SmModalCreateComponent v-if="currentBranchData.option != 1" :props="addButton" />

    <div id="modal" class="modal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 class="modal-title">{{ $t("menu.letter_section") }}</h3>
                <button
                    class="modal-close fa-solid fa-xmark text-xl text-slate-400 hover:text-red-500"
                    @click="reset"
                ></button>
            </div>
            <div class="modal-body">
                <form @submit.prevent="save">
                    <div class="form-row">
                        <div class="form-col-12">
                            <label for="name" class="db-field-title required">{{
                                $t("label.name")
                            }}</label>
                            <input
                                v-model="props.form.name"
                                v-bind:class="errors.name ? 'invalid' : ''"
                                type="text"
                                id="name"
                                class="db-field-control"
                            />
                            <small class="db-field-alert" v-if="errors.name">{{
                                errors.name[0]
                            }}</small>
                        </div>

                        <div class="form-col-12 sm:form-col-6">
                            <label
                                class="db-field-title required"
                                for="active"
                                >{{ $t("label.status") }}</label
                            >
                            <div class="db-field-radio-group">
                                <div class="db-field-radio">
                                    <div class="custom-radio">
                                        <input
                                            :value="enums.statusEnum.ACTIVE"
                                            v-model="props.form.status"
                                            id="active"
                                            type="radio"
                                            class="custom-radio-field"
                                        />
                                        <span class="custom-radio-span"></span>
                                    </div>
                                    <label
                                        for="active"
                                        class="db-field-label"
                                        >{{ $t("label.active") }}</label
                                    >
                                </div>
                                <div class="db-field-radio">
                                    <div class="custom-radio">
                                        <input
                                            :value="enums.statusEnum.INACTIVE"
                                            v-model="props.form.status"
                                            type="radio"
                                            id="inactive"
                                            class="custom-radio-field"
                                        />
                                        <span class="custom-radio-span"></span>
                                    </div>
                                    <label
                                        for="inactive"
                                        class="db-field-label"
                                        >{{ $t("label.inactive") }}</label
                                    >
                                </div>
                            </div>
                        </div>

                        <div class="form-col-12">
                            <label for="description" class="db-field-title">{{
                                $t("label.description")
                            }}</label>
                            <textarea
                                v-model="props.form.description"
                                v-bind:class="
                                    errors.description ? 'invalid' : ''
                                "
                                id="description"
                                class="db-field-control"
                            ></textarea>
                            <small
                                class="db-field-alert"
                                v-if="errors.description"
                                >{{ errors.description[0] }}</small
                            >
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
