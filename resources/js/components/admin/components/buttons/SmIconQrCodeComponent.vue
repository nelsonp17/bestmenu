<template>
  <router-link
    class="db-table-action qr-code"
    :to="{ name: link, params: { id: id } }"
  >
    <i class="fa fa-qrcode qr-icon"></i>
    <span class="db-tooltip">{{ $t("button.qr") }}</span>
  </router-link>
</template>

<script setup>
import { defineProps } from "vue";
import { useI18n } from "vue-i18n";

const props = defineProps({
  link: String,
  id: [String, Number],
});

const { link, id } = props;
const { t: $t } = useI18n();
</script>

<style scoped>
i {
  width: 34px !important;
  height: 26px !important;
  font-size: 16px !important;
  display: flex;
  align-items: center;
  justify-content: center;
}
</style>
