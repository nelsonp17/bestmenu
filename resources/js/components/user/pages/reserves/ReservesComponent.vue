<script>
import ReservesListComponent from "./ReservesListComponent.vue";

export default {
  name: "ReservesComponent",
  components: [ReservesListComponent],
  data() {
    return {};
  },
};
</script>

<template>
  <div class="row">
    <div class="col-12"></div>
    <router-view></router-view>
  </div>
</template>
