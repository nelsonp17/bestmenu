<template>
    <div class="modal-dialog max-w-[350px]" >
        <div class="modal-header hidden-print">
            <h3 class="modal-title text-base font-medium">{{ $t("menu.free_tables") }}</h3>
            <button class="modal-close fa-regular fa-circle-xmark" @click.stop="infoModalHide"></button>
        </div>
        <div class="flex items-center" >
            <div class="modal-body font-medium w-full">
                <section>
                    <div class="">
                        <input
                            class="border bg-slate-200 p-1 w-full"
                            type="text"
                            v-model="searchTerm"
                            placeholder="Buscar mesa..."
                        />
                    </div>
                    <div class="tables-list" v-if="groupedZones.length > 0">
                        <div
                            class="m-2"
                            v-for="(zone, zoneIndex) in groupedZones"
                            :key="zone"
                        >
                            <h2>{{ groupedZones[zoneIndex][0].zone_name}}</h2>

                            <div
                                class="card justify-content-center m-2 ml-5 flex"
                                v-for="table in zone">
                                <Checkbox
                                    v-model="tables"
                                    name="table"
                                    :value="table"
                                />
                                <label
                                    class="ml-1">
                                    {{ $t('label.table') }} {{ table.table_number }}

                                    <i
                                        class="lab lab-information ml-2 lab-font-size-20 text-red-500 transition"
                                        v-if="table?.waiter?.length > 0" >
                                    </i>
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="transition-all duration-300 ease-linear">
                        <div class="flex flex-wrap gap-3">
                            <button
                                @click.prevent="updateTables"
                                class="db-btn bg-primary py-2 text-white">
                                <i class="lab lab-save"></i>
                                <span>{{ $t("menu.select_table") }}</span>
                            </button>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

</template>

<script setup>
import appService from '../../../services/appService';
import Checkbox from "primevue/checkbox";
import { ref, computed, onMounted } from 'vue';
import { useDiningTableStore } from '../../../stores/index';

const props = defineProps({
    infoModalHide: {
        type: Function,
        required: true
    },
    ocuppiedTables: {
        type: Array,
        required: true
    }
});

const diningTableStore = useDiningTableStore();

const tables = ref([]);
const searchTerm = ref(null);

const diningTables = computed(() => diningTableStore.lists);

const filteredTables = computed(() => {
    if (!searchTerm.value) return diningTables.value;

    return diningTables.value.filter((table) => table.mesa_zona_name.includes(searchTerm.value));
});

const groupedZones = computed(() => {
    if (filteredTables.value.length == 0) return [];

    const group = filteredTables.value.sort((a, b) => parseFloat(a.zone_id) - (b.zone_id));

    let tables = [[]];
    let currentZone = group[0].zone_id;
    let index = 0;

    filteredTables.value.map((e) => {
        if (currentZone < e.zone_id) {
            currentZone = e.zone_id;
            index++;
            tables.push([]);
        }
        tables[index].push(e);
    });

    tables.forEach(element => {
        element.sort((a, b) => parseFloat(a.table_number) - (b.table_number));
    });

    return tables;
});

const updateTables = () => {
    props.infoModalHide();
    emit("updateTables", tables.value);
};

const emit = defineEmits(['updateTables']);

onMounted(() => {
});
</script>

<style scoped>

.modal-cancel-div {
    width: 550px;
    height: 300px;
}
.tables-list {
    max-height: 350px;
    overflow-y: auto;
}
</style>
