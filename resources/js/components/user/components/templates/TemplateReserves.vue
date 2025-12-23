<template>
    <section class="mb-32 lg:mb-16 mt-8 lg:mt-4 min-h-screen" style="background-color: white; padding: 10px;">
        <div class="container">
            <h1>Reservas</h1>
            <br>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-6 gap-2">
                <button
                :class="{'text-white bg-primary': mainItems, 'border': !mainItems}"
                @click.prevent="mainItems = true"
                    class="flex db-field-control items-center justify-center gap-3 rounded-2xl text-base py-3 px-3 font-medium w-full" type="button">
                        Próximas
                </button>
                <button
                    @click.prevent="mainItems = false"
                    :class="{'text-white bg-primary': !mainItems, 'border': mainItems}"
                    class="flex db-field-control items-center justify-center gap-3 rounded-2xl text-base py-3 px-3 font-medium w-full" type="button">
                        Historial
                </button>
              </div>
              <br>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-6">
                <div
                v-for="item in items"
                :key="item"
                v-show="type === null || type === item.item_type"
                class="product-card-list "
                >
                    <img
                        class="product-card-list-image"
                        :src="item.thumb"
                        alt="thumbnail"
                    />
                    <div class="product-card-list-content-group">
                        <div
                            class="product-card-list-header-group relative w-full mb-1"
                        >
                            <div class="flex w-[90%] gap-2">
                                <h3 class="product-card-list-title">
                                    Nombre comercial del restaurante
                                </h3>
                            </div>

                            <button class="absolute right-0" @click.prevent="">
                                <v-icon
                                    class="text-[#FB4E4E]"
                                    :name="isFavorite ? 'oi-heart-fill' : 'oi-heart'"
                                />
                            </button>
                        </div>

                        <div class="product-card-list-price-group mb-2">
                        </div>
                        <div class="product-card-list-price-group mb-2">
                        </div>

                        <div class="pb-4 text-sm">
                            <div class="flex justify-between">
                                <div class="flex">
                                    <i class="lab lab-calendar-line mr-2" />Mar, 11 jun, 23:00
                                </div>
                                <div class="flex">
                                    <i class="lab lab-administrators text-sm"></i>
                                    <span> 12</span>
                                </div>
                            </div>
                            <!-- <div class="flex justify-between">

                                <p>Población</p>
                                <p class="pr-12">Teléfono</p>
                            </div> -->
                        </div>

                        <!-- * Botones -->
                        <div class="product-card-list-footer-group justify-around text-blue-600">
                            <ButtonIcon :classProp="'fa-solid fa-location-pin text-[10px] w-[18px] h-[18px] leading-4 text-Central rounded-full border transition text-primary border-primary hover:bg-primary hover:text-white indec-minus'" />
                            <ButtonIcon :classProp="'fa-solid fa-phone text-[10px] w-[18px] h-[18px] leading-4 text-Central rounded-full border transition text-primary border-primary hover:bg-primary hover:text-white indec-minus'" />
                            <ButtonIcon :class="{'fa-pen': mainItems, 'fa-plus': !mainItems}" :classProp="'fa-solid text-[10px] w-[18px] h-[18px] leading-4 text-Central rounded-full border transition text-primary border-primary hover:bg-primary hover:text-white indec-minus'" />
                            <ButtonIcon v-if="mainItems" :classProp="'fa-solid fa-trash text-[10px] w-[18px] h-[18px] leading-4 text-Central rounded-full border transition text-primary border-primary hover:bg-primary hover:text-white indec-minus'" />
                            <ButtonIcon v-else :classProp="'fa-solid fa-eye text-[10px] w-[18px] h-[18px] leading-4 text-Central rounded-full border transition text-primary border-primary hover:bg-primary hover:text-white indec-minus'" />

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>

<script>
import BaseFullButton from '../atoms/buttons/BaseFullButton.vue';
import ButtonIcon from '../atoms/buttons/icon/ButtonIcon.vue';

