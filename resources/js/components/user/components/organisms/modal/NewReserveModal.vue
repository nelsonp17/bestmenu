<template>
    
    <div id="newReserveModal" class="modal" data-modal="#modal">
        <div class="modal-dialog max-w-[800px]">
            <div class="modal-header hidden-print">
                <h3>Reservar</h3>
                <button class="fa-solid fa-xmark close-btn" @click="reset"></button>
            </div>
            <div class="modal-body">

                <div class="row">
                    <div class="col-12">
                        <Select
                            class="db-field-control"
                            id="restaurant"
                            v-model="props.form.restaurant"
                            :options="restaurants"
                            optionLabel="name"
                            placeholder="Buscar restaurante"
                            :showClear="true"
                        />
                    </div>
                    <div class="col-12">
                        <div >
                            <div
                            @click="calendarModal"
                            class="db-field-control"
                            style="padding: 1%">
                            <div v-if="props.form.date">
                                <label class="db-field-label text-heading" style="color:#65758c;">
                                    {{ `${props.form.date.getDate()} ${Intl.DateTimeFormat("es", { month: "long" }).format(props.form.date)}  a las ${props.form.date.getHours()}:${props.form.date.getMinutes() == 0 ? 0 : ""}${props.form.date.getMinutes()}` }}
                                </label>
                            </div>
                            <div v-else>
                                <label class="db-field-label text-heading" style="color:#65758c;">Dia y hora</label>
                            </div>
                        </div>
                    </div>
                        </div>
                        
                    <div class="col-12 sm:col-6">
                        <Select 
                            v-model="props.form.diners" 
                            :options="diners" 
                            optionLabel="name" 
                            placeholder="№ de comensales" 
                            class="w-full md:w-14rem drop-form"
                        >
                            <template #value="slotProps">
                                <div v-if="slotProps.value" class="flex align-items-center">
                                    <div class="drop-text">{{ slotProps.value.name }} Comensales</div>
                                </div>
                                <div v-else class="flex align-items-center">
                                    Nro de comensales
                                </div>
                            </template>
                            <template #option="slotProps">
                                <div class="flex align-items-center">
                                    <div>{{ slotProps.option.name }}</div>
                                </div>
                            </template>
                        </Select>
                    </div>
                    <div class="col-12 sm:col-6">
                        <Select 
                            v-model="props.form.zone" 
                            :options="zones" 
                            optionLabel="name" 
                            placeholder="Zona" 
                            class="w-full md:w-14rem drop-form"
                        >
                            <template #value="slotProps">
                                <div v-if="slotProps.value" class="flex align-items-center">
                                    <div class="drop-text">Zona {{ slotProps.value.name }}</div>
                                </div>
                                <div v-else class="flex align-items-center">
                                    Zona
                                </div>
                            </template>
                            <template #option="slotProps">
                                <div class="flex align-items-center">
                                    <div>{{ slotProps.option.name }}</div>
                                </div>
                            </template>
                        </Select>
                    </div>
                    <div class="col-12 sm:col-6">
                        <input type="text" name="name" class="db-field-control" :placeholder="$t('label.name')">
                    </div>
                    <div class="col-12 sm:col-6">
                        <input type="text" name="phone" class="db-field-control" :placeholder="$t('label.phone')" >
                    </div>
                    <div class="col-12">
                        <textarea class="db-field-control" id="w3review" name="w3review" rows="13" style="width: 100%;" placeholder="Comentarios para el restaurante"></textarea>
                        <!-- <input type="text" name="comments" class="db-field-control" placeholder="Comentarios para el restaurante"> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</template>

<script>
import Select from 'primevue/select';
import isAdvanceOrderEnum from '../../../../../enums/modules/isAdvanceOrderEnum';
import orderTypeEnum from '../../../../../enums/modules/orderTypeEnum';
import sourceEnum from '../../../../../enums/modules/sourceEnum';
import appService from '../../../../../services/appService';


export default {
    name: "NewReserveModal",
    components: {
        
        Select
    },
    data() {
        return {
            types: [
                {
                    id: 1,
                    name:"Reservar comida"
                },
                {
                    id: 2,
                    name: "Para recoger"
                }
            ],
            props:{
                form: {
                    dining_table_id: null,
                    customer_id: 2,
                    branch_id: null,
                    subtotal: 0,
                    discount: 0,
                    delivery_charge: 0,
                    delivery_time: null,
                    total: 0,
                    restaurant: null,
                    order_type: orderTypeEnum.DINING_TABLE,
                    is_advance_order: isAdvanceOrderEnum.NO,
                    source: sourceEnum.WEB,
                    address_id: null,
                    items: [],
                    type: null,
                    date: null,
                    time: null,
                    diners: 2
                }
            }
        }
    },
    computed: {
        restaurants: () => [
            {
                id: 1,
                name: "Restaurant 1"
            },
            {
                id: 2,
                name: "Restaurant 2"
            },
            {
                id: 1,
                name: "Restaurant 3"
            },
            {
                id: 1,
                name: "Restaurant 4"
            }
        ],
        diners: function () {
            const dinersArray = []

            for (let index = 1; index <= 99; index++) {
                dinersArray.push({name: index});
            }

            return dinersArray;
        }
    },
    methods: {
        reset: function() {
            appService.modalHide();
        },
        calendarModal: () => appService.modalShow("#calendarModal"),
        updateDate(event){
            if(!event) return this.props.form.date = null
            this.props.form.date = event.date
        }
    }
}
</script>

<style>
    .drop-form{
        border-color: #e5e7eb;
        border-width: 1px;
    }
    input {
        color: grey;
        font-family: 'Public Sans', sans-serif;
        font-size: 15px;
    }
    
    .drop-text{
        font-family: 'Public Sans', sans-serif;
        font-size: 15px;
        color: #65758c;
    }
</style>