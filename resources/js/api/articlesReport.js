// import axios from "axios";
import { fetchGetStruct } from "./fetch.js";
import axios from "axios";

const articlesReport = "admin/articles-report/";
const listItems = articlesReport + "items/";
const namesItems = listItems + "name-list";
const listMenu = articlesReport + "menu/";
const namesMenu = listMenu + "name-list";

export const items = async (data='') => {
    return await axios.get(`${listItems}${data}`)
}
export const nameListItems = async () => {
    return await fetchGetStruct(namesItems)
}
export const menu = async (data='') => {
    return await axios.get(`${listMenu}${data}`)
}
export const nameListMenu = async () => {
    return await fetchGetStruct(namesMenu)
}
