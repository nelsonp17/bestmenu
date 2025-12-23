<template>
    <router-link class="db-table-action" :to="{ name: link, params: { id: id } }">
        <i class="lab lab-mail text-pink-600 bg-pink-100"></i>
        <span class="db-tooltip">{{ $t("label.email_invoices")}}</span>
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
