<template>
    <div>
        <TailwindPagination
            :data="pagination"
            @pagination-change-page="page"
            :active-classes="activeClass"
            :limit="1"
        />
    </div>
</template>

<script setup>
import { defineProps, ref } from 'vue';
import { TailwindPagination } from 'laravel-vue-pagination';

const props = defineProps({
    pagination: {
        type: Object,
        required: true
    },
    method: {
        type: Function,
        required: true
    }
});

const activeClass = ref([
    "bg-blue-50",
    "border-blue-500",
    "text-primary"
]);

const page = (pageNumber = 1) => {
    props.method(pageNumber);
};
</script>
