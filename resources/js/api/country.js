import { fetchGetStruct } from "./fetch.js";
import axios from "axios";

export const countryAdminList = async (data='') => {
    return await fetchGetStruct(`admin/administrator/countries${data}`)
}
export const countryCodeList = async (data='') => {
    return await fetchGetStruct(`admin/country/countries${data}`)
}

export const countryAdminShow = async (payload, data='') => {
    return await fetchGetStruct(`admin/administrator/show/${payload}${data}`)
}

export const countryList = async (data='') => {
    return await fetchGetStruct(`admin/country/countries${data}`)
}
