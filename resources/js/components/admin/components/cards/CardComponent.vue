<template >
    <div class="flex w-full mt-5">
        <div class="w-full hidden md:block lg:hidden">
            <div class="flex gap-4">
                <div class="w-1/2">
                    <button class="db-btn h-[37px]" :class="{active: first}" @click="showFirst">{{$t("label.request")}} / {{$t("label.processing")}}</button>
                </div>
                <div class="w-1/2">
                    <button class="db-btn h-[37px]" :class="{active: second}" @click="showSecond"><span>{{$t("label.ready")}}</span></button>
                </div>
            </div>
        </div>
        <div class="lg:w-1/3 md:w-1/2 w-full" v-show="first">
            <div class="p-4">
                <h4>
                    <i style="color: #f04b4b" class="lab lab-reserve"></i>
                    {{ $t("label.request") }}
                </h4>
                <hr style="border-color: #f04b4b; margin-top: 5px">
                
                <div class="animate__animated animate__backInDown animate__faster" v-for="(card, cardIndex) in cards[0]">
                    
                    <transition name="slide-fade">
                        <div v-if="card.status">
                            <main :class="{animate__backInDown: card.status, animate__fadeOutUp: card.status == false}" class="animate__animated animate__faster border-request">
                                <div style="display: flex; ">
                                    <p class="time-min">{{ $t("label.table") }} {{ card.table }}</p>
                                    <p class="time-min">{{ $t("label.order_time") }} 00:00</p>
                                </div>
                            
                                <div class="flex flex-wrap" v-for="order in card.orders">
                                    <div class="w-1/12">
                                        <input style="position: relative;" :id="order.id" type="checkbox" v-model="order.checked" @change="checkedOrderRequest($event, cardIndex, order.id)">
                                    </div>
                                    <div class="w-11-12">
                                        <label :for="order.id" style="padding-left: 5px; display: flex; cursor: pointer;" :class="{checked: order.checked}">
                                            <div
                                                style="display: inline-block; margin: 5px;"
                                                class="bottom-1 relative w-[26px] h-[26px] leading-[26px] text-center rounded-full"
                                                :class="{'amountBackground': !order.checked}"
                                            >
                                                
                                                <strong 
                                                    style="display: flex; justify-content: center;"
                                                    class=""
                                                    >{{ order.amount }} </strong>
                                            </div>
                                            <div style="position: relative; top: 2px">
                                                {{ order.name }}
                                                <small> ({{ order.time}} min)</small>
                                            </div>
                                        </label>
                                        <div v-show="!order.checked">
                                            <small v-if="order.details.size"><strong >Size: </strong> {{ order.details.size }}</small>
                                            <small v-if="order.details.extras"> <br><strong >Extras: </strong> {{ order.details.extras }}</small><br>
                                        </div>
                                    </div>
                                </div>
                            </main>
                        </div>
                    </transition>
                </div>
            </div>
        </div>
        <div class="lg:w-1/3 md:w-1/2 w-full" v-show="first">
            <div class="p-4">
                <h4>
                    <i style="color: #f6a70c" class="lab lab-info"></i>
                    {{ $t("label.processing") }}
                </h4>
                <hr style="border-color: #f6a70c; margin-top: 5px">
                <div class="animate__animated animate__backInDown animate__faster" v-for="(order, orderIndex) in cards[1]">
                    <transition name="slide-fade">
                        <main class="animate__animated animate__faster border-process">
                            <div style="display: flex; ">
                                <p class="time-min">{{ $t("label.table") }} {{ order.table }}</p>
                                <p class="time-min">{{ $t("label.estimated_preparation_time")}} 00:00</p>
                                <p v-if="order.urgent" class="urgent">{{ $t("label.urgent") }}</p>
                            </div>
                        
                            <div class="row">
                                <div class="col-1">
                                    <input style="position: relative;" :id="order.id" type="checkbox" v-model="order.checked" @change="checkProcessingOrder($event, order)">
                                </div>
                                <div class="col-11">
                                    <label  style="padding-left: 5px; display: flex;" :class="{checked: order.checked}">
                                        <div
                                            style="display: inline-block; margin: 5px;"
                                            class="bottom-1 relative w-[26px] h-[26px] leading-[26px] text-center rounded-full"
                                            :class="{'amountBackground': !order.checked}"
                                        >
                                            
                                            <strong 
                                                style="display: flex; justify-content: center;"
                                                class=""
                                                >{{ order.amount }} </strong>
                                        </div>
                                        <div style="position: relative; top: 2px">
                                            {{ order.name }}
                                            <small> ({{ order.time}} min)</small>
                                        </div>
                                    </label>
                                    <div v-show="!order.checked">
                                        <small v-if="order.details.size"><strong >Size: </strong> {{ order.details.size }}</small>
                                        <small v-if="order.details.extras"> <br><strong >Extras: </strong> {{ order.details.extras }}</small><br>
                                    </div>
                                </div>
                            </div>
                        </main>    
                    </transition>
                </div>
            </div>
        </div>
        
        <div class="lg:w-1/3 md:w-1/2 w-full" v-show="second">
            <div class="p-4">
                <h4>
                    <i style="color: #2ec860" class="lab lab-save"></i>
                    {{ $t("label.ready") }}
                </h4>
                <hr style="border-color: #2ec860; margin-top: 5px">
                <div class="animate__animated animate__backInDown animate__faster" v-for="(order, orderIndex) in cards[2]">
                    <transition name="slide-fade">
                        <main class="animate__animated animate__faster border-ready">
                            <div style="display: flex; ">
                                <p class="time-min">{{ $t("label.table") }} {{ order.table }}</p>
                                <p class="time-min">{{ $t("label.preparation_time") }} 00:00</p>
                            </div>
                        
                            <div class="row">
                                <div class="col-1">
                                    <i class="bi bi-arrow-counterclockwise" @click="restoreOrder(order)"></i>
                                </div>
                                <div class="col-11">
                                    <label :for="order.id" style="padding-left: 5px; display: flex;" :class="{checked: order.checked}">
                                        <div
                                            style="display: inline-block; margin: 5px;"
                                            class="bottom-1 relative w-[26px] h-[26px] leading-[26px] text-center rounded-full"
                                            :class="{'amountBackground': !order.checked}"
                                        >
                                            
                                            <strong 
                                                style="display: flex; justify-content: center;"
                                                class=""
                                                >{{ order.amount }} </strong>
                                        </div>
                                        <div style="position: relative; top: 2px">
                                            {{ order.name }}
                                            <small> ({{ order.time}} min)</small>
                                        </div>
                                    </label>
                                    <div v-show="!order.checked">
                                        <small v-if="order.details.size"><strong >Size: </strong> {{ order.details.size }}</small>
                                        <small v-if="order.details.extras"> <br><strong >Extras: </strong> {{ order.details.extras }}</small><br>
                                    </div>
                                </div>
                            </div>
                        </main>    
                    </transition>
                </div>
            </div>
        </div> 
    </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue';
