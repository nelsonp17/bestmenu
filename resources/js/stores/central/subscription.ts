import axios from "axios";
import { defineStore } from "pinia";
import appService from "../../services/appService";

// Based on App\Models\ClientSubscription and App\Enums\SubscriptionStatus
export interface ClientSubscription {
  id: string;
  payment_method_id?: string;
  company_id: string;
  service_id: string;
  suspended_at?: string | null;
  starts_at?: string;
  ends_at?: string;
  suspended_by?: number | null;
  trial_ends_at?: string | null;
  is_trial: boolean;
  is_demo: boolean;
  status:
    | "active"
    | "suspended"
    | "trialing"
    | "past_due"
    | "cancelled"
    | "unpaid";
  data?: Record<string, any>;
  plan?: string;
  created_at?: string;
  updated_at?: string;

  // Relationships (optional, based on what the API returns)
  company?: { id: string; name: string };
  service?: { id: string; name: string };
}

export const useSubscriptionStore = defineStore("subscription", {
  state: () => ({
    subscriptions: [] as ClientSubscription[],
    subscription: {} as ClientSubscription,
  }),
  actions: {
    /**
     * Fetches all subscriptions from the new endpoint.
     * Corresponds to: GET /subscriptions/company/{company_id} (assuming a general fetch all endpoint is available or can be made)
     * For now, let's assume a new general endpoint GET /subscriptions
     */
    async fetchAllSubscriptions(payload: Record<any, any> = {}) {
      let url = "/dashboard/subscriptions";
      if (payload) {
        url = url + appService.requestHandler(payload);
      }
      try {
        // This is a guess. The backend route needs to provide all subscriptions.
        const response = await axios.get(url);
        this.subscriptions = response.data.data;
        return response;
      } catch (error) {
        console.error("Error fetching all subscriptions:", error);
        return error;
      }
    },

    /**
     * Creates a standard subscription.
     * Corresponds to: POST /subscriptions/create
     */
    async createSubscription(payload: {
      company_id: string;
      interval_days: number;
      service_id: string;
      plan?: string;
      total: number;
      payment_method_name: string;
      user_id: string;
      data: Record<any, any>;
    }) {
      try {
        return await axios.post("/dashboard/subscriptions/create", payload);
      } catch (error) {
        return error;
      }
    },

    /**
     * Creates a demo subscription.
     * Corresponds to: POST /subscriptions/demo
     */
    async createDemoSubscription(payload: {
      company_id: string;
      service_id: string;
      user_id?: string;
    }) {
      try {
        return await axios.post("/dashboard/subscriptions/demo", payload);
      } catch (error) {
        return error;
      }
    },

    /**
     * Creates a trial subscription.
     * Corresponds to: POST /subscriptions/trial
     */
    async createTrialSubscription(payload: {
      company_id: string;
      service_id: string;
      user_id?: string;
      interval_days: number;
    }) {
      try {
        return await axios.post("/dashboard/subscriptions/trial", payload);
      } catch (error) {
        return error;
      }
    },

    /**
     * Suspends an active subscription.
     * Corresponds to: POST /subscriptions/suspend
     */
    async suspendSubscription(payload: {
      company_id: string;
      service_id: string;
      user_id?: string;
    }) {
      try {
        return await axios.post("/dashboard/subscriptions/suspend", payload);
      } catch (error) {
        return error;
      }
    },

    /**
     * Reactivates a suspended subscription.
     * Corresponds to: POST /subscriptions/reactivate
     */
    async reactivateSubscription(payload: {
      company_id: string;
      service_id: string;
      user_id?: string;
    }) {
      try {
        return await axios.post("/dashboard/subscriptions/reactivate", payload);
      } catch (error) {
        return error;
      }
    },

    /**
     * Fetches subscriptions for a specific company.
     * Corresponds to: GET /subscriptions/company/{company_id}
     */
    async fetchSubscriptionsByCompany(companyId: number) {
      try {
        const response = await axios.get(
          `/dashboard/subscriptions/company/${companyId}`,
        );
        // Depending on the use case, you might replace the main list or handle this data separately.
        let res = response.data;
        if (res.length > 0) {
          this.subscription = res[0];
        }
        return response;
      } catch (error) {
        console.error(
          `Error fetching subscriptions for company ${companyId}:`,
          error,
        );
        return error;
      }
    },
  },
});
