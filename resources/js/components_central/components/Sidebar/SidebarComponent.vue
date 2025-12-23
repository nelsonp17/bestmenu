<script setup lang="ts">
const { isSidebarOpen } = defineProps<{ isSidebarOpen: boolean }>();

const emit = defineEmits(["update:isSidebarOpen"]);

const toggleSidebar = () => {
  emit("update:isSidebarOpen", !isSidebarOpen);
};
</script>

<template>
  <aside
    :class="[
      'fixed left-0 top-[60px] h-[calc(100vh-60px)] overflow-y-auto bg-gray-800 px-2 text-white transition-all duration-300',
      isSidebarOpen ? 'w-64' : 'w-16',
    ]"
  >
    <nav class="pb-10 pt-2">
      <ul class="space-y-2">
        <!-- Botón para abrir y cerrar el sidebar -->
        <li>
          <button
            href="#"
            class="flex h-10 w-full items-center rounded-md py-2 pl-4 pr-2 text-left text-white hover:bg-gray-700"
            @click="toggleSidebar"
          >
            <i :class="isSidebarOpen ? 'pi pi-times' : 'pi pi-bars'"></i>
            <transition name="fade">
              <span v-if="isSidebarOpen" class="ml-2">Menú</span>
            </transition>
          </button>
        </li>

        <!-- Inicio -->
        <li>
          <router-link
            to="/dashboard"
            :class="[
              'flex h-10 items-center rounded-md py-2 pl-4 pr-2',
              $route.path === '/dashboard'
                ? 'bg-primary font-bold text-white'
                : 'hover:bg-gray-700',
            ]"
          >
            <i class="pi pi-home"></i>
            <transition name="fade">
              <span v-if="isSidebarOpen" class="ml-2">Inicio</span>
            </transition>
          </router-link>
        </li>

        <!-- Tenants -->
        <li>
          <router-link
            :to="{ name: 'dashboard.tenants' }"
            :class="[
              'flex h-10 items-center rounded-md py-2 pl-4 pr-2',
              $route.name === 'dashboard.tenants'
                ? 'bg-primary font-bold text-white'
                : 'hover:bg-gray-700',
            ]"
          >
            <i class="pi pi-building"></i>
            <transition name="fade">
              <span v-if="isSidebarOpen" class="ml-2">Restaurantes</span>
            </transition>
          </router-link>
        </li>

        <!-- E-mails -->
        <li>
          <router-link
            :to="{ name: 'dashboard.emails' }"
            :class="[
              'flex h-10 items-center rounded-md py-2 pl-4 pr-2',
              $route.name === 'dashboard.emails'
                ? 'bg-primary font-bold text-white'
                : 'hover:bg-gray-700',
            ]"
          >
            <i class="pi pi-envelope mr-2"></i>
            <transition name="fade">
              <span v-if="isSidebarOpen" class="ml-2">E-mails</span>
            </transition>
          </router-link>
        </li>

        <!-- Usuarios -->
        <li>
          <router-link
            :to="{ name: 'dashboard.users' }"
            :class="[
              'flex h-10 items-center rounded-md py-2 pl-4 pr-2',
              $route.name === 'dashboard.users'
                ? 'bg-primary font-bold text-white'
                : 'hover:bg-gray-700',
            ]"
          >
            <i class="pi pi-users"></i>
            <transition name="fade">
              <span v-if="isSidebarOpen" class="ml-2">Usuarios</span>
            </transition>
          </router-link>
        </li>

        <!-- Notificaciones -->
        <li>
          <router-link
            :to="{ name: 'dashboard.notifications' }"
            :class="[
              'flex h-10 items-center rounded-md py-2 pl-4 pr-2',
              $route.name === 'dashboard.notifications'
                ? 'bg-primary font-bold text-white'
                : 'hover:bg-gray-700',
            ]"
          >
            <i class="pi pi-bell"></i>
            <transition name="fade">
              <span v-if="isSidebarOpen" class="ml-2">Notificaciones</span>
            </transition>
          </router-link>
        </li>

        <!-- Servicios -->
        <li>
          <router-link
            :to="{ name: 'dashboard.services' }"
            :class="[
              'flex h-10 items-center rounded-md py-2 pl-4 pr-2',
              $route.name === 'dashboard.services'
                ? 'bg-primary font-bold text-white'
                : 'hover:bg-gray-700',
            ]"
          >
            <i class="pi pi-cog"></i>
            <transition name="fade">
              <span v-if="isSidebarOpen" class="ml-2">Servicios</span>
            </transition>
          </router-link>
        </li>

        <!-- Suscripciones -->
        <li>
          <router-link
            :to="{ name: 'dashboard.subscriptions' }"
            :class="[
              'flex h-10 items-center rounded-md py-2 pl-4 pr-2',
              $route.name === 'dashboard.subscriptions'
                ? 'bg-primary font-bold text-white'
                : 'hover:bg-gray-700',
            ]"
          >
            <i class="pi pi-cog"></i>
            <transition name="fade">
              <span v-if="isSidebarOpen" class="ml-2">Suscripciones</span>
            </transition>
          </router-link>
        </li>

        <!-- Métodos de pagos -->
        <li>
          <router-link
            :to="{ name: 'dashboard.method_payment' }"
            :class="[
              'flex h-10 items-center rounded-md py-2 pl-4 pr-2',
              $route.name === 'dashboard.method_payment'
                ? 'bg-primary font-bold text-white'
                : 'hover:bg-gray-700',
            ]"
          >
            <i class="pi pi-cog"></i>
            <transition name="fade">
              <span v-if="isSidebarOpen" class="ml-2">Métodos de pagos</span>
            </transition>
          </router-link>
        </li>

        <li>
          <router-link
            :to="{ name: 'dashboard.customers' }"
            :class="[
              'flex h-10 items-center rounded-md py-2 pl-4 pr-2',
              $route.name === 'dashboard.customers'
                ? 'bg-primary font-bold text-white'
                : 'hover:bg-gray-700',
            ]"
          >
            <i class="pi pi-users"></i>
            <transition name="fade">
              <span v-if="isSidebarOpen" class="ml-2">Clientes</span>
            </transition>
          </router-link>
        </li>

        <!-- Mobile Versions -->
        <li>
          <router-link
            :to="{ name: 'dashboard.mobile-versions' }"
            :class="[
              'flex h-10 items-center rounded-md py-2 pl-4 pr-2',
              $route.name === 'dashboard.mobile-versions'
                ? 'bg-primary font-bold text-white'
                : 'hover:bg-gray-700',
            ]"
          >
            <i class="pi pi-mobile"></i>
            <transition name="fade">
              <span v-if="isSidebarOpen" class="ml-2">Versiones Móviles</span>
            </transition>
          </router-link>
        </li>
      </ul>
    </nav>
  </aside>
</template>

<style scoped>
/* Animación de fade para los textos */
.fade-enter-active {
  transition: opacity 0.2s ease;
  transition-delay: 0.15s; /* Retraso al aparecer */
}

.fade-leave-active {
  transition: opacity 0.1s ease;
  transition-delay: 0s; /* Sin retraso al desaparecer */
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
