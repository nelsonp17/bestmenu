import { defineStore } from "pinia";
import { countryList } from "../api/country.js";
import { stateShow } from "../api/state.js";
import { cityShow } from "../api/city.js";

export const useGeoDataStore = defineStore("geoDataLegacy", {
    state: () => ({
        countries: [],
        cities: [],
        states: [],
        statesDefault: [],
    }),
    actions: {
        async fetchCountries(data = "") {
            this.countries = await countryList(data);
            return this.countries;
        },
        async fetchStates(cod_country, data = "") {
            if (this.states[cod_country] === undefined) {
                const res = await stateShow(cod_country, data);
                this.states = res;
                return res;
            }
            return this.states[cod_country];
        },
        async fetchCities(payload, data = "") {
            this.cities = await cityShow(payload, data);
            return this.cities;
        },
    },
});
