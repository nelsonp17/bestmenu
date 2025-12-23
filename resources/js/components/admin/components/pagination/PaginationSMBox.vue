<template>
    <div class="flex flex-1 justify-between sm:hidden">
        <TailwindPagination
            :data="pagination"
            @pagination-change-page="page"
            :active-classes="activeClass"
            :limit="-1"
        />

<!--        <button type="button" @click="page(pagination.meta.form)"-->
<!--                class="relative inline-flex items-Central rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">-->
<!--            Previous-->
<!--        </button>-->
<!--        <button type="button" @click="page(pagination.meta.to)"-->
<!--                class="relative ml-3 inline-flex items-Central rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">-->
<!--            Next-->
<!--        </button>-->
    </div>
</template>
<script setup>
import { defineProps, ref } from 'vue';
import {TailwindPagination} from 'laravel-vue-pagination';

const props = defineProps({
    pagination: {type: Object},
    method: {type: Function}
});

const activeClass = ref([
    "bg-blue-50",
    "border-blue-500",
    "text-primary"
]);

const page = (pageNumber = 1) => {
    props.method(pageNumber);
}
</script>
