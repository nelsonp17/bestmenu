import { defineStore } from "pinia";
import axios from "axios";
import appService from "../services/appService";
// import ENV from "@/config/env";

export const useCustomerStore = defineStore("customer", {
  state: () => ({
    lists: [],
    current_customer: [],
    page: {},
    pagination: [],
    show: {},
    temp: {
      temp_id: null,
      isEditing: false,
    },
    myOrders: [],
    orderPage: {},
    orderPagination: [],
    subdomain: `${location.origin}/graphql`,
    // domain: ENV.API_URL + "/graphql"
  }),
  actions: {
    async fetchUserCustomerGraphql(payload) {
      const query = `
        query MyQuery {
          userCustomer(nif: \"${payload}\") {
            nif
            name
            address
            city {
              cod_country
              codigo_state
              id
            }
            zip_code
            phone
            email
          }
        }`;

      console.log(query);

      try {
        const res = await axios.post(this.subdomain, { query });
        return res;
      } catch (err) {
        return err;
      }
    },

    async fetchListGraphql(payload) {
      const variables = {
        first: parseInt(payload.per_page),
        page: payload.page,
      };
      if (payload?.name && payload.name.trim() !== "")
        variables.name = payload.name.trim();
      if (payload?.nif && payload.nif.trim() !== "")
        variables.nif = payload.nif.trim();
      if (payload?.email && payload.email.trim() !== "")
        variables.email = payload.email.trim();
      if (payload?.phone && payload.phone.trim() !== "")
        variables.phone = payload.phone.trim();

      const query = `
        query MyQuery($name: String, $nif: String, $email: String, $phone: String, $first: Int, $page: Int) {
          customers(name: $name, nif: $nif, email: $email, phone: $phone, first: $first, page: $page) {
            data {
              id
              user_customer_id
              user_customer {
                id
                is_mobile
                created_at
                name
                nif
                address
                zip_code
                email
                country_code
                phone
                city {
                  id
                  name
                  cod_country
                  codigo_state
                }
              }
            }
            paginatorInfo {
              total
              count
              currentPage
              perPage
              firstItem
              hasMorePages
              lastItem
              lastPage
            }
          }
        }`;

      try {
        const res = await axios.post(this.subdomain, { query, variables });
        if (res.data.data.customers) {
          this.lists = res.data.data.customers.data;
          const paginatorInfo = res.data.data.customers.paginatorInfo;
          this.page = {
            from: paginatorInfo.firstItem,
            to: paginatorInfo.lastItem,
            total: paginatorInfo.total,
          };
          this.pagination = {
            data: res.data.data.customers.data,
            current_page: paginatorInfo.currentPage,
            last_page: paginatorInfo.lastPage,
            per_page: paginatorInfo.perPage,
            total: paginatorInfo.total,
          };
        }
        return res.data.data.customers;
      } catch (err) {
        return err;
      }
    },

    async fetchList(payload) {
      try {
        let url = "admin/customer";
        if (payload) {
          url = url + appService.requestHandler(payload);
        }

        const res = await axios.get(url);

        this.lists = res.data.data;
        this.page = res.data.meta;
        this.pagination = res.data;
        return res;
      } catch (err) {
        return err;
      }
    },

    async fetchLists(payload) {
      return this.fetchList(payload);
    },

    async saveGraphql(payload) {
      const query = `
        mutation FindOrCreateUser {
          findOrCreateUserCustomerByNif(input: {
            nif: \"${payload.form.nif}\"
            name: \"${payload.form.name}\"
            address: \"${payload.form.address}\"
            cod_country: ${payload.form.cod_country}
            codigo_state: ${payload.form.codigo_state}
            city_id: ${payload.form.city_id}
            zip_code: \"${payload.form.zip_code}\"
            country_code: \"${payload.form.country_code}\"
            phone: \"${payload.form.phone}\"
            email: \"${payload.form.email}\"
          })
          {
            id
            nif
            name
            email
            phone
          }
        }`;

      try {
        const res = await axios.post(this.subdomain, { query });

        const data = res.data;
        if (data.errors) {
          throw data.errors;
        }

        // res.data.data.findOrCreateUserCustomerByNif;
        this.reset();

        return res;
      } catch (err) {
        throw err;
      }
    },

    async updateGraphql(payload) {
      console.log(payload);
      const query = `
      mutation MyMutation {
        updateUserCustomer(
          id: \"${payload.id}\"
          input: {
            nif: \"${payload.form.nif}\"
            name: \"${payload.form.name}\"
            address: \"${payload.form.address}\"
            cod_country: ${payload.form.cod_country}
            cod_state: ${payload.form.codigo_state}
            city_id: ${payload.form.city_id}
            zip_code: \"${payload.form.zip_code}\"
            country_code: \"${payload.form.country_code}\"
            phone: \"${payload.form.phone}\"
            email: \"${payload.form.email}\"
          }
        ) {
          id
          name
        }
      }`;

      console.log(this.domain);
      console.log(query);

      try {
        const res = await axios.post(this.subdomain, { query });

        return res;
      } catch (err) {
        throw err;
      }
    },

    async save(payload) {
      try {
        let method = axios.post;
        let url = "/admin/customer";

        if (this.temp.isEditing) {
          // Para Laravel, usar POST con _method=PUT cuando es FormData
          method = axios.post;
          url = `/admin/customer/${this.temp.temp_id}`;
          // Agregar _method para que Laravel lo interprete como PUT
          if (payload.form instanceof FormData) {
            payload.form.append("_method", "PUT");
          }
        }

        const res = await method(url, payload.form);
        await this.fetchList(payload.search);
        this.reset();
        return res;
      } catch (err) {
        throw err;
      }
    },

    edit(payload) {
      this.temp.temp_id = payload;
      this.temp.isEditing = true;
    },

    editAction(payload) {
      this.temp.temp_id = payload;
      this.temp.isEditing = true;
    },

    async destroy(payload) {
      try {
        const res = await axios.delete(`admin/customer/${payload.id}`);
        await this.fetchListGraphql(payload.search);
        return res;
      } catch (err) {
        return err;
      }
    },

    async destroyAction(payload) {
      try {
        const res = await axios.delete(`admin/customer/${payload.id}`);
        await this.fetchListGraphql(payload.search);
        return res;
      } catch (err) {
        return err;
      }
    },

    async fetchShow(payload) {
      try {
        const res = await axios.get(`admin/customer/show/${payload}`);
        this.show = res.data.data;
        return res;
      } catch (err) {
        return err;
      }
    },

    reset() {
      this.temp.temp_id = null;
      this.temp.isEditing = false;
    },

    async register(payload) {
      try {
        const res = await axios.post("admin/users", payload);
        // Note: Original had commit("list", res.data) which seems like a typo
        // Should probably be this.lists = res.data or similar
        return res;
      } catch (err) {
        return err;
      }
    },

    async export(payload) {
      try {
        let url = "admin/customer/export";
        if (payload) {
          url = url + appService.requestHandler(payload);
        }
        const res = await axios.get(url, { responseType: "blob" });
        return res;
      } catch (err) {
        return err;
      }
    },

    async exportAction(payload) {
      try {
        let url = "admin/customer/export";
        if (payload) {
          url = url + appService.requestHandler(payload);
        }
        const res = await axios.get(url, { responseType: "blob" });
        return res;
      } catch (err) {
        return err;
      }
    },

    async changePassword(payload) {
      try {
        const res = await axios.post(
          `/admin/customer/change-password/${payload.id}`,
          payload.form,
        );
        return res;
      } catch (err) {
        return err;
      }
    },

    async changeImage(payload) {
      try {
        const res = await axios.post(
          `/admin/customer/change-image/${payload.id}`,
          payload.form,
          {
            headers: {
              "Content-Type": "multipart/form-data",
            },
          },
        );
        this.show = res.data.data;
        return res;
      } catch (err) {
        return err;
      }
    },

    async myOrders(payload) {
      try {
        let url = `admin/customer/my-order/${payload.id}`;
        if (payload.search) {
          url = url + appService.requestHandler(payload.search);
        }
        const res = await axios.get(url);
        if (typeof payload?.vuex === "undefined" || payload?.vuex === true) {
          this.myOrders = res.data.data;
          this.orderPage = res.data.meta;
          this.orderPagination = res.data;
        }
        return res;
      } catch (err) {
        return err;
      }
    },
  },
});
