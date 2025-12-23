<template>
    <!-- * Navbar Mobile -->
    <nav
        class="bg-[#EFF0F6] w-full fixed bottom-0 z-70 flex h-20 items-center dropdown-group lg:hidden justify-between px-10 md:px-16 text-sm border-t border-t-[#1f1f39] nav-container"
    >
        <router-link
            :to="{ name: 'table.menu.table' }"
            class="paper-link transition flex items-center flex-col justify-center active-route"
            active-class="active-route"
        >
            <span
                class="lab lab-search-line lab-font-size-20 text-heading"
            ></span>
            <span class="text-xs sm:text-sm leading-6 capitalize font-medium">{{
                $t("button.search")
            }}</span>
        </router-link>

        <router-link
            :to="{ name: 'reserves' }"
            class="paper-link transition flex items-center flex-col justify-center"
            active-class="active-route"
        >
            <span
                class="lab lab-calendar-line lab-font-size-20 text-heading"
            ></span>
            <span class="text-xs sm:text-sm leading-6 capitalize font-medium">{{
                $t("button.reservations")
            }}</span>
        </router-link>

        <!-- * Carrito Mobile -->
        <button
            class="webcart flex flex-col lg:hidden items-center justify-center gap-0 w-14 -rounded-t-[20px] capitalize text-sm font-medium h-14 px-3 transition absolute top-[-28px] left-1/2 transform -translate-x-1/2 text-white bg-primary rounded-full"
            :class="{
                'bg-red': subtotal > 0,
            }"
        >
            <!-- * Lector QR Mobile -->
            <button
                v-if="subtotal === 0"
                @click="toggleDropdown"
                class="header-search-submit mb-[0px] ml-0 mr-0 lg:hidden"
            >
                <v-icon
                    name="bi-qr-code"
                    class="w-[24px] h-[24px] text-[#FFF] stroke-[4px]"
                />
            </button>

            <i
                v-if="subtotal > 0"
                class="fa-solid fa-bag-shopping text-[22px]"
            />
        </button>

        <router-link
            :to="{ name: 'favorites' }"
            class="paper-link transition flex items-center flex-col justify-center active-route"
            active-class="active-route"
        >
            <v-icon
                name="oi-heart"
                scale="1.1"
                class="text-[20px] text-heading stroke-[0.05px]"
            />
            <span class="text-xs sm:text-sm leading-6 capitalize font-medium">{{
                $t("button.favorites")
            }}</span>
        </router-link>

        <router-link
            :to="{ name: 'profile' }"
            class="paper-link transition flex items-center flex-col justify-center"
            active-class="active-route"
        >
            <span
                class="lab lab-profile lab-font-size-20 text-heading font-medium"
            ></span>
            <span class="text-xs sm:text-sm leading-6 capitalize font-medium">{{
                $t("button.profile")
            }}</span>
        </router-link>
    </nav>
</template>

<script setup>
import statusEnum from "../../../enums/modules/statusEnum";
import appService from "../../../services/appService";
import LoadingComponent from "../../frontend/components/LoadingComponent.vue";
import activityEnum from "../../../enums/modules/activityEnum";
import { ref, computed, onMounted, reactive, nextTick, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { useAuthStore, useFrontendSettingStore, useFrontendLanguageStore, useTableCartStore, useGlobalStateStore, useTableDiningTableStore } from "../../../stores";

const authStore = useAuthStore();
const frontendSettingStore = useFrontendSettingStore();
const frontendLanguageStore = useFrontendLanguageStore();
const tableCartStore = useTableCartStore();
const globalStateStore = useGlobalStateStore();
const tableDiningTableStore = useTableDiningTableStore();

const { t: $t } = useI18n();

const searchItem = ref("");
const showDropdown = ref(false);
const rotateArrow180 = ref(false);
const population_and_restaurants = ref([]);
const deferredPrompt = ref(null);
const loading = reactive({
    isActive: false,
});
const enums = reactive({
    activityEnum: activityEnum,
});
const languageProps = reactive({
    paginate: 0,
    order_column: "id",
    order_type: "asc",
    status: statusEnum.ACTIVE,
});

const authInfo = computed(() => authStore.getAuthInfo);
const setting = computed(() => frontendSettingStore.lists);
const language = computed(() => frontendLanguageStore.show);
const languages = computed(() => frontendLanguageStore.lists);
const subtotal = computed(() => tableCartStore.getSubtotal);

onMounted(async () => {
    loading.isActive = true;
    try {
        const res = await frontendSettingStore.fetchLists();
        // ! No esta funcionando como debería
        // console.log(res.data);
        let defaultLanguage = res.data.data.site_default_language;
        const globalState = globalStateStore.lists;

        if (globalState.language_id > 0) {
            defaultLanguage = globalState.language_id;
        }

        await frontendLanguageStore.fetchLists(languageProps);

        const languageRes = await frontendLanguageStore.fetchShow(defaultLanguage);
        // console.log(languageRes);
        $i18n.locale = languageRes.data.data.code;
        await globalStateStore.init({
            language_code: languageRes.data.data.code,
        });

        nextTick(async () => {
            try {
                const tableRes = await tableDiningTableStore.fetchShow();
                await tableCartStore.initTable(tableRes.data.data);
            } catch (err) {
                console.error(err);
            }
        });

        loading.isActive = false;
    } catch (err) {
        loading.isActive = false;
        console.error(err);
    }
});

const sendFilter = () => {
    // TODO: Migrar cuando el store filter esté disponible en Pinia
    // this.$store.dispatch("filter/save", this.select);
    console.warn("Filter store not migrated to Pinia yet");
};

const closeDropdown = () => {
    // Accede al método 'toggleDropdown' del componente hijo a través de la referencia 'dropdown'
    this.$refs.dropdown.closeSelector();
};

const toggleDropdown = () => {
    showDropdown.value = !showDropdown.value;
    // this.lugarEspecifico = true;
    // if (this.showDropdown) {
    //     this.list();
    // }
    nextTick(() => {
        if (showDropdown.value) {
            this.$refs.searchInput.focus();
        }
    });

    setTimeout(() => {
        rotateArrow180.value = !rotateArrow180.value;
    }, 100);
};

const changeLanguage = async (id, code) => {
    let defaultLanguage = id;
    try {
        await globalStateStore.set({
            language_id: id,
            language_code: code,
        });
        const res = await frontendLanguageStore.fetchShow(id);
        $i18n.locale = res.data.data.code;
    } catch (err) {
        console.error(err);
    }
};

const currencyFormat = (amount, decimal, currency, position) => {
    return appService.currencyFormat(
        amount,
        decimal,
        currency,
        position
    );
};
const search = () => {
    // TODO: Migrar cuando el store filter esté disponible en Pinia
    // this.$store.dispatch("filter/save", this.select);
    console.warn("Filter store not migrated to Pinia yet");

    if (
        typeof searchItem.value !== "undefined" &&
        searchItem.value !== ""
    ) {
        this.$router.push({
            name: "table.search",
            query: { s: searchItem.value },
        });
        searchItem.value = "";
    }
};

const searchReset = () => {
    searchItem.value = "";
};

</script>

<style scoped>
.bg-red {
    background-color: #ef4444;
}

.active-route:active {
    color: #1772FF;
}
</style>
