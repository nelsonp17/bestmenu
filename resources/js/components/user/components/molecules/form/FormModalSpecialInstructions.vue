<template>
    <h3
        class="text-xs leading-6 font-medium capitalize mb-2 text-heading">
        {{ $t("label.special_instructions") }}
    </h3>
    <textarea
        v-model="temp.instruction"
        :placeholder="$t('message.add_note')"
        class="h-12 w-full rounded-lg border py-1.5 px-2 placeholder:text-[10px] placeholder:text-[#6E7191] border-[#D9DBE9]"
    ></textarea>
    
</template>

<script>
    export default {
        name: "FormModalSpecialInstructions",
        props:{
            temp: {
                required: true
            }
        }
    }
</script>