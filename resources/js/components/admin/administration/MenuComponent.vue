<template>
  <button
    class="settings-btn flex w-full items-center justify-center gap-2 rounded bg-primary p-2 text-white md:hidden"
  >
    <span class="capitalize">{{ $t("menu.settings_menu") }}</span>
    <i class="fa-solid fa-chevron-down text-sm"></i>
  </button>
  <div
    class="h-0 overflow-hidden transition-all duration-300 md:h-auto md:overflow-auto"
  >
    <nav class="db-card p-3">
      <router-link
        :to="{ name: 'admin.administrations.company' }"
        class="db-tab-btn"
      >
        <i class="lab lab-company text-sm"></i>
        {{ $t("menu.company") }}
      </router-link>
      <router-link
        :to="{ name: 'admin.administrations.branch' }"
        class="db-tab-btn"
      >
        <i class="lab lab-branches text-sm"></i>
        {{ $t("menu.branches_company") }}
      </router-link>
      <router-link
        :to="{ name: 'admin.administrations.kitchen' }"
        class="db-tab-btn"
      >
        <i class="lab lab-item-categories text-sm"></i>
        {{ $t("menu.type_restaurant") }}
      </router-link>
      <router-link
        :to="{ name: 'admin.administrations.opening-hours' }"
        class="db-tab-btn"
      >
        <i class="lab lab-company text-sm"></i>
        {{ $t("menu.opening_hours") }}
      </router-link>
      <router-link
        :to="{ name: 'admin.administrations.reservation-schedule' }"
        class="db-tab-btn"
      >
        <i class="lab lab-company text-sm"></i>
        {{ $t("menu.reservation_schedule") }}
      </router-link>
      <router-link
        :to="{ name: 'admin.administrations.days-off' }"
        class="db-tab-btn"
      >
        <i class="lab lab-company text-sm"></i>
        {{ $t("menu.vacation") }}
      </router-link>

      <!-- * Zonas de mesas -->
      <router-link
        :to="{ name: 'admin.administrations.zones-table' }"
        class="db-tab-btn"
      >
        <i class="lab lab-payment-gateway text-sm"></i>
        {{ $t("menu.table_areas") }}
      </router-link>

      <!-- * Zonas de barras -->
      <router-link
        :to="{ name: 'admin.administrations.zones-bar' }"
        class="db-tab-btn"
      >
        <i class="lab lab-payment-gateway text-sm"></i>
        {{ $t("menu.bar_areas") }}
      </router-link>

      <!-- * Secciones Carta -->
      <router-link
        :to="{ name: 'admin.administrations.letter-sections' }"
        class="db-tab-btn"
      >
        <i class="lab lab-item-attributes text-sm"></i>
        {{ $t("menu.letter_sections") }}
      </router-link>

      <router-link
        :to="{ name: 'admin.administrations.itemAttribute' }"
        class="db-tab-btn"
      >
        <i class="lab lab-item-attributes text-sm"></i>
        {{ $t("menu.item_attributes") }}
      </router-link>

      <router-link
        :to="{ name: 'admin.administrations.paymentTypes' }"
        class="db-tab-btn"
      >
        <i class="lab lab-item-attributes text-sm"></i>
        {{ $t("menu.payment_types") }}
      </router-link>

      <router-link
        :to="{ name: 'admin.administrations.other_configurations' }"
        class="db-tab-btn"
      >
        <i class="lab lab-site text-sm"></i>
        {{ $t("menu.other_configurations") }}
      </router-link>

      <router-link
        :to="{ name: 'admin.administration.role' }"
        class="db-tab-btn"
      >
        <i class="lab lab-role-permissions text-sm"></i>
        {{ $t("menu.role_permissions") }}
      </router-link>

      <!-- <router-link
                :to="{ name: 'admin.administrations.paymentGateway' }"
                class="db-tab-btn"
            >
                <i class="lab lab-payment-gateway text-sm"></i>
                {{ $t("menu.payment_gateway") }}
            </router-link> -->

      <!-- <router-link
                :to="{ name: 'admin.administrations.notificationAlert' }"
                class="db-tab-btn"
            >
                <i class="lab lab-license text-sm"></i>
                {{ $t("menu.notification_alert") }}
            </router-link> -->

      <!-- <router-link
                :to="{ name: 'admin.administrations.smsGateway' }"
                class="db-tab-btn"
            >
                <i class="lab lab-sms text-sm"></i>
                {{ $t("menu.sms_gateway") }}
            </router-link> -->

      <!-- <router-link
                :to="{ name: 'admin.administrations.paymentGateway' }"
                class="db-tab-btn"
            >
                <i class="lab lab-payment-gateway text-sm"></i>
                {{ $t("menu.web_reserves") }}
            </router-link> -->
    </nav>
  </div>
</template>
