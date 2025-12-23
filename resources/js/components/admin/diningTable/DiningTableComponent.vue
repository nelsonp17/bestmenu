<!-- eslint-disable vue/block-lang -->
<script setup>
import BreadcrumbComponent from "../components/BreadcrumbComponent.vue";
</script>

<template>
  <div class="row">
    <div class="col-12">
      <BreadcrumbComponent />
    </div>
    <router-view></router-view>
  </div>
</template>
