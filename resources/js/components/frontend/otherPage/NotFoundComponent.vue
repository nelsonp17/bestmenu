<template>
    <section class="pt-16 pb-12 flex flex-col items-center justify-center text-center">
        <img class="mb-8 w-full max-w-[220px]" :src="error404" alt="404">
        <h3 class="capitalize text-[26px] font-medium leading-[40px] mb-2">{{ t('message.404_page') }}</h3>
        <p class="text-lg font-normal leading-[34px] mb-8">{{ t('message.find_looking_for') }}</p>
    </section>
</template>
<script setup>
import { computed } from 'vue';
import { useI18n } from 'vue-i18n';

const { t } = useI18n();
const error404 = computed(() => location.origin + '/images/accessible/404.gif')
</script>
