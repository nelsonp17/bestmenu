<script setup>
import QrcodeVue from "qrcode.vue";
import { ref, computed, onMounted } from "vue";
import { useRoute } from "vue-router";
import { useI18n } from "vue-i18n";
import {
  useBranchStore,
  useDefaultAccessStore,
  useDiningTableStore,
  useGlobalStateStore
} from "@/stores";
const route = useRoute();
const { t: $t } = useI18n();
const diningtableStore = useDiningTableStore();
const branchStore = useBranchStore();
const defaultAccessStore = useDefaultAccessStore();
const globalStateStore = useGlobalStateStore();


const printObj = ref({
  id: "print",
  popTitle: $t("menu.dining_tables"),
});
const qrCode = ref(null);

const branch = computed(() => {
  return branchStore.show;
});

const diningTable = computed(() => {
  return diningtableStore.show;
});

// ${ENV.API_URL}/#/user/qr/${diningTable.value.table_number}/
const qrValue = computed(()=>{
  return JSON.stringify({
    tenant_id: diningtableStore.show?.tenant_id || "",
    table_number: diningtableStore.show?.table_number || 0,
    is_qr_code: true,
    type: "dining_table",
    branch_id: diningtableStore.show?.branch_id || 0,
  })
});

const defaultBranch = ref(null);

onMounted(() => {
  globalStateStore.isLoading = true;

  defaultAccessStore
    .fetchAccessData(route.params.id)
    .then((res) => {
      defaultBranch.value = res.data.data.branch_id;
      branchStore.fetchShow(res.data.data.branch_id).catch();
    })
    .catch();

  diningtableStore
    .fetchShow(route.params.id)
    .then((res) => {
    })
    .catch((error) => {
    });
  globalStateStore.isLoading = false;
});

// * Nuevo método para descargar el código QR
const downloadQRCode = (table_number) => {
  const qrCodeElement = qrCode.value?.$el;

  if (qrCodeElement) {
    const svgData = new XMLSerializer().serializeToString(qrCodeElement);
    const canvas = document.createElement("canvas");
    const ctx = canvas.getContext("2d");
    const img = new Image();

    img.onload = function () {
      canvas.width = img.width;
      canvas.height = img.height;
      ctx.drawImage(img, 0, 0);
      const jpegData = canvas.toDataURL("image/jpeg");
      const link = document.createElement("a");
      link.href = jpegData;
      link.download = `qrcode-table-\${table_number}.jpg`;
      link.click();
    };

    img.src = "data:image/svg+xml;base64," + btoa(svgData);
  } else {
    console.error("SVG element not found");
  }
};

</script>

<template>
  <div class="col-12">
    <div class="db-card">
      <div class="db-card-header">
        <h3 class="db-card-title">{{ $t("menu.dining_tables") }}</h3>

        <div class="db-card-filter">
          <button
            class="db-btn h-[37px] bg-primary text-white"
            @click="downloadQRCode(diningTable.table_number)"
          >
            <svg
              data-v-7deb1745=""
              class="ov-icon"
              aria-hidden="true"
              width="19.2"
              height="19.2"
              viewBox="0.48 0.48 23.04 23.04"
              fill="currentColor"
              style="font-size: 1.2em"
            >
              <path fill="none" d="M0 0h24v24H0V0z"></path>
              <path
                d="M19.35 10.04A7.49 7.49 0 0012 4C9.11 4 6.6 5.64 5.35 8.04A5.994 5.994 0 000 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM19 18H6c-2.21 0-4-1.79-4-4 0-2.05 1.53-3.76 3.56-3.97l1.07-.11.5-.95A5.469 5.469 0 0112 6c2.62 0 4.88 1.86 5.39 4.43l.3 1.5 1.53.11A2.98 2.98 0 0122 15c0 1.65-1.35 3-3 3zm-5.55-8h-2.9v3H8l4 4 4-4h-2.55z"
              ></path>
            </svg>
            {{ $t("button.download_qr") }}
          </button>

          <!-- <button @click="downloadQRCode">Descargar QR</button> -->

          <button
            class="db-btn h-[37px] bg-primary text-white"
            v-print="printObj"
          >
            <i class="lab lab-printer-line lab-font-size-17"></i>

            {{ $t("button.print") }}
          </button>
        </div>
      </div>

      <div class="db-card-body" id="print">
        <!-- <img class="mx-auto mb-1 w-36" :src="setting.theme_logo" alt="logo" /> -->

        <div class="flex justify-center">
          <span
            class="rounded bg-[#F9F2E2] px-3 py-1 font-medium text-[#F6A609]"
          >
            {{ branch.name }}
          </span>
          <!-- <span
                        class="rounded bg-[#F9F2E2] px-3 py-1 font-medium text-[#F6A609]"
                    >
                        {{ companyLists.name }}
                    </span> -->
        </div>

        <p class="text-center">
          <span class="mt-4 block uppercase">{{
            $t("menu.digital_letter")
          }}</span>
        </p>

        <qrcode-vue
          ref="qrCode"
          class="mx-auto my-4 w-60 sm:w-64"
          :value="qrValue"
          :size="320"
          level="H"
          render-as="svg"
        />

        <!-- <img
                    class="mx-auto my-4 w-48 sm:w-60"
                    :src="diningTable.qr_code"
                    alt="qrcode"
                /> -->

        <p class="mb-6 text-center">
          <span class="block uppercase"
            >{{ $t("label.table") }} {{ diningTable.table_number }}</span
          >
        </p>
      </div>
    </div>
  </div>
</template>

<style scoped>
@page {
  size: auto; /* auto es el valor inicial */
  margin: 0mm; /* afecta el margen en la configuración de impresión */
}

/* Fuentes cargadas desde CDN */

@media print {
  /* body,
  html {
    height: 100%;
    margin: 0;
    padding: 0;
  } */
  #print {
    display: flex;
    flex-direction: column;
    justify-content: start;
    align-items: center;
    height: 100vh; /* 100% de la altura de la vista */
    width: 100vw; /* 100% del ancho de la vista */
    box-sizing: border-box;
  }
}
</style>
