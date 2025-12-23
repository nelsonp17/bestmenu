<template>
    <LoadingComponent :props="loading" />

    <div class="db-card db-tab-div active">
        <div class="db-card-header border-none">
            <h3 class="db-card-title">{{ $t("menu.menu_food_attributes") }}</h3>
            <div class="db-card-filter">
                <TableLimitComponent :method="list" :search="props.search" :page="paginationPage" />
                <MenuFoodAttributeCreateComponent :props="props" />
            </div>
        </div>

        <div class="db-table-responsive">
            <table class="db-table stripe">
                <thead class="db-table-head">
                    <tr class="db-table-head-tr">
                        <th class="db-table-head-th">{{ $t("label.name") }}</th>
                        <th class="db-table-head-th">
                            {{ $t("label.status") }}
                        </th>
                        <th class="db-table-head-th">
                            {{ $t("label.action") }}
                        </th>
                    </tr>
                </thead>
                <tbody class="db-table-body" v-if="menuFoodAttributes.length > 0">
                    <tr class="db-table-body-tr" v-for="menuFoodAttribute in menuFoodAttributes" :key="menuFoodAttribute">
                        <td class="db-table-body-td">
                            {{ menuFoodAttribute.name }}
                        </td>
                        <td class="db-table-body-td">
                            <span :class="statusClass(menuFoodAttribute.status)">
                                {{
                                    enums.statusEnumArray[menuFoodAttribute.status]
                                }}
                            </span>
                        </td>
                        <td class="db-table-body-td">
                            <div class="flex justify-start items-center sm:items-start sm:justify-start gap-1.5">
                                <SmModalEditComponent @click="edit(menuFoodAttribute)" />
                                <SmDeleteComponent @click="destroy(menuFoodAttribute.id)" />
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-6">
            <PaginationSMBox :pagination="pagination" :method="list" />
            <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                <PaginationTextComponent :props="{ page: paginationPage }" />
                <PaginationBox :pagination="pagination" :method="list" />
            </div>
        </div>
    </div>
</template>
<script setup>
import { ref, reactive, computed, onMounted } from "vue";
import { useI18n } from 'vue-i18n';
import LoadingComponent from "../../components/LoadingComponent.vue";
import MenuFoodAttributeCreateComponent from "./MenuFoodAttributeCreateComponent.vue";
import alertService from "../../../../services/alertService";
import PaginationTextComponent from "../../components/pagination/PaginationTextComponent.vue";
import PaginationBox from "../../components/pagination/PaginationBox.vue";
import PaginationSMBox from "../../components/pagination/PaginationSMBox.vue";
import appService from "../../../../services/appService";
import statusEnum from "../../../../enums/modules/statusEnum";
import TableLimitComponent from "../../components/TableLimitComponent.vue";
import SmDeleteComponent from "../../components/buttons/SmDeleteComponent.vue";
import SmModalEditComponent from "../../components/buttons/SmModalEditComponent.vue";
import { useMenuFoodAttributeStore } from "@/stores/menuFoodAttribute"; // Assuming store is named menuFoodAttributeStore.js or similar in @/stores

const { t } = useI18n();

// Pinia store
const menuFoodAttributeStore = useMenuFoodAttributeStore();

// Reactive state (equivalent to data())
const loading = reactive({
    isActive: false,
});

const enums = { // This doesn't need to be reactive as its content is static after init
    statusEnum: statusEnum,
    statusEnumArray: {
        [statusEnum.ACTIVE]: t("label.active"),
        [statusEnum.INACTIVE]: t("label.inactive"),
    },
};

// This was a data property named 'props' in the original component.
// It's used internally and passed to MenuFoodAttributeCreateComponent.
const props = reactive({
    form: {
        name: "",
        status: statusEnum.ACTIVE,
    },
    search: {
        paginate: 1,
        page: 1,
        per_page: 10,
        order_column: "id",
        order_type: "desc",
    },
});

// Computed properties
const menuFoodAttributes = computed(() => menuFoodAttributeStore.lists);
const pagination = computed(() => menuFoodAttributeStore.pagination);
const paginationPage = computed(() => menuFoodAttributeStore.page);

// Methods
const statusClass = (status) => {
    return appService.statusClass(status);
};

const textShortener = (text, number = 30) => {
    return appService.textShortener(text, number);
};

const list = (page = 1) => {
    loading.isActive = true;
    props.search.page = page;
    // Assuming the Pinia action to fetch lists is named `fetchLists`
    // based on other similar components and Vuex action `lists`.
    menuFoodAttributeStore.fetchLists(props.search)
        .then(() => {
            loading.isActive = false;
        })
        .catch(() => {
            loading.isActive = false;
        });
};

const edit = (menuFoodAttribute) => {
    appService.modalShow();
    loading.isActive = true; // Kept from original, though it's set to false immediately after
    menuFoodAttributeStore.edit(menuFoodAttribute.id); // This is likely synchronous or updates store state
    props.form = {
        name: menuFoodAttribute.name,
        status: menuFoodAttribute.status,
    };
    loading.isActive = false;
};

const destroy = (id) => {
    appService
        .destroyConfirmation()
        .then(() => { // res from destroyConfirmation is not used in original
            try {
                loading.isActive = true;
                menuFoodAttributeStore.destroy({
                    id: id,
                    search: props.search,
                })
                .then(() => { // res from destroy action is not used in original
                    loading.isActive = false;
                    alertService.successFlip(
                        null,
                        t("menu.menu_food_attributes")
                    );
                    // Note: Original logic does NOT refetch the list here. Preserving that.
                })
                .catch((err) => {
                    loading.isActive = false;
                    alertService.error(err.response.data.message); // Preserved original error handling
                });
            } catch (err) { // Catches synchronous errors from code before .then/.catch
                loading.isActive = false;
                alertService.error(err.response.data.message); // Preserved original error handling
            }
        })
        .catch(() => { // err from destroyConfirmation (user cancellation) is not used in original
            loading.isActive = false; // Original sets loading to false if confirmation is cancelled.
        });
};

// Lifecycle hooks
onMounted(() => {
    list();
});

</script>
