<script setup>
import { ref } from "vue";
import EditTemplateComponent from "./EditTemplateComponent.vue";

const isTemplateVisible = ref(true);

// Variables reactivas en el componente padre
const mainColor = ref("1E3A8A");
const titleColor = ref("FFFFFF");
const secondaryColor = ref("F9A826");
const textColor = ref("000000");
const restaurantName = ref("[Nombre Comercial del Restaurante]");
const textOne = ref(
    "Gracias por visitarnos. Adjuntamos a este email su factura.",
);
const textTwo = ref("Para cualquier aclaración, no dude en contactarnos.");
const selectedImage = ref("images/theme/theme-favicon-logo.png");

// * Methods
const closeTemplate = () => {
    window.close();
};
</script>

<template>
    <!-- ...código existente... -->
    <div class="flex flex-col md:flex-row">
        <!-- Columna izquierda: plantilla del email -->
        <div class="w-full p-2 md:w-[60%] bg-[#F7F7FC]">
            <!-- Incluir la plantilla existente aquí -->
            <div
                :class="[
                    'mx-auto',
                    'max-w-full',
                    'overflow-hidden',
                    'rounded-lg',
                    'bg-white',
                    'shadow-md',
                    'sm:max-w-xl',
                    'md:max-w-2xl',
                    'lg:max-w-3xl',
                ]"
            >
                <div
                    class="p-4 text-center text-white"
                    :style="{ backgroundColor: `#${mainColor}` }"
                >
                    <div class="mb-4">
                        <!-- Mostrar la imagen aquí -->
                        <img
                            v-if="selectedImage"
                            :src="selectedImage"
                            alt="Imagen del Template"
                            class="mx-auto h-16 w-auto"
                        />
                    </div>
                    <h1
                        class="text-xl font-bold sm:text-2xl"
                        :style="{ color: `#${titleColor}` }"
                    >
                        {{ restaurantName }}
                    </h1>
                </div>

                <div class="p-4 text-gray-800 sm:p-6">
                    <h2 class="mb-2 text-lg font-semibold sm:mb-4 sm:text-xl">
                        Estimado [Nombre del Cliente]
                    </h2>
                    <p class="mb-4 text-sm sm:text-base">
                        {{ textOne }}
                    </p>

                    <div class="mb-6 rounded border border-gray-300 p-4">
                        <p><strong>Factura:</strong> #F-2024-001</p>
                        <p><strong>Fecha:</strong> [DD/MM/YYYY]</p>
                        <p><strong>Mesa:</strong> [Número de Mesa]</p>
                        <p><strong>Camarero:</strong> [Nombre del Mesero]</p>
                    </div>

                    <table
                        class="mb-6 w-full border-collapse text-left text-sm sm:text-base"
                    >
                        <thead>
                            <tr>
                                <th class="border-b px-4 py-2">Cantidad</th>
                                <th class="border-b px-4 py-2">Descripción</th>
                                <th class="border-b px-4 py-2">Precio Unit.</th>
                                <th class="border-b px-4 py-2">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border-b px-4 py-2">2</td>
                                <td class="border-b px-4 py-2">
                                    Salmón a la parrilla
                                </td>
                                <td class="border-b px-4 py-2">$24,99</td>
                                <td class="border-b px-4 py-2">$49,98</td>
                            </tr>
                            <!-- ...otras filas de productos... -->
                            <tr class="bg-orange-100 font-semibold">
                                <td colspan="3" class="border-b px-4 py-2">
                                    Subtotal
                                </td>
                                <td class="border-b px-4 py-2">$77,47</td>
                            </tr>
                            <!-- ...otros totales... -->
                            <tr class="bg-orange-100 font-semibold">
                                <td colspan="3" class="px-4 py-2">Total</td>
                                <td class="px-4 py-2">$85,99</td>
                            </tr>
                        </tbody>
                    </table>

                    <a
                        href="https://lacocinademaria.com/pagar-factura"
                        class="mt-4 inline-block rounded-full px-4 py-2 text-sm transition duration-300 sm:px-6 sm:py-3 sm:text-base"
                        :style="{
                            backgroundColor: `#${mainColor}`,
                            color: `#${titleColor}`,
                        }"
                        >Ver Documento</a
                    >

                    <p class="mt-4 text-sm sm:mt-6 sm:text-base">
                        {{ textTwo }}
                    </p>
                </div>

                <div
                    class="p-4 text-center text-white"
                    :style="{
                        backgroundColor: `#${secondaryColor}`,
                        color: `#${textColor}`,
                    }"
                >
                    <p class="text-sm sm:text-base">
                        [Nombre Comercial del Restaurante]
                    </p>
                    <p class="text-sm sm:text-base">
                        Av. Principal #123, Ciudad
                    </p>
                    <p class="text-sm sm:text-base">Tel: (555) 123-4567</p>
                </div>
            </div>
            <!-- ...código existente... -->
        </div>
        <!-- Columna derecha: formulario de edición -->

        <EditTemplateComponent
            @close="closeTemplate"
            v-model:mainColor="mainColor"
            v-model:titleColor="titleColor"
            v-model:secondaryColor="secondaryColor"
            v-model:textColor="textColor"
            v-model:restaurantName="restaurantName"
            v-model:textOne="textOne"
            v-model:textTwo="textTwo"
            v-model:selectedImage="selectedImage"
        />
    </div>
</template>
