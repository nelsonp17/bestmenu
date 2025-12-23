<template>
    <div>
        <p class="text-sm text-gray-700">
            {{
                $t("message.pagination_label", {
                    from: props?.props?.page?.from, to: props?.props?.page?.to,
                    total: props?.props?.page?.total
                })
            }}
        </p>
    </div>
</template>

<script setup>
import { defineProps } from 'vue';
import { useI18n } from 'vue-i18n';

const { t: $t } = useI18n();

const props = defineProps({
    props: {
        type: Object,
        required: true,
    }
});
</script>
