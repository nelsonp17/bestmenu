import { defineStore } from 'pinia';
import axios from 'axios';

export const useFrontendSignupStore = defineStore('frontendSignup', {
    state: () => ({
        phone: {},
    }),
    getters: {
        getPhone: (state) => state.phone,
    },
    actions: {
        async sendOtp(payload) {
            try {
                const url = "auth/signup/otp";
                const response = await axios.post(url, payload);
                this.phone = { ...payload, otp: response.data.data?.otp }; // Assuming otp is returned in response data
                return response;
            } catch (err) {
                return err; // Re-throw for handling in the component
            }
        },
        async verifyOtp(payload) {
            try {
                const url = "auth/signup/verify";
                const response = await axios.post(url, payload);
                this.phone.status = true; // Assuming verification sets status to true
                return response;
            } catch (err) {
                return err; // Re-throw for handling in the component
            }
        },
        async signup(payload) {
            try {
                const url = "auth/signup/register";
                const response = await axios.post(url, payload);
                this.reset(); // Reset state after successful signup
                return response;
            } catch (err) {
                return err; // Re-throw for handling in the component
            }
        },
        reset() {
            this.phone = {};
        },
    },
});
