<template >
        <h3
            class="text-sm leading-6 font-medium first-letter:uppercase text-heading"
        >
            {{ $t("label.quantity") }}:
        </h3>
        <div
            class="flex items-center indec-group py-1 px-2 rounded-xl bg-[#F7F7FC]"
            v-if="temp"
        >
            <button
                @click.prevent="quantityDecrement"
                class="fa-solid fa-minus text-[10px] w-[18px] h-[18px] leading-4 text-center rounded-full border transition text-primary border-primary hover:bg-primary hover:text-white indec-minus"
            ></button>
            <input
                type="number"
                v-on:keypress="onlyNumber($event)"
                v-on:keyup="quantityUp"
                v-model="temp.quantity"
                class="text-center w-7 text-xs font-semibold text-heading indec-value"
            />
            <button
                @click.prevent="quantityIncrement"
                class="fa-solid fa-plus text-[10px] w-[18px] h-[18px] leading4 text-center rounded-full border transition text-primary border-primary hover:bg-primary hover:text-white indec-plus"
            ></button>
        </div>     
    
</template>

<script>
import appService from '../../../../../services/appService';


    export default {
        name: "FormModalQuantity",
        props: {
            temp:{
                required: false
            },
            totalPriceSetup:{
                required: false
            }
            
        },
        methods: {
            onlyNumber: (e) => appService.onlyNumber(e),
            quantityUp: function () {
                if (this.temp.quantity === 0) {
                    this.temp.quantity = 1;
                }
                
            },
            quantityIncrement: function () {
                this.temp.quantity++;
                if (this.temp.quantity <= 0) {
                    this.temp.quantity = 1;
                }
                this.totalPriceSetup();
            },
            quantityDecrement: function () {
                this.temp.quantity--;
                if (this.temp.quantity <= 0) {
                    this.temp.quantity = 1;
                }
                this.totalPriceSetup();
            },
            
        }
    }
</script>