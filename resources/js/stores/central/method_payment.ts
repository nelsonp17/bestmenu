import axios from 'axios';
import { defineStore } from 'pinia';

export interface PaymentMethod {
    id?: string;
    provider: string;
    provider_customer_id?: string;
    method_type: string;
    created_at: string;
    updated_at: string;
    // status?: string; // Example
}
export const useMethodPaymentStore = defineStore('method_payment', {
    state: () => ({
        method_payments: [] as PaymentMethod[],
        method_payment: {} as PaymentMethod,
    }),
    actions: {
        async fetchMethodPayments() {
            try {
                const response = await axios.get("/dashboard/method_payments");
                this.method_payments = response.data.data;
            } catch (error) {
                return error;
            }
        },
        async createMethodPayment(data: PaymentMethod) {
            try {
                const response = await axios.post("/dashboard/method_payments", data);
                if(response.status === 202 || response.status === 200){
                    this.fetchMethodPayments();
                }
                return response;
            } catch (error) {
                return error;
            }
        },
        async updateMethodPayment(id: string, data: PaymentMethod) {
            try {
                const response = await axios.put(`/dashboard/method_payments/${id}`, data);
                if(response.status === 202 || response.status === 200){
                    this.fetchMethodPayments();
                }
                return response;
            } catch (error) {
                return error;
            }
        },
        async deleteMethodPayment(id: string) {
            try {
                const response = await axios.delete(`/dashboard/method_payments/${id}`);
                if(response.status === 202 || response.status === 200){
                    this.fetchMethodPayments();
                }
                return response;
            } catch (error) {
                return error;
            }
        },
    },
});
