<template>
    <div class="table-filter-div">
                <form class="p-4 sm:p-5 mb-5" @submit.prevent="search">
                    <div class="row">
                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label
                                for="date"
                                class="db-field-title after:hidden"
                                >{{ $t("label.date") }}</label
                            >
                            <VueDatePicker
                                v-model="props.search.date"
                                auto-apply
                                :enable-time-picker="false"
                                placeholder="--/--/--/"
                                text-input>
                            </VueDatePicker>   
                        </div>

                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label
                                for="time"
                                class="db-field-title after:hidden"
                                >{{ $t("label.time") }}</label
                            >

                            <VueDatePicker
                                v-model="props.search.time"
                                auto-apply
                                placeholder="--:--"
                                time-picker
                                hideInputIcon
                                text-input>
                            </VueDatePicker> 
                            
                        </div>

                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label
                                for="diners"
                                class="db-field-title after:hidden"
                                >{{ $t("label.diners") }}</label
                            >
                            <input type="number" name="diners" class="db-field-control" min="0" max="100">
                        </div>

                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label
                                for="table"
                                class="db-field-title after:hidden"
                                >{{ $t("label.table") }}</label
                            >
                            <Select
                                class="db-field-control"
                                id="dining_table_id"
                                v-model="props.search.diningTable"
                                :options="diningTables"
                                optionLabel="table_number"
                                placeholder="--"
                            />
                        </div>

                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label
                                for="client"
                                class="db-field-title after:hidden"
                                >{{ $t("label.client") }}</label
                            >
                            <Select
                                class="db-field-control"
                                id="id"
                                v-model="props.search.userId"
                                :options="customers"
                                optionLabel="name"
                                :filter="true"
                                placeholder="--"
                            />
                        </div>

                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label
                                for="phone"
                                class="db-field-title after:hidden"
                                >{{ $t("label.phone") }}</label
                            >
                            <input type="text" name="phone" class="db-field-control">
                        </div>

                        <div class="col-12 sm:col-6 md:col-4 xl:col-3">
                            <label
                                for="observations"
                                class="db-field-title after:hidden">
                                {{ $t("label.observations_client") }}
                            </label>
                            <input type="text" name="observations" class="db-field-control">
                        </div>

                        <div class="col-12">
                            <div class="flex flex-wrap gap-3 mt-4">
                                <button
                                    class="db-btn py-2 text-white bg-primary"
                                >
                                    <i
                                        class="lab lab-search-line lab-font-size-16"
                                    ></i>
                                    <span>{{ $t("button.search") }}</span>
                                </button>
                                <button
                                    class="db-btn py-2 text-white bg-gray-600"
                                    @click="clear"
                                >
                                    <i
                                        class="lab lab-cross-line-2 lab-font-size-22"
                                    ></i>
                                    <span>{{ $t("button.clear") }}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
</template>

<script setup>
import Select from 'primevue/select';
import VueDatePicker from '@vuepic/vue-datepicker';
import { computed } from 'vue';
import { useDiningTableStore } from '../../../stores/index';
import { useCustomerStore } from '../../../stores/index';

const props = defineProps(['props']);

const diningTableStore = useDiningTableStore();
const customerStore = useCustomerStore();

const diningTables = computed(() => diningTableStore.lists);
const customers = computed(() => customerStore.lists);

const clear = () => {
    props.props.search.paginate = 1;
    props.props.search.page = 1;
    props.props.search.date = null;
    props.props.search.client = null;
    props.props.search.phone = null;
    //list(); // Assuming list() is a method in the parent component
};
</script>
