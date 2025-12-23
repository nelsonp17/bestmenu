<template>

    <br>
    <div class="flex w-full mt-5">
        <div class="w-full hidden md:block lg:hidden">
            <div class="flex gap-4">
                <div class="w-1/2">
                    <button class="db-btn h-[37px]" :class="{active: first}" @click="showFirst">{{$t("label.ready")}} / {{$t("button.history")}}</button>
                </div>
                <div class="w-1/2">
                    <button class="db-btn h-[37px]" :class="{active: second}" @click="showSecond"><span>{{$t("label.request")}} / {{$t("label.processing")}}</span></button>
                </div>
            </div>

        </div>
        
        <div class="lg:w-1/3 md:w-1/2 w-full" v-show="first">
            <div class="p-4">
                <h4>
                    <i style="color: #2ec860" class="lab lab-save"></i>
                    {{ $t("label.ready") }}
                </h4>
                <hr style="border-color: #2ec860; margin-top: 5px" />
                <div class="animate__animated animate__backInDown animate__faster" v-for="(order, orderIndex) in cards[0]">
                    <transition name="slide-fade">
                        <main class="animate__animated animate__faster border-ready" v-if="!order.checked">
                            <div style="display: flex; ">
                                <p class="time-min">{{$t("label.table")}}: {{ order.table }}</p>
                                <p class="time-min">{{ $t("label.prepared") }}: 00:00</p>
                                <p v-if="order.urgent" class="urgent">{{ $t("label.urgent") }}</p>
                            </div>
                        
                            <div class="row">
                                <div class="col-1 no-space">
                                    <input style="position: relative;" :id="order.id" type="checkbox" v-model="order.checked">
                                </div>
                                <div class="col-11 no-space">
                                    <label class="lil-space" style="padding-left: 5px; display: flex;" :class="{checked: order.checked}">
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

        <div class="lg:w-1/3 md:w-1/2 w-full" v-show="first">
            <div class="p-4">
                <h4>
                    <i style="color: #2ec860" class="lab lab-save"></i>
                    {{ $t("button.history") }}
                </h4>
                <hr style="border-color: #2ec860; margin-top: 5px" />
                <div class="animate__animated animate__backInDown animate__faster" v-for="(order, orderIndex) in cards[0]">
                    <transition name="slide-fade">
                        <main class="animate__animated animate__faster border-ready" v-if="order.checked">
                            <div style="display: flex; ">
                                <p class="time-min">{{ $t("label.table") }}: {{ order.table }}</p>
                                <p class="time-min">{{ $t("label.prepared") }} 00:00</p>
                            </div>
                        
                            <div class="row">
                                <div class="col-1 no-space">
                                    <input style="position: relative;" :id="order.id" type="checkbox" v-model="order.checked">
                                </div>
                                <div class="col-11 no-space">
                                    <label class="lil-space"  style="padding-left: 5px; display: flex;" :class="{checked: order.checked}">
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
                    <i style="color: #f04b4b" class="lab lab-reserve"></i>
                    {{ $t("label.request") }}
                </h4>
                <hr style="border-color: #f04b4b; margin-top: 5px" />
                <div class="animate__animated animate__backInDown animate__faster" v-for="(card, cardIndex) in cards[2]">
                        
                    <transition name="slide-fade">
                        <div v-if="card.status">
                            <main :class="{animate__backInDown: card.status, animate__fadeOutUp: card.status == false}" class="animate__animated animate__faster border-request">
                                <div style="display: flex; ">
                                    <p class="time-min">{{ $t("label.table") }}: {{ card.table }}</p>
                                    <p class="time-min">{{ $t("label.order_time") }} 00:00</p>
                                </div>
                            
                                <div class="row" v-for="order in card.orders">
                                    <div class="col-1 no-space">
                                        <input type="checkbox" :id="order.id" v-model="order.checked" >
                                    </div>
                                    <div class="col-11 no-space">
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
                                        <div v-show="!order.checked" class="lil-space">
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

        <div class="lg:w-1/3 md:w-1/2 w-full" v-show="second">
            <div class="p-4">
                <h4>
                    <i style="color: #f6a70c" class="lab lab-info"></i>
                    {{ $t("label.processing") }}
                </h4>
                <hr style="border-color: #f6a70c; margin-top: 5px" />
                <div class="animate__animated animate__backInDown animate__faster" v-for="(card, cardIndex) in cards[2]">
                    
                    <div v-for="order in card.orders">
                        <transition name="slide-fade"  >
                            <div v-if="card.status && order.checked">
                                <main :class="{animate__backInDown: card.status, animate__fadeOutUp: card.status == false}" class="animate__animated animate__faster border-request">
                                    <div style="display: flex; ">
                                        <p class="time-min">{{ $t("label.table") }}: {{ card.table }}</p>
                                        <p class="time-min">{{ $t("label.estimated_preparation_time")}} 00:00</p>
                                        <p v-if="order.urgent" style="color: red; font-size:130%; left: 2%; top: 10%; position: relative;">!</p>
                                    </div>
                                
                                    <div class="row" >
                                        <div class="col-1 no-space" >
                                            <i class="bi bi-arrow-counterclockwise lil-space" style="position: relative; top:4px;" @click="restoreOrder(order)"></i>
                                        </div>
                                        <div class="col-11 no-space" >
                                            <label :for="order.id" style="padding-left: 5px; display: flex; cursor:pointer;" >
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
                                        </div>
                                    </div>
                                </main>
                            </div>
                        </transition>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { useI18n } from 'vue-i18n';

const { t: $t } = useI18n();

const first = ref(true);
const second = ref(true);

const cards = reactive([
    // Ready Orders
    [
        // Cards
        {
            id: 1,
            name: "Vegan Hum-burger with Cheese",
            time: 7,
            checked: false,
            amount: 1,
            table: 33,
            details: {
                size: "Regular"
            }
        }
    ],
    // Orders of History
    [],
    // Processing orders
    [
        {
            id: 2,
            table: 33,
            finished: 0,
            status: true,
            orders: [
                {
                    id: 3,
                    name: "American BBQ single",
                    time: 7,
                    table: 1,
                    amount: 1,
                    checked: false,
                    details: {
                        size: "Regular"
                    },
                    urgent: true
                },
                {
                    id: 4,
                    name: 'Bacon Double Cheeseburger',
                    time: 9,
                    table: 1,
                    checked: false,
                    amount: 1,
                    urgent: true,
                    details: {
                        size: "Regular",
                        extras: "Letucce, instruction Cas"
                    }
                }
            ]
        },
    ],
    // Request orders
    []
]);

const restoreOrder = (order) => {
    order.checked = false;
};

const showFirst = () => {
    first.value = true;
    if (second.value) second.value = false;
};

const showSecond = () => {
    second.value = true;
    if (first.value) first.value = false;
};
</script>

<style scoped>


    @import "../components/cards/card_styles.css";

    .no-space {
        margin-left: 0;
        margin-right: 0;
        padding-left: 0;
        padding-right: 0;
    }

    .lil-space{
        padding-left: calc(var(--bs-gutter-x) * 0.5)
    }

    .first-active{
        background-color: aqua;
    }
    .second-active{
        background-color: brown;
    }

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
