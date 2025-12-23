<template>
    <LoadingComponent :props="loading" />
    <div class="db-card">
        <div class="db-card-header">
            <h3 class="db-card-title">{{ $t("menu.table_area") }}</h3>
        </div>
        <div class="db-card-body">
            <div class="row">
                <div class="col-12 sm:col-5">
                    <img class="db-image" alt="category" :src="zone.thumb" />
                </div>
                <div class="col-12 sm:col-7 md:pl-8">
                    <h3
                        class="text-lg font-medium capitalize mb-2 text-paragraph"
                    >
                        {{ zone.name }}
                    </h3>
                    <label
                        class="db-badge mb-3"
                        :class="statusClass(zone.status)"
                    >
                        {{ enums.statusEnumArray[zone.status] }}
                    </label>
                    <p class="db-light-text">
                        {{ zone.description }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import LoadingComponent from "../../components/LoadingComponent.vue";
import statusEnum from "../../../../enums/modules/statusEnum";
import appService from "../../../../services/appService";
import { useZonesTableStore } from "@/stores/zonesTable";
import { ref, reactive, computed, onMounted } from "vue";
import { useI18n } from "vue-i18n";
import { useRoute } from "vue-router";

const { t: $t } = useI18n();
const route = useRoute();
const zonesTableStore = useZonesTableStore();

const loading = reactive({
    isActive: false,
});

const enums = reactive({
    statusEnum: statusEnum,
    statusEnumArray: {
        [statusEnum.ACTIVE]: $t("label.active"),
        [statusEnum.INACTIVE]: $t("label.inactive"),
    },
});

const zone = computed(() => {
    return zonesTableStore.show;
});

onMounted(() => {
    loading.isActive = true;
    zonesTableStore
        .fetchShow(route.params.id)
        .then((res) => {
            loading.isActive = false;
        })
        .catch((error) => {
            loading.isActive = false;
        });
});

const statusClass = (status) => {
    return appService.statusClass(status);
};
</script>
