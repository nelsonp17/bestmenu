<template>
    <div class="animate__animated animate__backInDown animate__faster" v-for="(card, cardIndex) in cards[0]">
                
        <transition name="slide-fade">
            <div v-if="card.status">
                <main :class="{animate__backInDown: card.status, animate__fadeOutUp: card.status == false}" class="animate__animated animate__faster border-request">
                    <div style="display: flex; ">
                        <p class="time-min">{{ $t("label.table") }} {{ card.table }}</p>
                        <p class="time-min">{{ $t("label.order_time") }} 00:00</p>
                    </div>
                
                    <div class="row" v-for="order in card.orders">
                        <div class="col-1">
                            <input style="position: relative;" :id="order.id" type="checkbox" v-model="order.checked" @change="checkedOrderRequest($event, cardIndex, order.id)">
                        </div>
                        <div class="col-11">
                            <label :for="order.id" style="padding-left: 5px;" :class="{checked: order.checked}">{{ order.name }}<strong> x{{ order.amount }} </strong> <small> ({{ order.time}} min)</small></label>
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
</template>

<script setup>
import { ref, reactive, computed } from 'vue';
import { useI18n } from 'vue-i18n';

const { t: $t } = useI18n();

const props = defineProps({
    cards: {
        type: Array,
        required: true
    }
});

const sumTime = (orders) => {
    let sum = 0;
    orders.forEach(order => {
        sum += order.time
    })

    return sum;
};

const checkOrder = (event, cardPosition, index) => {
    // Id of card
    const id = props.cards[cardPosition][index].id
    // Info of card
    const card = props.cards[cardPosition][index].orders

    // Checking all checkbox
    const foundedCard = card.find(order => order.checked === false)

    // Verifing if all checkbos are true
    if(!foundedCard){
        
        // Set null for animation/class
        props.cards[cardPosition][index].id = null
        card.forEach(element => {
            element.checked = false
        });

        // If it is not listed in ready
        if(cardPosition >= 2 ) return

        props.cards[cardPosition + 1].push({
            id,
            table: props.cards[cardPosition][index].table,
            orders: card
        })

        // Timeout to delete afer animation
        setTimeout(() => {
            props.cards[cardPosition] = props.cards[cardPosition].filter(card => card.id != null)
        },  100);
    }
}

const checkedOrderRequest = (event, cardIndex, orderId) => {
    // TODO: Implement checkedOrderRequest function
    console.log('checkedOrderRequest', event, cardIndex, orderId);
}
</script>

<style scoped>


    .border-request {
        border-left: 3px solid #f04b4b;
    }

    .border-process {
        border-left: 3px solid #f6a70c;
    }

    .border-ready {
        border-left: 3px solid #2ac764;
    }
    .checked{
        text-decoration: line-through;
        color: gray;
    }

    .time-min {
        color: #8262fe;
        background-color:#e2edfb;
        padding: 3px;
        border-radius: 7px;
        margin-left: 5px;
    }

    .time-hour {
        color: white;
        padding: 3px;
        border-radius: 7px;
        margin-left: 5px;
    }

    .slide-fade-enter-active {
        transition: all 0.3s ease-out;
    }
      
    .slide-fade-leave-active {
        transition: all 0.3s ease-in;
    }
      
    .slide-fade-enter-from,
    .slide-fade-leave-to {
        transform: translateY(-100px);
        opacity: 0;
    }

    p {
        color: rgba(0, 0, 0, 0.705);
        font-weight: 300;
        font-size: 80%;
        padding: 0;
        margin: 0;
    }

    main {
        padding: 10px;
        border: 1px solid rgba(128, 128, 128, 0.664);
        border-radius: 10px;
        margin-top: 10px;
        background-color: white;
    }

    label {
        color: black;
        font-size: 80%;
        font-weight: bold;
    }
    label strong {
        color: #8262fe;
    }
    small {
        color: grey;
        font-size: 80%;
    }

    p small {
        font-size: 90%;
    }

    span{        
        right: 0;
        text-align: right;
    }

    input {
        margin-left: 14px;
        margin-top: 2%;
    }

    h3 {
        color: black;
        line-height: 1;
        font-weight: 100;
    }

    hr {
        border: 1px solid;
        border-top: 0px;
        margin-bottom: 0px;
        opacity: 1;
    }

    .bi{
        font-size: 1.2rem;
        margin-top: 5px;
        cursor: pointer;
    }
   
</style>
