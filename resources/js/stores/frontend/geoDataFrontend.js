import { defineStore } from "pinia";
import axios from "axios";

export const useGeoDataFrontendStore = defineStore("geoDataFrontend", {
  state: () => ({
    countries: [],
    states: [],
    statesDefault: [],
    cities: [],
  }),

  // getters: {
  //   getCountries: (state) => state.countries,
  // },

  actions: {
    async countriesGraphql() {
      const query = `
        query MyQuery {
          countriesByEnable(enable: true) {
            data {
              cod_country
              name_es
              name_en
              name_native
            }
          }
        }`;

      try {
        const res = await axios.post(`${location.origin}/graphql`, { query });
        const data = res.data;
        if (data.errors) {
          throw data.errors;
        }
        this.countries = res.data.data.countriesByEnable.data;
        return res.data.data.countriesByEnable.data;
      } catch (err) {
        throw err;
      }
    },

    async statesGraphql(payload) {
      const query = `
        query MyQuery {
          statesByCodCountry(cod_country: ${payload}, first: 999999) {
            data {
              cod_country
              codigo_state
              id
              name
            }
          }
        }`;

      try {
        const res = await axios.post(`${location.origin}/graphql`, { query });
        const data = res.data;
        if (data.errors) {
          throw data.errors;
        }
        this.states = res.data.data.statesByCodCountry.data;
        return res.data.data.statesByCodCountry.data;
      } catch (err) {
        return err;
      }
    },

    async states(payload) {
      try {
        const res = await axios.get(`admin/state/${payload}`);
        return res.data.data;
      } catch (err) {
        return err;
      }
    },

    async citiesGraphql(payload) {
      const query = `
        query MyQuery {
          citiesByCodeState(codigo_state: ${payload}, first: 999999) {
            data {
              cod_country
              codigo_state
              id
              name
            }
          }
        }`;

      try {
        const res = await axios.post(`${location.origin}/graphql`, { query });
        const data = res.data;
        if (data.errors) {
          throw data.errors;
        }
        this.cities = res.data.data.citiesByCodeState.data;
        return res.data.data.citiesByCodeState.data;
      } catch (err) {
        return err;
      }
    },

    async cities(payload) {
      try {
        const res = await axios.get(`admin/city/${payload}`);
        return res.data.data;
      } catch (err) {
        console.log(err);
        if (err.data) {
          if (err.data.data) {
            throw err.data.data;
          } else {
            throw err.data;
          }
        } else {
          return err;
        }
      }
    },
  },
});
