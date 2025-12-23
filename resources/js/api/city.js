import { fetchGetStruct } from "./fetch.js";

export const cityShow = async (payload, data = "") => {
    // console.log(payload);
    return await fetchGetStruct(`admin/city/${payload}${data}`);
};
