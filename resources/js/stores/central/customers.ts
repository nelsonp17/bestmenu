import { defineStore } from "pinia";
import axios from "axios";

interface Customer {
  id?: string;
  name: string;
  email: string;
  nif?: string;
  phone?: string;
  country_code?: string;
  address?: string;
  zip_code?: string;
  is_mobile?: boolean;
  created_at?: string;
  updated_at?: string;
  country?: {
    name_es: string;
    name_en: string;
  } | null;
  city?: {
    name: string;
  } | null;
}

interface PaginatorInfo {
  count: number;
  currentPage: number;
  firstItem: number;
  hasMorePages: boolean;
  lastItem: number;
  lastPage: number;
  perPage: number;
  total: number;
}

interface CustomerStoreState {
  lists: Customer[];
  mobileUsersCount: number;
  webUsersCount: number;
  page: PaginatorInfo | null;
  pagination: any[];
  show: any;
  isLoading: boolean;
  subdomain: string;
}

export const useCentralCustomerStore = defineStore("centralCustomer", {
  state: (): CustomerStoreState => ({
    lists: [],
    mobileUsersCount: 0,
    webUsersCount: 0,
    page: null,
    pagination: [],
    show: {},
    isLoading: false,
    subdomain: `${location.origin}/graphql`,
  }),

  getters: {
    totalCustomers: (state) => state.page?.total || 0,
    mobileCustomers: (state) =>
      state.lists.filter((customer) => customer.is_mobile).length,
    webCustomers: (state) =>
      state.lists.filter((customer) => !customer.is_mobile).length,
    customersWithPhone: (state) =>
      state.lists.filter(
        (customer) => customer.phone && customer.phone.trim() !== "",
      ).length,
    customersWithAddress: (state) =>
      state.lists.filter(
        (customer) => customer.address && customer.address.trim() !== "",
      ).length,
  },

  actions: {
    async fetchUserCustomersGraphql(payload?: {
      name?: string;
      nif?: string;
      email?: string;
      phone?: string;
      first?: number;
      page?: number;
    }) {
      this.isLoading = true;

      try {
        // Construir variables para la query GraphQL
        const variables: any = {};

        // Paginación
        if (payload?.first) variables.first = payload.first;
        if (payload?.page) variables.page = payload.page;

        const query = `
          query GetUserCustomers($first: Int, $page: Int) {
            userCustomers(first: $first, page: $page) {
              data {
                id
                name
                email
                nif
                phone
                country_code
                address
                zip_code
                is_mobile
                created_at
                updated_at
                country {
                  name_es
                  name_en
                }
                city {
                  name
                }
              }
              paginatorInfo {
                count
                currentPage
                firstItem
                hasMorePages
                lastItem
                lastPage
                perPage
                total
              },
              mobileUsersCount
              webUsersCount
            }
          }`;

        const res = await axios.post(this.subdomain, { query, variables });

        if (res.data?.errors) {
          console.error('GraphQL Errors:', res.data.errors);
          throw new Error(`GraphQL Error: ${res.data.errors.map((e: any) => e.message).join(', ')}`);
        }

        if (res.data?.data?.userCustomers) {
          // Ordenar por fecha de creación (más recientes primero)
          const sortedCustomers = res.data.data.userCustomers.data.sort(
            (a: Customer, b: Customer) => {
              const dateA = new Date(a.created_at || "");
              const dateB = new Date(b.created_at || "");
              return dateB.getTime() - dateA.getTime(); // Orden descendente (más reciente primero)
            },
          );

          this.lists = sortedCustomers;
          this.page = res.data.data.userCustomers.paginatorInfo;
          this.pagination = res.data.data.userCustomers;
          this.mobileUsersCount = res.data.data.userCustomers.mobileUsersCount;
          this.webUsersCount = res.data.data.userCustomers.webUsersCount;

          return sortedCustomers;
        }

        return [];
      } catch (err) {
        console.error("Error fetching user customers:", err);
        throw err;
      } finally {
        this.isLoading = false;
      }
    },

    async fetchUserCustomerByNif(nif: string) {
      try {
        // Simplificar la query similar al tenant que funciona
        const query = `
          query GetUserCustomer {
            userCustomer(nif: "${nif}") {
              id
              nif
              name
              email
              phone
              country_code
              address
              zip_code
              is_mobile
              created_at
              updated_at
              city {
                id
                name
              }
              country {
                name_es
                name_en
              }
            }
          }`;

        console.log('Searching for NIF:', nif);
        console.log('GraphQL Query:', query);

        const res = await axios.post(this.subdomain, { query });

        console.log('GraphQL Response:', res.data);

        if (res.data?.errors) {
          console.error('GraphQL Errors:', res.data.errors);
          throw new Error(`GraphQL Error: ${res.data.errors.map((e: any) => e.message).join(', ')}`);
        }

        if (res.data?.data?.userCustomer) {
          console.log('Customer found:', res.data.data.userCustomer);
          this.show = res.data.data.userCustomer;
          return res.data.data.userCustomer;
        }

        console.log('No customer found for NIF:', nif);
        return null;
      } catch (err) {
        console.error("Error fetching user customer by NIF:", err);
        throw err;
      }
    },

    async searchByNif(nif: string) {
      if (!nif || nif.trim() === '') {
        // Si no hay término de búsqueda, cargar todos los customers
        return this.fetchUserCustomersGraphql({ first: 20, page: 1 });
      }

      try {
        const customer = await this.fetchUserCustomerByNif(nif.trim());
        if (customer) {
          // Si encontramos un customer, lo ponemos en la lista
          this.lists = [customer];
          this.page = {
            count: 1,
            currentPage: 1,
            firstItem: 1,
            hasMorePages: false,
            lastItem: 1,
            lastPage: 1,
            perPage: 1,
            total: 1
          };
          return [customer];
        } else {
          // Si no encontramos nada, lista vacía
          this.lists = [];
          this.page = {
            count: 0,
            currentPage: 1,
            firstItem: 0,
            hasMorePages: false,
            lastItem: 0,
            lastPage: 1,
            perPage: 0,
            total: 0
          };
          return [];
        }
      } catch (err) {
        console.error("Error searching by NIF:", err);
        // En caso de error, mostrar lista vacía
        this.lists = [];
        this.page = {
          count: 0,
          currentPage: 1,
          firstItem: 0,
          hasMorePages: false,
          lastItem: 0,
          lastPage: 1,
          perPage: 0,
          total: 0
        };
        return [];
      }
    },

    async searchCustomers(searchTerm: string) {
      // Por ahora solo búsqueda por NIF, ya que es lo único disponible en GraphQL
      return this.searchByNif(searchTerm);
    },

    clearShow() {
      this.show = {};
    },

    clearLists() {
      this.lists = [];
      this.page = null;
      this.pagination = [];
    },
  },
});
