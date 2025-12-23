<script setup>
import { reactive } from "vue";
import LoadingComponent from "../../components/LoadingComponent.vue";
import CompanyFiscalForm from "./CompanyFiscalForm.vue";
import CompanyLogoForm from "./CompanyLogoForm.vue";

const loading = reactive({
  isActive: false,
});
</script>

<template>
  <LoadingComponent :props="loading" />

  <div id="company" class="db-card db-tab-div active mb-3">
    <div class="db-card-header">
      <h3 class="db-card-title">{{ $t("menu.fiscal_data") }}</h3>
    </div>
    <div class="db-card-body border-b-2">
      <CompanyFiscalForm />
    </div>
  </div>

  <div id="company-logo" class="db-card db-tab-div active mb-3">
    <div class="db-card-body border-b-2">
      <CompanyLogoForm />
    </div>
  </div>
</template>
