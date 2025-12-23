<template>
    <router-link class="db-btn-outline sm primary modal-btn m-0.5"
        :to="{ name: link, params: { id: id } }">
        <i class="lab lab-view"></i> <span>{{ $t("button.view") }}</span>
    </router-link>
</template>

<script setup>
import { defineProps } from 'vue';
import { useI18n } from 'vue-i18n';

const props = defineProps({
    link: String,
    id: [String, Number]
});

const { link, id } = props;
const { t: $t } = useI18n();
</script>

<style scoped>

</style>
