// import { defineStore } from "pinia";
// import appService from "../services/appService";
// import axios from "axios";

// export const useTypeRestaurantStore = defineStore("typeRestaurant", {
//     state: () => ({
//         lists: [],
//         page: {},
//         pagination: [],
//         show_elem: {},
//         temp: {
//             temp_id: null,
//             isEditing: false,
//         },
//     }),
//     actions: {
//         // todos los tipos de comidas
//         async fetchLists (params='', administrations=false) {
//             let request = '';
//             if(params != ''){
//                 request = appService.requestHandler(params);
//             }
//             const res = await axios.get(`admin/setting/type-restaurant/${data}`)

//             const data = res.data;
//             this.lists = data.data;
//             this.page = data.meta;
//             this.pagination = data.data;

//             return data.data;
//         },
//         async save(data) {
//             let res;
//             if (this.temp.isEditing) {
//                 data.form.append("_method", "PUT");
//                 res = await axios.post(`admin/setting/type-restaurant/${this.temp.temp_id}`, data.form);
//             } else {
//                 res = await axios.post(`admin/setting/type-restaurant`, data.form);
//             }

//             const search = await this.fetchLists(data.search);
//             this.reset();

//             return res;
//         },
//         async edit(branch) {
//             this.temp = branch;
//         },
//         async destroy(data) {
//             const res = await axios.delete(`admin/setting/type-restaurant/${data.id}`);
//             await this.fetchLists(data.search);
//             return res;
//         },
//         async show(id) {
//             const res = await axios.get(`admin/setting/type-restaurant/show/${id}`);
//             this.show_elem = res.data.data;

//             return res.data.data;
//         },
//         async reset() {
//             this.temp.temp_id = null;
//             this.temp.isEditing = false;
//         },
//     },
// });
