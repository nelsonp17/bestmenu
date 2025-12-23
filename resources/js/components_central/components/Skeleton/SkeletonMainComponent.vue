<template>
    <Skeleton class="mb-2"></Skeleton>
    <Skeleton width="10rem" class="mb-2"></Skeleton>
    <Skeleton width="5rem" class="mb-2"></Skeleton>
    <Skeleton height="2rem" class="mb-2"></Skeleton>
    <Skeleton width="10rem" height="4rem"></Skeleton>

    <!-- Spinner de carga -->
    <div class="my-8 flex justify-center">
        <div class="w-20 h-20 border-8 border-gray-300 border-t-transparent rounded-full animate-spin duration-700">
        </div>
    </div>
</template>

<script setup lang="ts">
import Skeleton from 'primevue/skeleton';
</script>