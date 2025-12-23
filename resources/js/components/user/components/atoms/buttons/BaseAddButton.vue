<template>
    <button @click="props.clickCallback" type="button"
        class="flex items-center justify-center gap-1.5 px-3 h-10 rounded-lg text-white bg-primary">
            <i class="lab lab-add-circle-line"></i>
        <span class="capitalize text-sm font-bold">{{props.name}}</span>
    </button>
</template>

<script>
export default {
    name: "BaseAddButton",
    props: {
        props:{
            clickCallback: {
                type: function(){},
                required: true
            },
            name: {
                type: String,
                required: true
            }
        }
    }
}
</script>