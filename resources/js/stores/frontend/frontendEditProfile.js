import { defineStore } from 'pinia';
import axios from 'axios';
import appService from '../../services/appService'; // Assuming you still need this service

export const useFrontendEditProfileStore = defineStore('frontendEditProfile', {
    state: () => ({
        profile: {},
    }),
    getters: {
        getProfile: (state) => state.profile,
    },
    actions: {
        async updateProfile(payload) {
            try {
                const response = await axios.put('/profile', payload);
                this.profile = response.data.data;
                return response;
            } catch (err) {
                return err; // Re-throw the error for handling in the component
            }
        },
        async changeImage(payload) {
            try {
                const formData = new FormData(); // Assuming payload contains form data
                for (const key in payload) {
                    formData.append(key, payload[key]);
                }

                const response = await axios.post(`/profile/change-image`, formData, {
                    headers: {
                        'Content-Type': 'multipart/form-data',
                    },
                });
                this.profile = response.data.data;
                return response;
            } catch (err) {
                return err; // Re-throw the error for handling in the component
            }
        },
        async changePassword(payload) {
            try {
                const response = await axios.put(`/profile/change-password`, payload);
                this.profile = response.data.data; // Update profile if needed
                return response;
            } catch (err) {
                return err; // Re-throw the error for handling in the component
            }
        },
    },
});
