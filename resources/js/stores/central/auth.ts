import { defineStore } from 'pinia';
import axios from 'axios';

interface AuthState {
    authStatus: boolean;
    authToken: string | null;
    authInfo: any; // Ajusta el tipo según tu modelo de usuario
    resetInfo: {
        email: string | null;
    };
}

export const useAuthStore = defineStore('auth', {
    state: (): AuthState => ({
        authStatus: false,
        authToken: null,
        authInfo: {},
        resetInfo: {
            email: null,
        },
    }),
    getters: {
        getAuthStatus: (state) => state.authStatus,
        getAuthToken: (state) => state.authToken,
        getAuthInfo: (state) => state.authInfo,
        getResetInfo: (state) => state.resetInfo,
    },
    actions: {
        async login(payload: any): Promise<any> {
            try {
                const res = await axios.post('auth/login', payload);
                this.authLogin(res.data);
                return res;
            } catch (err: any) {
                throw err;
            }
        },
        async refreshToken(payload: any): Promise<any> {
            try {
                const res = await axios.post('refresh-token', payload);
                this.authToken = payload.token;
                return res;
            } catch (err: any) {
                throw err;
            }
        },
        async register(payload: any): Promise<any> {
            try {
                const res = await axios.post('diner', payload);
                this.authLogin(res.data);
                return res;
            } catch (err: any) {
                throw err;
            }
        },
        async logout(): Promise<any> {
            try {
                const res = await axios.post('auth/logout');
                this.authLogout();
                return res;
            } catch (err: any) {
                // si da error 401 eliminamos el token
                if (err.response.status === 401) {
                    this.authLogout();
                }
                throw err;
            }
        },
        async forgetPassword(payload: any): Promise<any> {
            try {
                const res = await axios.post('auth/forgot-password', payload);
                this.forgetPasswordMutation(payload);
                return res;
            } catch (err: any) {
                throw err;
            }
        },
        async verifyCode(payload: any): Promise<any> {
            try {
                const res = await axios.post('auth/forgot-password/verify-code', payload);
                return res;
            } catch (err: any) {
                throw err;
            }
        },
        async resetPassword(payload: any): Promise<any> {
            try {
                const res = await axios.post('auth/forgot-password/reset-password', payload);
                this.resetPasswordMutation();
                return res;
            } catch (err: any) {
                throw err;
            }
        },
        async updateAuthInfo(payload: any): Promise<any> {
            if (this.authInfo.id === payload.id) {
                this.authInfoMutation(payload);
                return payload;
            } else {
                throw new Error('user data not match');
            }
        },
        async GuestLoginVerify(payload: any): Promise<any> {
            try {
                const res = await axios.post('auth/guest-signup/verify', payload);
                this.authLogin(res.data);
                return res;
            } catch (err: any) {
                throw err;
            }
        },
        loginDataReset(): void {
            this.authLogout();
        },
        authLogin(payload: any): void {
            this.authStatus = true;
            this.authToken = payload.token;
            this.authInfo = payload.user;
        },
        authLogout(): void {
            this.authStatus = false;
            this.authToken = null;
            this.authInfo = {};
        },
        forgetPasswordMutation(payload: any): void {
            this.resetInfo = {
                email: payload.email,
            };
        },
        resetPasswordMutation(): void {
            this.resetInfo = {
                email: null,
            };
        },
        authInfoMutation(payload: any): void {
            this.authInfo = payload;
        },
    },
    persist: true, // Habilita la persistencia para todo el store
});