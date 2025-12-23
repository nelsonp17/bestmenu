<template>
    <button type="button" @click="add" data-modal="#modal" class="db-btn h-[37px] text-white bg-primary">
        <i class="lab lab-add-circle-line"></i>
        <span>{{ propsData.title }}</span>
    </button>
</template>

<script setup>
import { defineProps } from 'vue';
import appService from "../../../../services/appService";

const props = defineProps({
    props: {
        type: Object,
        required: true
    }
});

const { props: propsData } = props;

const add = () => {
    appService.modalShow();
};
</script>