export default {
    name: "TemplateReserves",
    data() {
        return {
            items: [
                {
                    thumb: "http://localhost:8001/storage/33/conversions/egg_roll-thumb.png",
                    name: "Nombre del restaurante",
                    date: "31/12",
                    time: "23:00",
                    diners: 5,
                    address: "Restaurant street",
                    city: "Restaurant city"
                },
                {
                    thumb: "http://localhost:8001/storage/32/conversions/chicken_dumplings-thumb.png",
                    name: "Nombre del restaurante",
                    date: "31/12",
                    time: "23:00",
                    diners: 5,
                    address: "Restaurant street",
                    city: "Restaurant city"
                },
                {
                    thumb: "http://localhost:8001/storage/34/conversions/fried_cheese_wonton-thumb.png",
                    name: "Nombre del restaurante",
                    date: "31/12",
                    time: "23:00",
                    diners: 5,
                    address: "Restaurant street",
                    city: "Restaurant city"
                },
                {
                    thumb: "http://localhost:8001/storage/33/conversions/egg_roll-thumb.png",
                    name: "Nombre del restaurante",
                    date: "31/12",
                    time: "23:00",
                    diners: 5,
                    address: "Restaurant street",
                    city: "Restaurant city"
                },
                {
                    thumb: "http://localhost:8001/storage/32/conversions/chicken_dumplings-thumb.png",
                    name: "Nombre del restaurante",
                    date: "31/12",
                    time: "23:00",
                    diners: 5,
                    address: "Restaurant street",
                    city: "Restaurant city"
                },
                {
                    thumb: "http://localhost:8001/storage/34/conversions/fried_cheese_wonton-thumb.png",
                    name: "Nombre del restaurante",
                    date: "31/12",
                    time: "23:00",
                    diners: 5,
                    address: "Restaurant street",
                    city: "Restaurant city"
                },
                {
                    thumb: "http://localhost:8001/storage/33/conversions/egg_roll-thumb.png",
                    name: "Nombre del restaurante",
                    date: "31/12",
                    time: "23:00",
                    diners: 5,
                    address: "Restaurant street",
                    city: "Restaurant city"
                },
                {
                    thumb: "http://localhost:8001/storage/32/conversions/chicken_dumplings-thumb.png",
                    name: "Nombre del restaurante",
                    date: "31/12",
                    time: "23:00",
                    diners: 5,
                    address: "Restaurant street",
                    city: "Restaurant city"
                },
                {
                    thumb: "http://localhost:8001/storage/34/conversions/fried_cheese_wonton-thumb.png",
                    name: "Nombre del restaurante",
                    date: "31/12",
                    time: "23:00",
                    diners: 5,
                    address: "Restaurant street",
                    city: "Restaurant city"
                },
                {
                    thumb: "http://localhost:8001/storage/33/conversions/egg_roll-thumb.png",
                    name: "Nombre del restaurante",
                    date: "31/12",
                    time: "23:00",
                    diners: 5,
                    address: "Restaurant street",
                    city: "Restaurant city"
                },
                {
                    thumb: "http://localhost:8001/storage/32/conversions/chicken_dumplings-thumb.png",
                    name: "Nombre del restaurante",
                    date: "31/12",
                    time: "23:00",
                    diners: 5,
                    address: "Restaurant street",
                    city: "Restaurant city"
                },
                {
                    thumb: "http://localhost:8001/storage/34/conversions/fried_cheese_wonton-thumb.png",
                    name: "Nombre del restaurante",
                    date: "31/12",
                    time: "23:00",
                    diners: 5,
                    address: "Restaurant street",
                    city: "Restaurant city"
                },
                {
                    thumb: "http://localhost:8001/storage/33/conversions/egg_roll-thumb.png",
                    name: "Nombre del restaurante",
                    date: "31/12",
                    time: "23:00",
                    diners: 5,
                    address: "Restaurant street",
                    city: "Restaurant city"
                },
                {
                    thumb: "http://localhost:8001/storage/32/conversions/chicken_dumplings-thumb.png",
                    name: "Nombre del restaurante",
                    date: "31/12",
                    time: "23:00",
                    diners: 5,
                    address: "Restaurant street",
                    city: "Restaurant city"
                },
                {
                    thumb: "http://localhost:8001/storage/34/conversions/fried_cheese_wonton-thumb.png",
                    name: "Nombre del restaurante",
                    date: "31/12",
                    time: "23:00",
                    diners: 5,
                    address: "Restaurant street",
                    city: "Restaurant city"
                }
            ],
            mainItems: true
        }
    },
    components: {
        ButtonIcon,
        BaseFullButton
    }
}
</script>

<style scoped>

h1 {
    font-weight: bold;
}

button{
    transition: all 0.1s;
}

</style>
