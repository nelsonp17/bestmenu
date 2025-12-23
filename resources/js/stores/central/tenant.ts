import axios from 'axios';
import { defineStore } from 'pinia';

export interface Country {
    id: number;
    cod_country: number;
    name_en: string;
    name_es: string;
    iso3: string;
    iso2: string;
    latitude: number | null;
    longitude: number | null;
    name_native: string;
    enable: boolean;
    created_at: string;
    updated_at: string;
}

export interface State {
    id: number;
    name: string;
    codigo_state: number;
    state_code: string;
    latitude: number | null;
    longitude: number | null;
    cod_country: number;
    created_at: string;
    updated_at: string;
}

export interface City {
    id: number;
    name: string;
    latitude: number | null;
    longitude: number | null;
    codigo_state: number;
    cod_country: number;
    created_at: string;
    updated_at: string;
}

export interface Domain {
    id: number;
    domain: string;
    tenant_id: string;
    created_at: string;
    updated_at: string;
}

export interface Company {
    id: string;
    name: string;
    email: string;
    nif: string | null;
    website: string | null;
    phone: string | null;
    zip_code: string;
    address: string;
    cod_state: number;
    cod_country: number;
    city_id: number;
    super_admin: boolean;
    status: string;
    deleted_at: string | null;
    created_at: string;
    updated_at: string;
    country?: Country; // Added based on the provided data
    state?: State;     // Added based on the provided data
    city?: City;       // Added based on the provided data
}

export interface TenancyCompany {
    id: number;
    tenant_id: string;
    company_id: string;
    created_at: string;
    updated_at: string;
    company: Company;
}

export interface MaintenanceModeT{
    time:number;
    message:string|null;
    retry: null|string|number;
    allowed:Record<string,any>;
}
export interface Tenant {
    id: string;
    created_at: string;
    updated_at: string;
    data: null;
    tenancy_db_name: string;
    tenancy_company: TenancyCompany;
    domains: Domain[];
    domain?: Domain | null; // Made optional based on the provided data structure
    statistics?: any;
    maintenance_mode?: MaintenanceModeT;
    plan: any;
    is_testing: false;
    date_end: string;
    date_start: string;
}
export type Contact = {
    id: number;
    name: string;
    phone: string;
    email: string;
    created_at: string;
    updated_at: string;
};

export type Tenants = Tenant[];

export interface TenantState {
    tenants: Tenant[];
    selectedTenant: Tenant | null;
    contact: Contact
}

export const useTenantStore = defineStore('tenant', {
    state: (): TenantState => ({
        tenants: [],
        selectedTenant: null,
        contact: {} as Contact,
    }),

    actions: {
        async fetchTenants() {
            try {
                const response = await axios.get('/dashboard/tenant');
                this.tenants = response.data;
                this.tenants.forEach(tenant => {
                    // tenant.domains = tenant.domains.map((domain: Domain) => ({
                    //     ...domain,
                    //     domain: domain.domain.replace('https://', '').replace('http://', ''),
                    // }));
                    tenant.domain = tenant.domains[0] || null;
                });

            } catch (error) {
                console.error('Error fetching tenants:', error);
            }
        },
        setTenants(tenants: Tenant[]) {
            this.tenants = tenants;
        },

        addTenant(tenant: Tenant) {
            this.tenants.push(tenant);
        },

        updateTenant(updatedTenant: Tenant) {
            const index = this.tenants.findIndex(t => t.id === updatedTenant.id);
            if (index !== -1) {
                this.tenants[index] = updatedTenant;
            }
        },

        async deleteTenant(tenantId: string) {
            try{
                const res = await axios.delete(`/dashboard/tenant/${tenantId}`);
                if(res.status === 200) {
                    console.log('Tenant deleted successfully');
                }
                this.tenants = this.tenants.filter(t => t.id !== tenantId);
                return true;
            }catch (error) {
                console.error('Error deleting tenant:', error);
                return false;
            }
        },

        selectTenant(tenant: Tenant) {
            this.selectedTenant = tenant;
        },

        clearSelectedTenant() {
            this.selectedTenant = null;
        },

        async fetchContact(tenantId: string) {
            try{
                const res = await axios.post(`/dashboard/tenant/contacts/${tenantId}`);
                this.contact = res.data.data;
                return res;
            }catch (error) {
                console.error('Error deleting tenant:', error);
                return false;
            }
        },
    },
});
