<template>
  <Dialog v-model:visible="props.visible" modal header="Estado del Tenant" :style="{ width: '50vw' }" :breakpoints="{ '1199px': '75vw', '575px': '90vw' }">
    <div class="grid grid-cols-2 gap-2 m-0">
      <div>
        <strong>Nombre:</strong>
        {{ props.tenant.tenancy_company.company.name }}
      </div>
      <div>
        <strong>Email:</strong>
        {{ props.tenant.tenancy_company.company.email }}
      </div>
      <div>
        <strong>Teléfono:</strong>
        {{ props.tenant.tenancy_company.company.phone }}
      </div>
      <div>
        <strong class="mr-5">Estado actual:</strong>
        <TagStatus :status="props.tenant.status" />
      </div>
    </div>

    <div class="flex gap-4 my-4 items-start">
        <label for="city" class="min-w-[120px] required self-start">Cambiar estado</label>
        <div class="flex-auto flex flex-col">
            <Select v-model="status" :options="selectStatus" option-value="value" optionLabel="name"
                placeholder="Seleccione una opción" :highlightOnSelect="false"
                class="w-full db-field-control rounded-md" />
        </div>
    </div>

    <template #footer>
      <Button label="Cancelar" icon="pi pi-times" @click="closeModal" class="p-button-text mr-2 rounded-md" />
      <Button label="Guardar" icon="pi pi-check" @click="saveStatus" autofocus class="p-button-success rounded-md" />
    </template>
  </Dialog>
</template>

<script setup>
import { ref, defineProps, defineEmits, onMounted } from 'vue';
import Button from 'primevue/button';
import Dialog from 'primevue/dialog';
import { Select, Tag } from 'primevue';
import TagStatus from './TagStatus.vue';
import { useToastHandlerStore } from '@/stores/central/toast_handler';
import { useToastService } from '@/components_central/services/useToastService';
import axios from 'axios';

const props = defineProps({
  visible: Boolean,
  tenant: Object
});
const toastHandler = useToastHandlerStore()
const toastService = useToastService();
const status = ref('')
const selectStatus = ref([
    { name: 'Activado', value: 'ACTIVE' },
    // { name: 'Expirado', value: 'EXPIRED' },
    { name: 'Suspendido', value: 'SUSPENDED' },
    // { name: 'Marcado para eliminar', value: 'MARKED FOR DELETION' },
    // { name: 'Proceso de elimicación', value: 'ELIMINATION PROCESS' },
    // { name: 'Eliminado', value: 'DELETED' },
])
onMounted(()=>{
  toastHandler.toastService = toastService
})
const emit = defineEmits(['update:visible', 'save']);

const closeModal = () => {
  emit('update:visible', false);
};

const saveStatus = async () => {
  if(!status.value){
    toastService.error("Campo obligatorio")
    return;
  }
  try{
    const res = await axios.post(`/dashboard/tenant/change_status/${props.tenant.id}/${status.value}`)
    toastHandler.handleAlertRes(res)
  }catch(e){
    toastHandler.handleAlertRes(e)
    return;
  }
  emit('save');
  closeModal();
};
</script>
