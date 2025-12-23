import { defineStore } from 'pinia';
import axios from 'axios';

// Interfaz para el formulario de servicios
export interface Service {
    id: string;
    name: string;
    description: string;
    billing_cycle: string;
    trial_period: boolean;
    trial_duration: number;
    is_test_instance: boolean;
    plan: Record<string, any>;
    data: Record<string, any>;
    term: string;
    deleted_at?: string;
    created_human: string;
    updated_human: string;
    created_data: string;
    updated_data: string;
}

export interface ServiceForm {
    id: string;
    name: string;
    description: string;
    billing_cycle: any;
    trial_period: boolean;
    trial_duration: number;
    is_test_instance: boolean;
    plan: Record<string, any>;
    data: Record<string, any>;
    term: string;
}

export const useServiceStore = defineStore('services_central', {
    state: () => ({
        service: {} as Service,
        services: [] as Service[],
        trashedServices: [] as Service[],
    }),
    actions: {
        async fetchServices() {
            try {
                const response = await axios.get('/dashboard/services');
                this.services = response.data.data.services;
                this.trashedServices = response.data.data.trashed_services;
                this.services.forEach(element => {
                    if(element.data == null) {
                        element.data = {documentation: ""};
                    }
                });
                return response;
            } catch (error) {
                return error;
            }
        },
        async calculeAmount(form:any){
            try {
                return await axios.post("/dashboard/services/calcule_amount/", form);
            } catch (error) {
                return error;
            }
        },
        async getPlans(id:string){
            try {
                return await axios.post(`/dashboard/services/${id}/plans`);
            } catch (error) {
                return error;
            }
        },
        async fetchService(id: string) {
            try {
                const response = await axios.get('/dashboard/services/show/' + id);
                this.service = response.data.data;
                if(this.service.data == null) {
                    this.service.data = {documentation: ""};
                }
                return response;
            } catch (error) {
                return error;
            }
        },
        async createService(data: ServiceForm) {
            try {
                const response = await axios.post('/dashboard/services', data);
                if(response.status === 202 || response.status === 200){
                    await this.fetchServices();
                }
                return response;
            } catch (error) {
                return error;
            }
        },
        async updateService(data: ServiceForm) {
            try {
                const response = await axios.put('/dashboard/services/' + data.id, data);
                if(response.status === 202 || response.status === 200){
                    await this.fetchServices();
                }
                return response;
            } catch (error) {
                return error;
            }
        },
        async deleteService(id: string) {
            try {
                const response = await axios.delete('/dashboard/services/delete/' + id);
                if(response.status === 202 || response.status === 200){
                    await this.fetchServices();
                }
                return response;
            } catch (error) {
                return error;
            }
        },
        async deleteForce(id:string) {
            try {
                const response = await axios.delete('/dashboard/services/delete/force/' + id);
                if(response.status === 202 || response.status === 200){
                    await this.fetchServices();
                }
                return response;
            } catch (error) {
                return error;
            }
        },
        async recover(id:string) {
            try {
                const response = await axios.post('/dashboard/services/recover/' + id);
                if(response.status === 200){
                    await this.fetchServices();
                }
                return response;
            } catch (error) {
                return error;
            }
        },
    },
});
