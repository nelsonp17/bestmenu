<template>
    <button data-drawer="#sidebar" class="db-btn h-[37px] text-white bg-primary" @click="addButton">
        <span>{{ $t("button.deliveries") }}</span>
    </button>
</template>

<script setup>
import { defineProps } from 'vue';
import appService from "../../../../services/appService";

const props = defineProps({
    sideDrawer: String
});

const addButton = () => {
    appService.sideDrawerShow(props.sideDrawer);
}
</script>
