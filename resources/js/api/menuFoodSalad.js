import { fetchGetStruct } from "./fetch.js";
import axios from "axios";

const url = "admin/menu-food/salad/";

export const getList = async (id,  data='') => {
    // console.log("get: " + `${url}${id}/${data}`)
    return await axios.get(`${url}${id}/${data}`)
}

export const save = async (data, menu_food_id) => {
    return await axios.post(`${url}${menu_food_id}`, data)
}

export const update = async (id, salad_id, data) => {
    return await axios.put(`${url}${id}/${salad_id}`, data)
}

export const destroy = async (id, salad_id) => {
    return await axios.delete(`${url}${id}/${salad_id}`)
}

export const show = async (id, salad_id) => {
    return await fetchGetStruct(`${url}${id}/show/${salad_id}`)
}
