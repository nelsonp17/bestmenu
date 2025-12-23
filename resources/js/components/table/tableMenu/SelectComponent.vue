<template>
    <div class="col-5 md:col-6 relative p-right pr-1 pl-1">
        <div
            class="flex items-center justify-between db-field-control f-b-custom-select cursor-pointer bg-[#F7F7FC] select-none relative"
            :class="{ 'border-[#DCEAFF]': showDropdown }"
            @click="toggleDropdown"
        >
            <span
                class="text-sm font-normal text-heading"
                >{{ displayTitle ? displayTitle : title }}</span
            >

            <span
                class="icon arrow-downward ml-2"
                :class="{ 'rotate-180': showDropdown }"
            ></span>
        </div>

        <!-- * Modal -->
        <transition name="fade" @click.stop="noClose">
            <div
                v-show="showDropdown"
                class="absolute top-2 right-0 md:right-0 lg:right-0 w-auto md:w-full z-50 mt-[48px] overflow-hidden rounded-md bg-white border-[1px] border-[#DCEAFF]"
            >
                <form
                    @submit.prevent="filter"
                    class="p-2 flex flex-col w-[200px] md:w-full lg:w-full"
                >
                    <div class="flex">
                        <div class="form-col-12 sm:form-col-6">
                            <label
                                class="db-field-title required"
                                for="table_number"
                                >{{ $t("label.minimum") }}</label
                            >
                            <input
                                class="db-field-control"
                                type="number"
                                id="table_number"
                                v-model="minimum"
                                ref="searchInput"
                                @input="limitInputMin"
                            />
                        </div>
                        <div class="form-col-12 sm:form-col-6">
                            <label
                                for="table_number"
                                class="db-field-title required"
                                >{{ $t("label.maximum") }}</label
                            >
                            <input
                                type="number"
                                id="table_number"
                                class="db-field-control"
                                v-model="maximum"
                                @input="limitInputMax"
                            />
                        </div>
                    </div>

                    <div class="flex justify-center items-center p-2">
                        <button
                            type="submit"
                            class="product-card-grid-cart-btn add-btn px-4"
                        >
                            <span class="text-xs text-primary transition">{{
                                $t("button.filter")
                            }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </transition>
    </div>
</template>

<script setup>
import { ref, reactive, computed } from "vue";
import { useI18n } from 'vue-i18n';

const { t: $t } = useI18n()

const props = defineProps({
    title: String,
});

const displayTitle = ref("");
const showDropdown = ref(false);
const minimum = ref("");
const maximum = ref("");
const searchInput = ref(null);

const emit = defineEmits(['filter']);

const limitInputMin = () => {
    if (minimum.value > 999) {
        minimum.value = 999;
    }
    if (minimum.value < 0) {
        minimum.value = 0;
    }
};

const limitInputMax = () => {
    if (maximum.value > 999) {
        maximum.value = 999;
    }
    if (maximum.value < 0) {
        maximum.value = 999;
    }
};

const filter = () => {
    showDropdown.value = false;
    displayTitle.value = computedTitle.value;
    emit('filter', { minimum: minimum.value, maximum: maximum.value });
};

const toggleDropdown = () => {
    showDropdown.value = !showDropdown.value;

    if (showDropdown.value) {
        setTimeout(() => {
            searchInput.value.focus();
        }, 0);
    }
};

const noClose = () => {
    // Prevent click from closing dropdown
};

const closeSelector = () => {
    showDropdown.value = false;
};

const computedTitle = computed(() => {
    if (!minimum.value && !maximum.value) return props.title;
    return minimum.value + " €" + " - " + maximum.value + " €";
});

defineOptions({
    name: "SelectComponent",
});
</script>

<style scoped>
.rotate-180 {
    transform: rotate(180deg);
}

@media (min-width: 600px) {
    .p-right {
        padding-right: 4px;
    }
}
</style>