import 'animate.css/animate.min.css';
import CardsOrdersComponent from './CardsOrdersComponent.vue';
import { useI18n } from 'vue-i18n';
//import 'bootstrap-icons/font/bootstrap-icons.min.css';

const { t: $t } = useI18n();

const first = ref(true);
const second = ref(true);

const cards = ref([
    // Request orders
    [
        // Cards Array
        
            // Cards
            {
                id: 1,
                table: 2,
                finished: 0,
                status: true,
                orders: [
                    {
                        id: 1,
                        name: "Vegan Hum-burger with Cheese",
                        time: 7,
                        amount: 9,
                        table: 2,
                        checked: false,
                        urgent: true,
                        details: {
                            size: "Regular"
                        }
                    },
                    {
                        id: 2,
                        name: 'Bacon Double Cheeseburger',
                        time: 4,
                        checked: false,
                        table: 2,
                        amount: 12,
                        details: {
                            size: "Regular",
                            extras: "Letucce, instruction Cas"
                    }
                }]
            }
        ,
            // Cards
            {
                id: 2,
                table: 1,
                finished: 0,
                status: true,
                orders: [
                    {
                        id: 3,
                        name: "American BBQ single",
                        time: 7,
                        table: 1,
                        amount: 33,
                        urgent: true,
                        checked: false,
                        details: {
                            size: "Regular"
                        }
                    },
                    {
                        id: 4,
                        name: 'Bacon Double Cheeseburger',
                        time: 9,
                        table: 1,
                        checked: false,
                        amount: 3,
                        details: {
                            size: "Regular",
                            extras: "Letucce, instruction Cas"
                        }
                    }
                ]
            },
            {
                id: 3,
                table: 2,
                finished: 0,
                status: true,
                orders: [{
                    id: 5,
                    name: "Vegan Hum-burger with Cheese",
                    time: 7,
                    table: 2,
                    amount: 1,
                    checked: false,
                    urgent: false,
                    details: {
                        size: "Regular"
                    }
                },
                {
                    id: 6,
                    name: 'Bacon Double Cheeseburger',
                    time: 4,
                    checked: false,
                    urgent: false,
                    table: 2,
                    amount: 1,
                    details: {
                        size: "Regular",
                        extras: "Letucce, instruction Cas"
                    }
                }]
            }
    ],
    // Process Orders
    [
        
    ],
    // Ready orders
    [

    ]
]);

