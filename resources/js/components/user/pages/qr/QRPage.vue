<template>
    <h1>
        Restaurant: {{ $route.params.restaurantId }}
    </h1>
    <h2>
        Table: {{ $route.params.restaurantTableId }}
    </h2>
</template>


<script>
    export default {
        name: "QRPage",
        data() {
            return {
                restaurantId: null
            }
        },
        mounted() {
            this.updateRestaurantId()
        },
        methods: {
            updateRestaurantId() {
                // this.restaurantId = this.$route.params.restaurantId; // Assuming data property
                this.$store.commit("userRestaurant/restaurantId", this.$route.params.restaurantId);
                this.$store.commit("userRestaurant/restaurantTableId", this.$route.params.restaurantTableId);
                this.$router.replace("/menu/table")
            }
        }
    }
</script>