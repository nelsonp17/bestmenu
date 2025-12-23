<template>
    <LoadingComponent :props="loading" />
    <SmModalCreateComponent v-on:click="this.props.isMap = true" :props="addButton" />

    <div id="modal" class="modal">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 class="modal-title">{{ $t("label.address") }}</h3>
                <button class="modal-close fa-solid fa-xmark text-xl text-slate-400 hover:text-red-500"
                    @click="reset"></button>
            </div>
            <div class="modal-body">
                <form @submit.prevent="save">
                    <div class="form-row">
                        <div class="form-col-12 map-height">
                            <MapComponent v-if="props.isMap"
                                :location="{ lat: props.form.latitude, lng: props.form.longitude }" :position="location" />
                        </div>

                        <div class="form-col-12">
                            <label for="apartment" class="db-field-title font-medium text-sm my-0">
                                {{ props.form.address }}
                            </label>
                        </div>

                        <div class="form-col-12">
                            <label for="apartment" class="db-field-title">
                                {{ $t("label.apartment") }}
                            </label>
                            <input v-model="props.form.apartment" v-bind:class="errors.apartment ? 'invalid' : ''"
                                type="text" id="apartment" class="db-field-control" />
                            <small class="db-field-alert" v-if="errors.apartment">
                                {{ errors.apartment[0] }}
                            </small>
                        </div>

                        <div class="form-col-12">
                            <label for="home" class="db-field-title required">
                                {{ $t("label.label") }}
                            </label>
                            <div class="db-field-radio-group">
                                <div class="db-field-radio">
                                    <div class="custom-radio">
                                        <input type="radio" v-on:click="
                                            this.props.status = false;
                                        this.props.form.label = $t('label.home');" v-model="props.switchLabel" id="home"
                                            :value="labelEnum.HOME" class="custom-radio-field" />
                                        <span class="custom-radio-span"></span>
                                    </div>
                                    <label for="home" class="db-field-label">{{ $t("label.home") }}</label>
                                </div>
                                <div class="db-field-radio">
                                    <div class="custom-radio">
                                        <input type="radio" v-on:click="
                                            this.props.status = false;
                                        this.props.form.label = $t('label.work');" class="custom-radio-field" v-model="props.switchLabel"
                                            id="work" :value="labelEnum.WORK" />
                                        <span class="custom-radio-span"></span>
                                    </div>
                                    <label for="work" class="db-field-label">{{ $t("label.work") }}</label>
                                </div>
                                <div class="db-field-radio">
                                    <div class="custom-radio">
                                        <input type="radio" v-on:click="
                                            this.props.status = true;
                                        this.props.form.label = '';
                                        this.errors.label = '';" class="custom-radio-field" v-model="props.switchLabel" id="other"
                                            :value="labelEnum.OTHER" />
                                        <span class="custom-radio-span"></span>
                                    </div>
                                    <label for="other" class="db-field-label">
                                        {{ $t("label.other") }}
                                    </label>
                                </div>
                            </div>
                            <small class="db-field-alert" v-if="errors.label && props.switchLabel !== labelEnum.OTHER">{{
                                errors.label[0]
                            }}</small>
                        </div>

                        <div class="form-col-12" v-if="props.status">
                            <label for="new_label" class="db-field-title required">
                                {{ $t("label.new_label") }}
                            </label>
                            <input v-model="props.form.label" v-bind:class="errors.label ? 'invalid' : ''" type="text"
                                id="new_label" class="db-field-control" />
                            <small class="db-field-alert" v-if="errors.label">
                                {{ errors.label[0] }}
                            </small>
                        </div>

                        <div class="form-col-12">
                            <div class="modal-btns">
                                <button type="button" class="modal-btn-outline modal-close" @click="reset">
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
import labelEnum from "../../../../enums/modules/labelEnum";
import SmModalCreateComponent from "../../components/buttons/SmModalCreateComponent.vue";
import LoadingComponent from "../../components/LoadingComponent.vue";
import MapComponent from "../../components/MapComponent.vue";
import appService from "../../../../services/appService";
import alertService from "../../../../services/alertService";
import { ref, reactive } from 'vue';
import { useRoute } from 'vue-router';
import { useStore } from '../../../../stores/index';

const store = useStore();
const route = useRoute();

const props = defineProps({
    props: Object,
});

const loading = reactive({
    isActive: false,
});
const addButton = reactive({
    title: $t("button.add_address"),
});
const switchLabel = ref("");
const errors = ref({});

const location = (e) => {
    props.props.form.address = e.address;
    props.props.form.latitude = e.location.lat;
    props.props.form.longitude = e.location.lng;
};
const reset = () => {
    appService.modalHide();
    store.dispatch("employeeAddress/reset").then().catch();
    errors.value = {};
    props.props.form = {
        address: "",
        apartment: "",
        latitude: "",
        longitude: "",
        label: "",
    };
    props.props.status = false;
    props.props.switchLabel = "";
    props.props.isMap = false;
};
const save = () => {
    try {
        //const tempId = this.$store.getters["employeeAddress/temp"].temp_id;
        loading.isActive = true;
        store
            .dispatch("employeeAddress/save", {
                search: props.props.search,
                form: props.props.form,
                id: route.params.id,
            })
            .then((res) => {
                appService.modalHide();
                loading.isActive = false;
                alertService.successFlip(0, $t("label.address"));
                props.props.form = {
                    address: "",
                    apartment: "",
                    latitude: "",
                    longitude: "",
                    label: "",
                };
                props.props.isMap = false;
                props.props.status = false;
                props.props.switchLabel = "";
                errors.value = {};
            })
            .catch((err) => {
                loading.isActive = false;
                errors.value = err.response.data.errors;
            });
    } catch (err) {
        loading.isActive = false;
        alertService.error(err);
    }
};

defineExpose({
    location,
    reset,
    save,
    loading,
    addButton,
    switchLabel,
    errors,
});
</script>
