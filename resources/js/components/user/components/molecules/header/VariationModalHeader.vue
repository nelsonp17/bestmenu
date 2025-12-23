<template>
    <div class="modal-header items-start border-none pb-0">
        <div class="flex gap-4">
            <img
                class="flex-shrink-0 w-[72px] h-[72px] object-cover rounded-lg"
                :src="item.thumb"
                alt="thumbnail"
            />
            <div class="flex-auto">
                <div class="flex items-start gap-2 mb-1">
                    <h3 class="text-sm font-semibold capitalize">
                        {{ item.name }}
                    </h3>
                    <button
                        type="button"
                        class="info-btn mt-0.5"
                        data-modal="#item-info-modal"
                        @click.prevent="
                            infoModalShow(item.name, item.caution)
                        "
                    >
                        <i
                            class="lab lab-information font-fill-paragraph transition lab-font-size-16"></i>
                    </button>
                </div>
                <p class="text-xs mb-2">{{ item.description }}</p>
                <h4 class="text-sm font-semibold">
                    {{
                        item.offer.length > 0
                            ? item.offer[0].convert_price
                            : item.convert_price
                    }}
                    €
                </h4>
            </div>
        </div>
        <ButtonIcon
            @click.prevent="variationModalHide"
        ></ButtonIcon>
    </div>
</template>

<script>
import ButtonIcon from '../../atoms/buttons/icon/ButtonIcon.vue';

    export default {
        name: "VariationModalHeader",
        components: {
            ButtonIcon
        },
        data() {
            return {
                itemInfo: null
            }
        },
        props: {
            item: {
                type: Object,
                required: true
            },
            variationModalHide: {
                type: Function,
                required: true
            },
            infoModalShow: {
                type: Function,
                required: false
            }
        },
        computed:{
            
        },
        methods: {
            
        }
    }
</script>