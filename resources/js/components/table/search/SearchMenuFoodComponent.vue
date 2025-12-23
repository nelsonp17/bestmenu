<script setup>
import MenuFoodComponent from "../components/MenuFoodComponent.vue";
import itemDesignEnum from "../../../enums/modules/itemDesignEnum";
import statusEnum from "../../../enums/modules/statusEnum";
import alertService from "../../../services/alertService";
import LoadingComponent from "../components/LoadingComponent.vue";
import { useI18n } from 'vue-i18n';
import { computed, reactive, watch, onMounted } from "vue";
import { useFrontendMenuFoodStore } from '../../../stores/index.js';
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
    order_column: "id",
    order_type: "asc",
    name: "",
    status: statusEnum.ACTIVE,
});

const frontendMenuFoodStore = useFrontendMenuFoodStore();

const menuFoods = computed(() => frontendMenuFoodStore.lists);

const searMenuFoods = () => {
    if (
        typeof route.query.s !== "undefined" &&
        route.query.s !== ""
    ) {
        search.name = route.query.s;
        loading.isActive = true;
        frontendMenuFoodStore.fetchLists(search)
            .then(() => {
                loading.isActive = false;
            })
            .catch((err) => {
                loading.isActive = false;
                alertService.error(err.response.data.message);
            });
    }
};

onMounted(() => {
    if (
        typeof route.query.s !== "undefined" &&
        route.query.s !== ""
    ) {
        search.name = route.query.s;
        loading.isActive = true;
        frontendMenuFoodStore.fetchLists(search)
            .then(() => {
                loading.isActive = false;
            })
            .catch(() => {
                loading.isActive = false;
            });
    }
});

watch(
    () => route.query.s,
    () => {
        searMenuFoods();
    }
);

defineOptions({
    name: "SearchMenuFoodComponent",
    components: {
        MenuFoodComponent,
        LoadingComponent,
    },
});
</script>

<template>
    <LoadingComponent :props="loading" />
    <section class="mb-16 mt-8">
        <div class="container">
            <div
                class="mb-6 flex flex-col items-center justify-between gap-4 sm:flex-row"
            >
                <h2
                    class="text-center text-[26px] font-semibold capitalize leading-[40px] text-primary sm:text-left"
                >
                    {{ search.name }} hola 2
                </h2>
                <div class="flex items-center gap-3" v-if="search.name">
                    <button
                        type="button"
                        class="lab lab-row-vertical lab-font-size-20 text-xl"
                        @click="itemProps.design = itemDesignEnum.LIST"
                        :class="
                            itemProps.design === itemDesignEnum.LIST
                                ? 'text-heading'
                                : 'text-[#A0A3BD]'
                        "
                    ></button>
                    <button
                        type="button"
                        class="lab lab-element-3 lab-font-size-20 text-xl"
                        @click="itemProps.design = itemDesignEnum.GRID"
                        :class="
                            itemProps.design === itemDesignEnum.GRID
                                ? 'text-heading'
                                : 'text-[#A0A3BD]'
                        "
                    ></button>
                </div>
            </div>

            <MenuFoodComponent
                :items="menuFoods"
                :type="itemProps.type"
                :design="itemProps.design"
            />
        </div>
    </section>
</template>
