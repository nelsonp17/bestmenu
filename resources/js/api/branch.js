import axios from "axios";
import { fetchGetStruct } from "./fetch.js";

const url = "admin/administrations/branch/";

export const getList = async (data='') => {
    return await axios.get(`${url}`)
}

export const save = async (data) => {
    return await axios.post(`${url}`, data)
}

export const update = async (id, data) => {
    return await axios.put(`${url}${id}`, data)
}

export const destroy = async (id) => {
    return await axios.delete(`${url}${id}`)
}

export const show = async (id) => {
    return await fetchGetStruct(`${url}show/${id}`)
}