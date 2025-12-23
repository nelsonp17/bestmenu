import axios from "axios";
import { fetchGetStruct } from "./fetch.js";

export const stateShow = async (payload, data='') => {
  return await fetchGetStruct(`admin/state/${payload}${data}`)
}
