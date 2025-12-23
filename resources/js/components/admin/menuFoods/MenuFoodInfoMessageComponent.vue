<template>
    <button class="db-table-action">
        <span class="text-primary">{{ menuFood.length }}</span>

        <div
            class="db-tooltip text-start z-10 absolute"
            v-show="menuFood.length > 0"
            :style="{
                top: `-${tooltipTop}px`,
            }"
        >
            <div
                v-for="(menu, menuIndex) in menuFood"
                :key="menuIndex"
            >
                <p>
                    <b>Nombre: </b>
                    <span class="text-primary">{{ menu.name }}</span>
                    <b v-show="menu.flat_price > 0"> | Precio Extra: </b>
                    <span v-show="menu.flat_price > 0" class="text-primary">
                        {{ menu.flat_price }}
                    </span>
                </p>
                <!-- <br /> -->
            </div>
        </div>
    </button>
</template>

<script setup>
import { ref, onMounted } from "vue";

const props = defineProps({
    menuFood: Object,
});

const tooltipTop = ref(25);

onMounted(() => {
    if (props.menuFood.length > 0) {
        tooltipTop.value = tooltipTop.value * props.menuFood.length;
        if (props.menuFood.length >= 10) {
            tooltipTop.value = tooltipTop.value - props.menuFood.length * 10;
        } else if (props.menuFood.length >= 5) {
            tooltipTop.value = tooltipTop.value - props.menuFood.length * 5;
        } else if (props.menuFood.length >= 0) {
            tooltipTop.value = tooltipTop.value - props.menuFood.length * 1;
        }
        console.log(tooltipTop.value);
    }
});
</script>
