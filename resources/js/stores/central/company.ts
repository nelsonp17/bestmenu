import { defineStore } from "pinia";
import axios from "axios";

export const useCompanyCentralStore = defineStore("company_central", {
  state: () => ({
    company: {},
    superCompany: {},
    companies: [] as { id: string; [key: string]: any }[],
  }),
  actions: {
    async fetchCompany() {
      try {
        const response = await axios.get("/dashboard/company");
        this.companies = response.data.data;
        return response;
      } catch (error) {
        if (axios.isAxiosError(error) && error.response) {
          return error.response;
        }
        return error;
      }
    },
    async updateCompany(data: any, isSuper: boolean) {
      try {
        const response = await axios.put(
          "/dashboard/company/super/" + data.id,
          data,
        );
        this.company = response.data.data;
        if (isSuper) {
          this.superCompany = response.data.data;
        } else {
          this.companies = this.companies.map((company: any) => {
            if (company.id === response.data.data.id) {
              return response.data.data;
            }
            return company;
          });
        }

        return response;
      } catch (error) {
        if (axios.isAxiosError(error) && error.response) {
          return error.response;
        }
        throw error;
      }
    },
    async fetchSuperCompany() {
      try {
        const response = await axios.get("/admin/company/super");
        this.superCompany = response.data.data;
        return response.data;
      } catch (error) {
        if (axios.isAxiosError(error) && error.response) {
          return error.response;
        }
        return error;
      }
    },
    async deleteCompany(id: string) {
      try {
        const response = await axios.delete("/dashboard/company/super/" + id);
        this.companies = this.companies.filter(
          (company: any) => company.id !== id,
        );
        return response;
      } catch (error) {
        if (axios.isAxiosError(error) && error.response) {
          return error.response;
        }
        return error;
      }
    },
  },
});
