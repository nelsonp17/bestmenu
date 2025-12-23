import { defineStore } from "pinia";
import axios from "axios";
import { countryCodeList } from "../api/country.js";

export const useCountryCodeStore = defineStore("countryCode", {
  state: () => ({
    lists: [],
    list: [],
    show: [],
    codeShow: [],
  }),
  actions: {
    async fetchClearList() {
      this.lists = {};
    },
    async fetchLists(data = "") {
      this.lists = await countryCodeList(data);
      return this.lists;
    },
    async fetchList(data = "") {
      if (this.list <= 0) {
        this.list = await countryCodeList(data);
      }
      return this.list;
    },
    async fetchLocation(codeCountry, codigoState){
      try {
        const res = await axios.get(`admin/country/location/?code_country=${codeCountry}&codigo_state=${codigoState}`);
        this.show = res.data.data;
        return res;
      } catch (err) {
        return err;
      }
    },

    async fetchShow(payload) {
      try {
        const res = await axios.get(`admin/administrator/show/${payload}`);
        this.show = res.data.data;
        return res;
      } catch (err) {
        return err;
      }
    },

    async adminCodeShow(iso3) {
      return new Promise((resolve, reject) => {
        let url = `admin/country-code/show/${iso3}`;
        axios
          .get(url)
          .then((res) => {
            this.codeShow = res.data.data;
            resolve(res);
          })
          .catch((err) => {
            reject(err);
          });
      });
    },
  },
});
