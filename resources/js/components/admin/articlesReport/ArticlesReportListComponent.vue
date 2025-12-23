<template>
    <LoadingComponent :props="loading" />
    <div class="col-12">
        <div class="mb-3 mt-4">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex gap-6" aria-label="Tabs">
                    <button
                        @click="openTab = 1"
                        class="shrink-0 border-b-2 border-transparent px-1 pb-4 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700"
                        :class="{ 'tab-p-active': openTab === 1 }"
                    >
                        {{ $t("menu.items_report_letter") }}
                    </button>

                    <button
                        @click="openTab = 2"
                        class="shrink-0 border-b-2 border-transparent px-1 pb-4 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700"
                        :class="{ 'tab-p-active': openTab === 2 }"
                    >
                        {{ $t("menu.menu_foods_report") }}
                    </button>
                </nav>
            </div>
        </div>

        <div v-show="openTab === 1" class="transition-all duration-300">
             <ItemListComponent :list="listItems" :search="props.items.search" :form="props.items.form" :loading="loading" :xls="xls" />
        </div>

        <div v-show="openTab === 2" class="transition-all duration-300">
             <MenuListComponent :list="listMenu" :search="props.menu.search" :form="props.menu.form" :loading="loading" :xls="xls" />
        </div>
    </div>
</template>
<script setup>
import ItemListComponent from "./ItemListComponent.vue";
import MenuListComponent from "./MenuListComponent.vue";
import LoadingComponent from "../components/LoadingComponent.vue";
import { useArticlesReport } from "@/stores/articlesReport";
import { useGlobalStateStore } from "@/stores";
import { useI18n } from "vue-i18n";

const { t: $t } = useI18n();
import { ref, reactive, onMounted } from "vue";
import { export_articles } from "@/api/xls.js";
import { handleClickXLS } from "@/tools/utils.js";

const articlesReport = useArticlesReport();
const globalState = useGlobalStateStore();
const loading = reactive({ isActive: false });
const openTab = ref(1);
const items = ref([]);
const menu = ref([]);
const nameListItem = ref([]);
const nameListMenu = ref([]);
const props = reactive({
    items: {
        form: {
            date: null,
        },
        search: {
            paginate: 1,
            page: 1,
            per_page: 10,
            order_column: "id",
            name: null,
            from_date: "",
            to_date: "",
        },
    },
    menu: {
        form: {
            date: null,
        },
        search: {
            paginate: 1,
            page: 1,
            per_page: 10,
            order_column: "id",
            name: null,
            from_date: "",
            to_date: "",
        },
    },
});

// methods
const init = async () => {
    globalState.isLoading = true;
    items.value = await articlesReport.getItems(props.items.search);
    menu.value = await articlesReport.getMenu(props.menu.search);
    nameListItem.value = await articlesReport.getNameListItems();
    nameListMenu.value = await articlesReport.getNameListMenu();
    globalState.isLoading = false;
};
const listItems = async (page = 1) => {
    globalState.isLoading = true;
    loading.isActive = true;
    props.items.search.page = page;
    await articlesReport.getNameListItems()
    await articlesReport.getItems(props.items.search)
    loading.isActive = false;
    globalState.isLoading = false;
}
const listMenu = async (page = 1) => {
    globalState.isLoading = true;
    loading.isActive = true;
    props.menu.search.page = page;
    await articlesReport.getNameListMenu()
    await articlesReport.getMenu(props.menu.search)
    loading.isActive = false;
    globalState.isLoading = false;
}

onMounted(async () => {
    try {
        globalState.isLoading = true;
        loading.isActive = true;
        await init();
        loading.isActive = false;
        props.items.search.page = 1;
        props.menu.search.page = 1;
    } catch (error) {
        // console.error(error);
    } finally {
        globalState.isLoading = false;
    }
});

const xls = async () => {
    globalState.isLoading = true;
    const params = {
        paginate: [props.items.search.paginate, props.menu.search.paginate],
        page: [props.items.search.page, props.menu.search.page],
        per_page: [props.items.search.per_page, props.menu.search.per_page],
        order_column: [props.items.search.order_column, props.menu.search.order_column],
    }
    if(props.items.search.name && props.menu.search.name){
        params['name'] = [props.items.search.name, props.menu.search.name];
    }
    if(props.items.search.from_date && props.menu.search.from_date){
        params['from_date'] = [props.items.search.from_date, props.menu.search.from_date];
        params['to_date'] = [props.items.search.to_date, props.menu.search.to_date];
    }
    await handleClickXLS(
        loading,
        $t("menu.items_report_letter"), // file_name
        async () => await export_articles(params),
        $t("error.response_not_found"), // en caso de error
    );
    globalState.isLoading = false;
};
</script>
<style>
.tab-p-active {
    @apply shrink-0 border-b-2 border-sky-500 px-1 pb-4 text-sm font-medium text-sky-600;
}
</style>
