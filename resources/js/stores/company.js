import { defineStore } from "pinia";
import axios from "axios";
import { updateCompany } from "../api/company.js";

export const useCompanyStore = defineStore("company", {
  state: () => ({
    lists: [],
    currentCompany: [],
    currentMethodPayment: [],
  }),
  actions: {
    async company() {
      if (this.currentCompany.length === 0) {
        try {
          const res = await axios.get("admin/administrations/company");
          this.currentCompany = res?.data?.data ?? null;
          return res;
        } catch (err) {
          return err;
        }
      } else {
        return Promise.resolve({ data: { data: this.currentCompany } });
      }
    },

    companyInstance: async function () {
      if (this.currentCompany.length == 0) {
        const res = await this.company();
        return res?.data?.data ?? null;
      }
      return this.currentCompany;
    },

    async update(id, data) {
      try {
        const res = await updateCompany(id, data);
        // Actualizar currentCompany con los datos recibidos
        this.currentCompany = res?.data?.data ?? null;
        return this.currentCompany;
      } catch (err) {
        return err;
      }
    },

    async getMethodPayment() {
      try {
        const res = await axios.get(`admin/method_payment`);
        this.currentMethodPayment = res?.data?.data ?? null;
        return res;
      } catch (err) {
        return err;
      }
    },

    async paymentMethodBankAccount(data) {
      try {
        return await axios.post(`admin/method_payment/save/bank_account`, data);
      } catch (err) {
        return err;
      }
    },
    // Esto dará error de validación porque es requerido el email de paypal
    async paymentMethodPaypal(data) {
      try {
        return await axios.post(`admin/method_payment/save/paypal`, data);
      } catch (err) {
        return err;
      }
    },
    // Esto dará error de validación porque es requerido el stripe_customer_id, ejemplo: cus_AbCdEfG123
    async paymentMethodStripe(data) {
      try {
        return await axios.post(`admin/method_payment/save/stripe`, data);
      } catch (err) {
        return err;
      }
    },
  },
});
