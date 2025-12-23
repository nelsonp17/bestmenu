<template>
    <VariationModal></VariationModal>
    <InfoModal
    :itemInfo
    >
    </InfoModal>
</template>

<script>
    import InfoModal from "../../organisms/modal/InfoModal.vue";
    import VariationModal from "../../organisms/modal/VariationModal.vue";

    export default {
        name: "CheckoutModalsTemplate",
        components:{
            VariationModal,
            InfoModal
        },
        data() {
            return {
                itemInfo: null,
            }
        },
        
    }
</script>