const sumTime = (orders) => {
    let sum = 0
    orders.forEach(order => {
        sum += order.time
    });
    return sum
};

const checkedOrderRequest = (event, index, orderId) => {
    const cardPosition = 0 // Request position
    const id = cards.value[cardPosition][index].id
    const card = cards.value[cardPosition][index].orders
    
    const checkedInfo = card.find(order => order.id == orderId)

    if (cards.value[2].find(order => order.id === checkedInfo.id)){
        checkedInfo.checked = true
        return
    }
    // console.log(checkedInfo)


    const foundedCard = card.find(order => order.checked == false)

        if(checkedInfo.checked) {
        const { id, name, time, amount, details, urgent } = checkedInfo
        const order = { id, name, time, checked: false, amount, urgent, details }
        
        urgent ? cards.value[1].unshift(order) : cards.value[1].push(order)
        }
    else{
        const ordersProcess = cards.value[1].filter(order => order.id != checkedInfo.id)
        cards.value[1] = ordersProcess
    }
    
    if(!foundedCard) {

        const movedCard = cards.value[0].splice(index, 1)[0]
        cards.value[0].push(movedCard)
    }
};

const checkProcessingOrder = (event, order) => {

    if(order.checked) {
        order.checked = false
        
        console.log(order)
        const card = cards.value[0].find(card => card.orders.find(orderCard => orderCard.id == order.id))

        card.finished++;

        
        if(card.finished === card.orders.length) {
            card.status = false
        }
        
        cards.value[2].push(order)
        cards.value[1] = cards.value[1].filter(element => element.id != order.id)
    }else{

    }
    
};

const restoreOrder = (order) => {
    const card = cards.value[0].find(card => card.orders.find(orderCard => orderCard.id == order.id))
    card.finished--
    card.status = true
    cards.value[2]= cards.value[2].filter(element => element.id != order.id)
    order.urgent ? cards.value[1].unshift(order) : cards.value[1].push(order)
};

const showFirst = () => {
    first.value = true
    if(second.value) second.value = false
};

const showSecond = () => {
    second.value = true
    if(first.value) first.value = false
};
</script>

<style scoped>
    @import './card_styles.css';

    .active {
        background-color: #1772ff;
        color:white;
    }

    button{
        padding: 6px;
        border-radius: 7px;
        width: 100%;
    }
    
</style>
