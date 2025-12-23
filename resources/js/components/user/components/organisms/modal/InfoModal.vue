<template>
    <div
        id="item-info-modal"
        ref="itemInfoModal"
        class="modal ff-modal info-modal"
        style="z-index: 88"
    >
        <div class="modal-dialog" v-if="itemInfo">
            <div class="modal-header">
                <h3 class="modal-title text-base font-medium">
                    {{ itemInfo.name }}
                </h3>
                <button
                    class="modal-close fa-regular fa-circle-xmark"
                    @click.prevent="infoModalHide"
                ></button>
            </div>

            <!-- * Nueva parte del modal -->
            <div class="modal-body">
                {{ itemInfo.caution }}
            </div>
            <div class="modal-header">
                <h3 class="modal-title text-base font-medium">
                    Nombre comercial del restaurante
                </h3>
            </div>
            <div class="modal-body">
                <p class="flex items-center">
                    <i class="lab lab-location-line mr-2" />
                    <span>Dirección comercial + icono de google maps</span>
                </p>

                <p class="flex">
                    <i class="lab lab-call-calling-linear mr-2" />
                    <span>Teléfono comercial</span>
                </p>

                <p class="flex">
                    <i class="lab lab-calendar-line mr-2" />
                    <span>Reservar</span>
                </p>
            </div>

            <!-- Divider -->
            <!-- <div class="w-full h-0.5 rounded bg-gray-200 mb-10" /> -->
        </div>
    </div>
</template>

<script>

    export default {
        name: "InfoModal",
        components: {

        },
        data() {
            return {
                
            }
        },
        props:{
            itemInfo: {
                required: true
            }
        }
    }
</script>