import { defineStore } from "pinia";
import {items,nameListItems,menu,nameListMenu} from '@/api/articlesReport'
import appService from "../services/appService";

export const useArticlesReport = defineStore("articlesReport", {
    state: () => ({
        items: {
            lists: [],
            nameList: [],
            page: {},
            pagination: [],
        },
        menu: {
            lists: [],
            nameList: [],
            page: {},
            pagination: [],
        },
    }),
    actions: {
        async getItems (params={}){
            let request = appService.requestHandler(params);
            const res = await items(request)
            console.log("items", res)
            this.items.lists = res.data.data;
            this.items.page = res.data.meta;
            this.items.pagination =  res.data.data;
            return this.items.lists;

        },
        async getMenu (params={}){
            let request = appService.requestHandler(params);
            const res = await menu(request)
            console.log("menu", res)
            this.menu.lists = res.data.data;
            this.menu.page = res.data.meta;
            this.menu.pagination = res.data.data;
            return this.menu.lists;
        },
        async getNameListItems (){
            const res = await nameListItems()
            this.items.nameList = res;
            return res;
        },
        async getNameListMenu (){
            const res = await nameListMenu()
            this.menu.nameList = res;
            return res;
        },
    },
});
