<script setup>
import { computed } from "vue";
import { useAuthStore } from "@/stores";

// const frontendSettingStore = useFrontendSettingStore();
const authStore = useAuthStore();

// const setting = computed(() => {
//     return frontendSettingStore.lists;
// });

const menus = computed(() => {
  // console.log("authStore.authMenu", authStore.authMenu);
  return authStore.authMenu;
});
</script>

<template>
  <aside class="db-sidebar">
    <div class="db-sidebar-header">
      <button class="fa-solid fa-xmark xmark-btn close-db-menu"></button>
    </div>
    <!-- {{ menus }}-->
    <nav class="db-sidebar-nav" v-if="menus.length > 0">
      <ul class="db-sidebar-nav-list" v-for="menu in menus" :key="menu">
        <li class="db-sidebar-nav-item" v-if="menu.url === '#'">
          <a href="javascript:void(0);" class="db-sidebar-nav-title">
            {{ $t("menu." + menu.language) }}
          </a>
        </li>

        <li class="db-sidebar-nav-item" v-else>
          <router-link :to="'/admin/' + menu.url" class="db-sidebar-nav-menu">
            <i class="text-sm" :class="menu.icon"></i>
            <span class="flex-auto text-base">{{
              $t("menu." + menu.language)
            }}</span>
          </router-link>
        </li>

        <template v-if="menu.children">
          <li
            class="db-sidebar-nav-item"
            v-for="children in menu.children"
            :key="children.id"
          >
            <router-link
              v-if="children.language !== 'pos'"
              :to="'/admin/' + children.url"
              class="db-sidebar-nav-menu"
            >
              <i class="text-sm" :class="children.icon"></i>
              <span class="flex-auto text-base">{{
                $t("menu." + children.language)
              }}</span>
            </router-link>
          </li>
        </template>
      </ul>
    </nav>
  </aside>
</template>
