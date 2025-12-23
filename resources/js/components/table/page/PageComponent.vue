<template>
    <section class="pt-8 pb-16 min-h-screen">
        <div class="container max-w-3xl">
            <div class="mb-6">
                <h2 class="text-[26px] leading-10 font-semibold capitalize mb-2">
                    {{ page.title }}
                </h2>
                <div v-if="page.image" class="w-full mb-6">
                    <img :src="page.image" alt="image">
                </div>
                <p class="text-xs text-heading">
                    {{ page.description }}
                </p>
            </div>
            <TemplateManagerComponent :templateId="page.template_id" />

        </div>
    </section>
</template>

<script setup>
import TemplateManagerComponent from "../components/TemplateManagerComponent.vue";
import { computed, onMounted, watch } from 'vue';
import { useFrontendPageStore } from '../../../stores/index.js';
import { useRoute } from 'vue-router';

const route = useRoute();
const frontendPageStore = useFrontendPageStore();

const page = computed(() => frontendPageStore.show);

const pageSetup = () => {
    if (Object.keys(route.params).length > 0 && typeof route.params.pageSlug === 'string') {
        frontendPageStore.fetchShow(route.params.pageSlug).then(() => {}).catch(() => {})
    }
};

onMounted(() => {
    pageSetup();
});

watch(
    () => route.path,
    () => {
        pageSetup();
    }
);

defineOptions({
    name: "PageComponent",
    components: { TemplateManagerComponent },
});
</script>
