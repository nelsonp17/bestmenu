<script setup>
// Importaciones de Vue
import { ref, reactive, computed, onMounted } from "vue";

// Importaciones de plugins
import { useI18n } from "vue-i18n";
import { useRoute } from "vue-router";

// Importaciones de componentes
import LoadingComponent from "../../components/LoadingComponent.vue";

// Importaciones de enums y servicios
import statusEnum from "../../../../enums/modules/statusLetterSectionsEnum";
import appService from "../../../../services/appService";

import { useLetterSectionsStore } from "@/stores";

// Inicialización de i18n y Vuex store
const { t: $t } = useI18n();
const letterSectionsStore = useLetterSectionsStore();

// Estado reactivo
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

const route = useRoute();

// Computed
const letterSection = computed(() => letterSectionsStore.show);

// Montado
onMounted(async () => {
    loading.isActive = true;
    try {
        await letterSectionsStore.getLetterSectionById(
            route.params.id,
        );
    } catch (error) {
        console.error(error);
    } finally {
        loading.isActive = false;
    }
});
// Métodos
const statusClass = (status) => {
    return appService.statusClassLetterSections(status);
};
</script>

<template>
    <LoadingComponent :props="loading" />
    <div class="db-card">
        <div class="db-card-header">
            <h3 class="db-card-title">{{ $t("menu.letter_section") }}</h3>
        </div>
        <div class="db-card-body">
            <div class="row">
                <!-- <div class="col-12 sm:col-5" v-if="letterSection.image">
                    <img
                        class="db-image"
                        alt="category"
                        :src="letterSection.image"
                    />
                </div> -->
                <div class="col-12 sm:col-7 md:pl-8">
                    <h3
                        class="mb-2 text-lg font-medium capitalize text-paragraph"
                    >
                        {{ letterSection.name }}
                    </h3>
                    <label
                        class="db-badge mb-3"
                        :class="statusClass(letterSection.status)"
                    >
                        {{ enums.statusEnumArray[letterSection.status] }}
                    </label>
                    <p class="db-light-text">
                        {{ letterSection.description }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</template>
