<template>

    <organism-header />
    <OrganismAsideCart></OrganismAsideCart>
    <section class="pt-8 pb-16 min-h-screen">
        <router-view></router-view>
    </section>

</template>

<script>

import OrganismAsideCart from "./components/organisms/aside/OrganismAsideCart.vue";
import InfoModal from "./components/organisms/modal/InfoModal.vue";
import OrganismHeader from "./components/organisms/OrganismHeader.vue"

export default {
    name: "UserDefaultComponent",
    components: {
        InfoModal,
        OrganismHeader,
        OrganismAsideCart
    },
    data() {
        return {
            theme: "frontend",
        };
    },
    computed: {

    },
    beforeMount() {
        this.$store
            .dispatch("frontendSetting/lists")
            .then((res) => {
                this.$store
                    .dispatch(
                        "frontendLanguage/show",
                        res.data.data.site_default_language
                    )
                    .then((res) => {})
                    .catch();

                this.$store.dispatch("globalState/init", {
                    branch_id: res.data.data.site_default_branch,
                    language_id: res.data.data.site_default_language,
                });
            })
            .catch();
    },
};
</script>

<style>
</style>
