<script setup>
import { defineProps, computed } from "vue";
import appService from "../../../../services/appService";

const props = defineProps({
  props: {
    type: Object,
    required: true,
  },
  drawerId: {
    type: String,
    default: "#sidebar",
  },
});

const { props: propsData } = props;

const drawerId = computed(() => props.drawerId);

const addButton = () => {
  appService.sideDrawerShow(drawerId.value);
};
</script>

<template>
  <button
    :data-drawer="drawerId"
    class="db-btn h-[37px] bg-primary text-white"
    @click="addButton"
  >
    <i class="lab lab-add-circle-line"></i>
    <span>{{ propsData.title }}</span>
  </button>
</template>
