<template>
  <button type="button" @click="add" data-modal="#modal"
    class="flex items-center gap-1.5 time-slot-gap h-7 px-3 rounded-2xl bg-primary-light text-primary">
    <i class="lab lab-plus"></i>
    <span class="text-xs font-semibold capitalize text-primary">{{ $t("button.add") }}</span>
  </button>
</template>

<script setup>
import { defineProps } from "vue";
import appService from "../../../../services/appService";
import { useI18n } from 'vue-i18n';

const props = defineProps(['props']);
const { t: $t } = useI18n();

const add = () => {
  appService.modalShow();
};
</script>
