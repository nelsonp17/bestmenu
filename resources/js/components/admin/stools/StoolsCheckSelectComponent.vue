<template @click="toggleDropdown">
    <!-- <span>{{ waiterNames }}</span>
    <span>{{ selectedItem }}</span> -->

    <div class="relative">
        <div
            class="flex items-center justify-between db-field-control f-b-custom-select"
            :class="{ 'border-[#DCEAFF] rounded-b-none': showDropdown }"
            @click="toggleDropdown"
        >
            <!-- <span class="mr-2">{{ total === 0 ? "--" : selectedItem }}</span> -->

            <span class="mr-2 selected-names">{{ selectedNames || "--" }}</span>

            <span
                class="icon arrow-downward"
                :class="{ 'rotate-180': showDropdown }"
            ></span>
        </div>
        <transition name="fade">
            <div
                v-show="showDropdown"
                class="absolute top-0 left-0 w-full z-50 mt-[39px] overflow-hidden rounded-md rounded-t-none bg-white border-[1px] border-[#DCEAFF]"
            >
                <ul class="list-none p-0">
                    <li
                        class="cursor-pointer hover:bg-gray-100 p-2 flex items-center"
                        v-for="item in diningTableWaiter"
                        :key="item.id"
                        @click.stop="toggleItemSelection(item.id)"
                    >
                        <input
                            type="checkbox"
                            :checked="selectedItem.includes(item.id)"
                            class="mr-2"
                        />
                        {{ item.name }}
                    </li>
                </ul>
            </div>
        </transition>
    </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';

const props = defineProps({
    diningTableWaiter: {
        type: Array,
        default: () => [],
    },
    waiterNames: {
        type: Array,
        default: () => [],
    },
});

const selectedItem = ref([]);
const total = ref(0);
const showDropdown = ref(false);
const lugarEspecifico = ref(false);

const selectedNames = computed(() => {
    if (!selectedItem.value.length) {
        selectedItem.value = props.waiterNames;
    }

    return selectedItem.value
        .map((id) => {
            const item = props.diningTableWaiter.find(item => item.id === id);
            return item ? item.name : "";
        })
        .join(", ");
});

const emit = defineEmits(['updateSelection']);

const toggleItemSelection = (item) => {
    const index = selectedItem.value.indexOf(item);
    if (index > -1) {
        selectedItem.value.splice(index, 1);
    } else {
        selectedItem.value.push(item);
    }
    emit("updateSelection", selectedItem.value);
};

const toggleDropdown = () => {
    showDropdown.value = !showDropdown.value;
    lugarEspecifico.value = true;
};

const closeSelector = () => {
    if (lugarEspecifico.value) {
        lugarEspecifico.value = false;
        return;
    }

    showDropdown.value = false;
};

const resetCheckSelect = () => {
    showDropdown.value = false;
    selectedItem.value = [];
    total.value = 0;
};

// watch(
//     () => props.waiterNames,
//     (newWaiterNames) => {
//         selectedItem.value = newWaiterNames;
//     },
//     { immediate: true }
// );
</script>

<style scoped>
.rotate-180 {
    transform: rotate(180deg);
}

.selected-names {
    white-space: nowrap;
    overflow: auto;
    scrollbar-width: none; /* Para Firefox */
    -ms-overflow-style: none;
}

.selected-names::-webkit-scrollbar {
    display: none; /* Para Chrome, Safari y Opera */
}
</style>
