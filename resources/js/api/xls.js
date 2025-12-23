import axios from "axios";
import appService from "@/services/appService.js";

const url_report_articles = `admin/export/report/articles`

export const export_articles = async (params = {}) => {
    console.log("params", params)
    let request = appService.requestHandler(params);
    return await _export(url_report_articles+request)
}

export const _export = async (url) => {
    try{
        const res = await axios.get(url, {responseType: 'blob'})
        return res.data;
    }catch(error){
        console.log(error)
    }
}
