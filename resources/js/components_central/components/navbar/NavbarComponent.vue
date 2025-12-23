<template>
    <header class="fixed w-full z-10">
        <nav class=" bg-gray-800 p-4">
            <div class="container mx-auto max-w-full flex justify-between items-center">
                <router-link to="/dashboard" class="text-white font-bold text-xl">Panel de control</router-link>
                <div class="flex items-center space-x-4">

                    <button @click="toggle" aria-label="Share" class="flex items-center space-x-2 text-gray-300 hover:text-white">
                        <img src="/images/avatar/admin.svg" alt="Avatar" class="bg-white w-8 h-8 rounded-full">
                        <span>Admin</span>
                    </button>

                    <Popover ref="op">
                        <div class="flex flex-col gap-4 w-[10rem]">
                            <div>
                                <span class="font-medium block mb-2">Tu usuario</span>
                                <ul class="list-none p-0 m-0 flex flex-col gap-4">
                                    <!-- el link de perfil es el que debo cambiar, asi como debo crear una ruta que acceda a esa vista dentro del dashboard -->
                                    <li class="flex items-center">
                                        <router-link to="/dashboard/profile" @click="close">
                                            <span>Perfil</span>
                                        </router-link>
                                    </li>
                                    <li class="flex items-center">
                                        <router-link to="/dashboard/change_access" @click="close">
                                            <span>Cambiar acceso</span>
                                        </router-link>
                                    </li>
                                    <li class="flex items-center">
                                        <button @click="logout" :disabled="logoutDis">Cerrar Sesión</button>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </Popover>
                </div>
            </div>
        </nav>
    </header>
</template>


<script setup lang="ts">
import { ref } from "vue";
import Popover from 'primevue/popover';
import { useAuthStore } from "@/stores/central/auth";
import { useRouter } from "vue-router";
import { useToastService } from "@/components_central/services/useToastService";


const authStore = useAuthStore();
const op = ref();
const router = useRouter()
const toastService = useToastService()
const logoutDis = ref(false)

const toggle = (event: any) => {
    op.value.toggle(event);
}

const logout = async () => {
    logoutDis.value = true
    try{
        const res = await authStore.logout()
        console.log(res)
        router.push({name: "auth.login"})
    }catch(e){
        console.log(e)
        toastService.error("Error: Se produjo un error en la comunicación con servidor")
    }
    logoutDis.value = false
}
const close = () => {
    op.value.toggle(false);
}
</script>
