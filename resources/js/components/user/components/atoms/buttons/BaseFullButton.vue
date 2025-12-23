<script>
export default {
  name: "BaseFullButton",
  props: {
    label: {
      type: String,
      default: "",
    },
    class: {
      type: String,
      default:
        "flex items-Central justify-Central gap-3 rounded-3xl text-base py-3 px-3 font-medium w-full text-white bg-primary",
    },
    backgroundColor: {
      type: String,
      default: "bg-primary",
    },
  },
  computed: {
    fullClass: () => `${this.class} ${this.backgroundColor}`,
  },
};
</script>

<template>
  <button :class="fullClass" type="button">
    <span>
      {{ label }}
    </span>
  </button>
</template>
