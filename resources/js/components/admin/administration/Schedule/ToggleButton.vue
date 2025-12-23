<script setup>
import { ref, watch, defineProps, defineEmits } from "vue";

const props = defineProps({
  modelValue: Boolean,
  activeLabel: {
    type: String,
    required: true,
  },
  inactiveLabel: {
    type: String,
    required: true,
  },
  // day: { // This prop was commented out in the original, keeping it that way
  //     type: Number,
  //     required: true,
  // },
});

const emit = defineEmits(["update:modelValue", "change"]);

const value = ref(props.modelValue);

watch(
  () => props.modelValue,
  (newValue) => {
    value.value = newValue;
  },
);

const toggle = () => {
  const newValue = !value.value;
  // Emitir el cambio propuesto sin cambiar el estado visual aún
  emit("update:modelValue", newValue);
  emit("change", newValue);
  // No cambiar value.value aquí - esperar confirmación externa
};
</script>

<template>
  <div
    :class="{
      'bg-[#FEE2E2]': !value,
      'bg-[#DAFCE6]': value,
      'flex h-[30px] w-[88px] cursor-pointer items-center rounded-full p-1 transition duration-300 ease-in-out': true,
    }"
    @click="toggle"
  >
    <div
      :class="{
        'h-5 w-5 rounded-full bg-white duration-300': !value,
        'h-5 w-5 translate-x-[60px] transform rounded-full bg-white duration-300':
          value,
      }"
    ></div>
    <span
      :class="{
        'ml-[8px] transition duration-300 ease-in-out': !value,
        'ml-[-8px] transition duration-300 ease-in-out': value,
        'text-xs font-normal text-[#94A3B8]': true,
      }"
    >
      {{ value ? activeLabel : inactiveLabel }}
    </span>
  </div>
</template>
