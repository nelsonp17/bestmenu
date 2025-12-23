<template>
    <OfferMenuFoodCreateComponent :props="offerProps" />
    <br><br>
    <div class="db-card" v-if="offerMenuFoods.length > 0">
        <div class="db-table-responsive">
            <table class="db-table stripe">
                <thead class="db-table-head">
                    <tr class="db-table-head-tr">
                        <th class="db-table-head-th">{{ $t("label.name") }}</th>
                        <th class="db-table-head-th">{{ $t("label.price") }}</th>
                        <th class="db-table-head-th">{{ $t("label.status") }}</th>
                        <th class="db-table-head-th">{{ $t("label.action") }}</th>
                    </tr>
                </thead>
                <tbody class="db-table-body" v-if="offerMenuFoods.length > 0">
                    <tr class="db-table-body-tr" v-for="offerMenuFood in offerMenuFoods" :key="offerMenuFood">
                        <td class="db-table-body-td">
                            {{ offerMenuFood.offer_menu_food_name }}
                        </td>
                        <td class="db-table-body-td">
                            {{ offerMenuFood.offer_menu_food_flat_price }}
                        </td>
                        <td class="db-table-body-td">
                            <span :class="statusClass(offerMenuFood.offer_menu_food_status)">
                                {{ enums.statusEnumArray[offerMenuFood.offer_menu_food_status] }}
                            </span>
                        </td>
                        <td class="db-table-body-td">
                            <SmIconDeleteComponent @click="destroy(offerMenuFood.id)" />
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import SmSidebarModalCreateComponent from "../../components/buttons/SmSidebarModalCreateComponent.vue";
import alertService from "../../../../services/alertService";
import statusEnum from "../../../../enums/modules/statusEnum";
import appService from "../../../../services/appService";
import SmIconDeleteComponent from "../../components/buttons/SmIconDeleteComponent.vue";
import SmIconModalEditComponent from "../../components/buttons/SmIconModalEditComponent.vue";
import OfferMenuFoodCreateComponent from "./OfferMenuFoodCreateComponent.vue";
import { reactive, computed, onMounted } from "vue";
import { useI18n } from "vue-i18n";
import { useStore } from "vuex";

const { t: $t } = useI18n();
const store = useStore();

const props = defineProps({
    offer: { type: Number },
});

const loading = reactive({
    isActive: false
});

const enums = reactive({
    statusEnum: statusEnum,
    statusEnumArray: {
        [statusEnum.ACTIVE]: $t("label.active"),
        [statusEnum.INACTIVE]: $t("label.inactive"),
    },
});

const offerProps = reactive({
    id: props.offer,
    form: {
        menu_food_id: null,
    },
    search: {
        id: props.offer,
        paginate: 0,
        order_column: 'id',
        order_type: 'desc',
    }
});

const offerMenuFoods = computed(() => {
    return store.getters['offerMenuFood/lists'];
});

onMounted(() => {
    list();
});

const statusClass = (status) => {
    return appService.statusClass(status);
};

const list = () => {
    loading.isActive = true;
    store.dispatch("offerMenuFood/lists", offerProps.search).then((res) => {
        loading.isActive = false;
    }).catch((err) => {
        loading.isActive = false;
    });
};

const destroy = (id) => {
    appService.destroyConfirmation().then((res) => {
        try {
            loading.isActive = true;
            store.dispatch('offerMenuFood/destroy', { offer: props.offer, id: id, search: offerProps.search }).then((res) => {
                loading.isActive = false;
                alertService.successFlip(null, $t('label.menu_food'));
            }).catch((err) => {
                loading.isActive = false;
                alertService.error(err.response.data.message);
            })
        } catch (err) {
            loading.isActive = false;
            alertService.error(err.response.data.message);
        }
    }).catch((err) => {
        loading.isActive = false;
    });
};
defineOptions({
    name: "OfferMenuFoodListComponent",
    components: {
        OfferMenuFoodCreateComponent, SmSidebarModalCreateComponent, SmIconModalEditComponent, SmIconDeleteComponent
    },
});
</script>
