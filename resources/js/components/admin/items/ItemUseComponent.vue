<script setup>
import { ref, reactive, onMounted, computed } from "vue";
import { useItemStore } from "../../../stores/item";
import { useI18n } from "vue-i18n";
import Select from "primevue/select";
import Dialog from "primevue/dialog";

const { t: $t } = useI18n();
const itemStore = useItemStore();

const emits = defineEmits(["use-item"]);

const visible = ref(false);
const selectedItem = ref(null);

const items = computed(() => {
  return itemStore.itemAll;
});

onMounted(async () => {
  await itemStore.fetchAll();
});

const useItem = () => {
  if (selectedItem.value) {
    const itemData = items.value.find(item => item.id === selectedItem.value);
    if (itemData) {
      emits('use-item', itemData);
    }
  }
  visible.value = false;
};

</script>

<template>
  <button
    @click="visible = true"
    type="button"
    class="db-btn h-9 text-white bg-primary"
  >
    <i class="lab lab-copy-line"></i>
    <span>{{ $t("button.use_letter") }}</span>
  </button>

  <Dialog v-model:visible="visible" modal :header="$t('button.use_letter')" :style="{ width: '50rem' }">
    <div class="grid-cols-1 sm:grid-cols-2">
        <div class="col-12 sm:col-6 md:col-4 xl:col-12">
            <label for="item_id" class="db-field-title after:hidden">{{
            $t("label.item")
            }}</label>
            <Select
                id="item_id"
                v-model="selectedItem"
                filter
                :options="items"
                optionLabel="name"
                optionValue="id"
                :placeholder="$t('label.select_item')"
                class="db-field-control"
                dropdownIcon="pi pi-sort-down-fill"
            />
        </div>
        <div class="col-12">
            <div class="mt-4 flex flex-wrap gap-3">
                <button @click="useItem" class="db-btn py-2 text-white bg-primary">
                    <i class="lab lab-check-line lab-font-size-16"></i>
                    <span>{{ $t("button.select") }}</span>
                </button>
                <button @click="visible = false" class="db-btn py-2 text-white bg-gray-600">
                    <i class="lab lab-close-line-2 lab-font-size-22"></i>
                    <span>{{ $t("button.cancel") }}</span>
                </button>
            </div>
        </div>
    </div>
  </Dialog>
</template>
