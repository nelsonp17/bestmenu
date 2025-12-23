import { fetchGetStruct } from "./fetch.js";
import axios from "axios";

const url = "dashboard/central_notification/";

export const get = async (data) => {
    return await axios.get(`${url}`, data)
}

export const storeOne = async (tenant_id,data) => {
    return await axios.post(`${url}${tenant_id}`, data)
}

export const store = async (data) => {
    return await axios.post(`${url}storeMultiple`, data)
}

export const update = async (tenant_id,notification_id, data) => {
    return await axios.put(`${url}${tenant_id}/${notification_id}`, data)
}

export const show = async (elem_id) => {
    return await fetchGetStruct(`${url}show/${elem_id}`)
}

export const getList = async (company_id, data='') => {
    return await axios.get(`${url}${company_id}${data}`)
}

export const destroy = async (tenant_id,notification_id) => {
    return await axios.delete(`${url}${tenant_id}/${notification_id}`)
}
