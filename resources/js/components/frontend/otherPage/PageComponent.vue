<template>
    <div class="bg-gray-100">
        <div class="container mx-auto p-6 min-h-screen" v-if="page">
            <div class="card bg-white shadow-md rounded-lg p-8">
                <div class="card-content">
                    <div class="content text-gray-700 leading-relaxed space-y-4 rendered-html break-words whitespace-pre-wrap">
                        <h1 v-if="page.title == 'faq'">Preguntas frecuentes</h1>
                        <h1 v-else>{{ page.title }}</h1>
                        <div v-if="page.title == 'faq' || page.title == 'faq_diner'">
                            <div v-if="faqs.length > 0">
                                <Accordion :active-index="0">
                                <AccordionTab
                                    v-for="(faq, index) in faqs"
                                    :key="index"
                                    :header="faq.question || 'Pregunta vacía'"
                                >
                                    <p>{{ faq.answer }}</p>
                                </AccordionTab>
                                </Accordion>
                            </div>
                            <div v-else class="text-center text-gray-500 mt-8">
                                <p>No hay preguntas y respuestas para previsualizar.</p>
                                <p>Añade algunas en la pestaña "Editor".</p>
                            </div>
                        </div>
                        <div v-else>
                            <div v-html="page.description"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>


<script setup>
import { useRoute, useRouter } from 'vue-router';
import { ref, onMounted, computed } from 'vue';
import { useFrontendPageStore } from '../../../stores/index';
import axios from 'axios';
import { Accordion, AccordionTab } from 'primevue';

const faqs = ref([]);
const route = useRoute();
const pageName = ref('');
const frontendPageStore = useFrontendPageStore(); // Instanciar el store
const pages = computed(() => {
    return frontendPageStore.lists;
});
const router = useRouter();
const page = computed(() => {
    return pages.value.find((page) => page.slug === pageName.value);
});
onMounted(async () => {
    try {
        await frontendPageStore.fetchLists();
        pageName.value = route.params.pageName || '';
        if (!page.value) {
            // Si no se encuentra la página, redirigir a una página de error o mostrar un mensaje
            console.error('Página no encontrada:', pageName.value);
            router.push({ name: 'route.notFound', params: { pathMatch: pageName.value } });
        }
        console.log("pageName.value", page.value);
        if (page.value.title == 'faq' || page.value.title == 'faq_diner') {
            const parsedFaqs = JSON.parse(page.value.description);
            if (Array.isArray(parsedFaqs)) {
                faqs.value = parsedFaqs;
            } else {
                faqs.value = [];
            }
        }
    } catch (error) {
        console.error('Error fetching pages:', error);
    }
});


</script>
