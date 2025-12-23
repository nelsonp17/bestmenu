<template>
    <button :class="classProp">
        
    </button>
</template>

<script>

    export default {
        name: "ButtonIcon",
        props: {
            classProp: {
                type: String,
                default: "lab-close-circle-line font-fill lab-font-size-24"
            }
        }
    }
</script>