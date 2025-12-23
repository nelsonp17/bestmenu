import { defineStore } from 'pinia';
import axios from 'axios';

// 1. Importa todos los stores que necesitas resetear
import { useAdministratorStore } from './administrator';
import { useAdministratorAddressStore } from './administratorAddress';
import { useComercialCompanyStore } from './comercialCompany';
import { useCreditBalanceReportStore } from './creditBalanceReport';
import { useCurrencyStore } from './currency';
import { useCustomerAddressStore } from './customerAddress';
import { useDashboardStore } from './dashboard';
import { useDiningTableStore } from './diningTable';
import { useEmployeeStore } from './employee';
import { useEmployeeAddressStore } from './employeeAddress';
import { useFiscalCompanyStore } from './fiscalCompany';

export const useAuthStore = defineStore('auth', {
  state: () => ({
    authStatus: false,
    authToken: null,
    authInfo: {},
    authMenu: [],
    resetInfo: {
      email: null,
    },
    authPermission: {},
    authDefaultPermission: {},
    authBranchId: null,
  }),
  getters: {
    getAuthStatus: (state) => state.authStatus,
    getAuthToken: (state) => state.authToken,
    getAuthInfo: (state) => state.authInfo,
    getAuthMenu: (state) => state.authMenu,
    getAuthPermission: (state) => state.authPermission,
    getAuthDefaultPermission: (state) => state.authDefaultPermission,
    getResetInfo: (state) => state.resetInfo,
    getAuthBranchId: (state) => state.authBranchId,
  },
  actions: {
    access(payload) {
      this.authLogin(payload);
    },
    async login(payload) {
      try {
        const csrfToken = document.querySelector('meta[name="csrf_token"]').getAttribute('content');
        const res = await axios.post("auth/login", payload, {
            headers: {
              'X-CSRF-TOKEN': csrfToken,
              'Content-Type': 'application/json',
            },
          }
        );
        this.authLogin(res.data);
        return res;
      } catch (err) {
        return err;
      }
    },
    async register(payload) {
      try {
        const res = await axios.post("diner", payload);
        this.authLogin(res.data);
        return res;
      } catch (err) {
        return err;
      }
    },
    async logout() {
      try {
        const res = await axios.post("auth/logout");
        this.authLogout();
        return res;
      } catch (err) {
        return err;
      }
    },
    async forgetPassword(payload) {
      try {
        const res = await axios.post("auth/forgot-password", payload);
        this.forgetPasswordMutation(payload);
        return res;
      } catch (err) {
        return err;
      }
    },
    async verifyCode(payload) {
      try {
        const res = await axios.post("auth/forgot-password/verify-code", payload);
        return res;
      } catch (err) {
        return err;
      }
    },
    async resetPassword(payload) {
      try {
        const res = await axios.post("auth/forgot-password/reset-password", payload);
        this.resetPasswordMutation(res.data.token);
        return res;
      } catch (err) {
        return err;
      }
    },
    async updateAuthInfo(payload) {
      try {
        if (this.authInfo.id === payload.id) {
          this.authInfo = payload;
          return payload;
        } else {
          throw new Error("user data not match");
        }
      } catch (err) {
        return err;
      }
    },
    async GuestLoginVerify(payload) {
      try {
        const res = await axios.post("auth/guest-signup/verify", payload);
        this.authLogin(res.data);
        return res;
      } catch (err) {
        return err;
      }
    },
    loginDataReset() {
      this.authLogout();
    },
    // Mutations equivalents
    authLogin(payload) {
      this.authStatus = true;
      this.authToken = payload.token;
      this.authInfo = payload.user;
      this.authMenu = payload.menu;
      this.authPermission = payload.permission;
      this.authDefaultPermission = payload.defaultPermission;

      console.log("payload", payload);
      this.authBranchId = payload.branch_id;
    },
    authLogout() {
      this.authStatus = false;
      this.authToken = null;
      this.authInfo = {};
      this.authMenu = [];
      this.authPermission = {};
      this.authDefaultPermission = {};

      // 2. Llama al método $reset() de cada store importado
      // Esto los devolverá a su estado inicial.
      useAdministratorStore().$reset();
      useAdministratorAddressStore().$reset();
      useComercialCompanyStore().$reset();
      useCreditBalanceReportStore().$reset();
      useCurrencyStore().$reset();
      useCustomerAddressStore().$reset();
      useDashboardStore().$reset();
      useDiningTableStore().$reset();
      useEmployeeStore().$reset();
      useEmployeeAddressStore().$reset();
      useFiscalCompanyStore().$reset();
    },
    forgetPasswordMutation(payload) {
      this.resetInfo = {
        email: payload.email,
      };
    },
    resetPasswordMutation() {
      this.resetInfo = {
        email: null,
      };
    },
  },
  persist: true,
});
