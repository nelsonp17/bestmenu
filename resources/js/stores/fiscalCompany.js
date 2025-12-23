import { defineStore } from 'pinia';
import axios from 'axios';

export const useFiscalCompanyStore = defineStore('fiscalCompany', {
    state: () => ({
        company: {

        }
    }),
    getters: {
        getCompany: (state) => state.company
    },

    actions: {
        async company() {
            try {
                const res = await axios.get('admin/administrations/company/fiscal');
                this.company = res.data.data;
                return res;
            } catch (err) {
                return err;
            }
        },
        async save(payload) {
            try {
                const res = await axios.put("admin/administrations/company/fiscal", payload);
                this.company = payload;
                return res;
            } catch (err) {
                return err;
            }
        }
    },
});
