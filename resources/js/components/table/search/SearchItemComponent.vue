<template>
    <LoadingComponent :props="loading" />
    <section class="mb-16 mt-8 min-h-screen">
        <div class="container">
            <div class="flex gap-4 flex-col sm:flex-row items-center justify-between mb-6">
                <h2 class="capitalize text-[26px] leading-[40px] font-semibold text-center sm:text-left text-primary">
                    {{ search.name }} etiqueta
                </h2>
                <div class="flex items-center gap-3" v-if="search.name">
                    <button type="button" class="lab lab-row-vertical lab-font-size-20 text-xl"
                        @click="itemProps.design = itemDesignEnum.LIST"
                        :class="itemProps.design === itemDesignEnum.LIST ? 'text-heading' : 'text-[#A0A3BD]'"></button>
                    <button type="button" class="lab lab-element-3 lab-font-size-20 text-xl"
                        @click="itemProps.design = itemDesignEnum.GRID"
                        :class="itemProps.design === itemDesignEnum.GRID ? 'text-heading' : 'text-[#A0A3BD]'"></button>
                </div>
            </div>
            <ItemComponent :items="items" :type="itemProps.type" :design="itemProps.design" />
        </div>
    </section>
</template>

<script setup>
import ItemComponent from "../components/ItemComponent.vue";
import itemDesignEnum from "../../../enums/modules/itemDesignEnum";
import statusEnum from "../../../enums/modules/statusEnum";
import alertService from "../../../services/alertService";
import LoadingComponent from "../components/LoadingComponent.vue";
import { useI18n } from 'vue-i18n';
import { computed, reactive, watch, onMounted } from "vue";
import { useFrontendItemStore } from '../../../stores/index.js';
import { useRoute } from 'vue-router';

const { t: $t } = useI18n();
const route = useRoute();

const loading = reactive({
    isActive: false,
});

const itemProps = reactive({
    design: itemDesignEnum.LIST,
    type: null,
});

const search = reactive({
    paginate: 0,
    order_column: 'id',
    order_type: 'asc',
    name: "",
    status: statusEnum.ACTIVE,
});

const frontendItemStore = useFrontendItemStore();

const items = computed(() => frontendItemStore.lists);

const searItems = () => {
    if (typeof route.query.s !== "undefined" && route.query.s !== "") {
        search.name = route.query.s;
        loading.isActive = true;
        frontendItemStore.fetchLists(search).then(() => {
            loading.isActive = false;
        }).catch((err) => {
            loading.isActive = false;
            alertService.error(err.response.data.message);
        });
    }
}

onMounted(() => {
    if (typeof route.query.s !== "undefined" && route.query.s !== "") {
        search.name = route.query.s;
        loading.isActive = true;
        frontendItemStore.fetchLists(search).then(() => {
            loading.isActive = false;
        }).catch(() => {
            loading.isActive = false;
        });
    }
});

watch(
    () => route.query.s,
    () => {
        searItems();
    }
);

defineOptions({
    name: "SearchItemComponent",
    components: {
        ItemComponent,
        LoadingComponent
    },
});
</script>
