// import LoginComponent from "../../components/frontend/auth/LoginComponent.vue";
// import RegisterComponent from "../../components/frontend/auth/RegisterComponent.vue";
// import ForgetPasswordComponent from "../../components/frontend/auth/ForgetPasswordComponent.vue";
// import VerifyEmailComponent from "../../components/frontend/auth/VerifyEmailComponent.vue";
// import ResetPasswordComponent from "../../components/frontend/auth/ResetPasswordComponent.vue";

export default [
    {
        path: '/login',
        component: () => import("../../components/frontend/auth/LoginComponent.vue"),
        name: 'auth.login',
        meta: {
            isFrontend: true,
            auth: false
        }
    },
    {
        path: '/forget-password',
        component: () => import("../../components/frontend/auth/ForgetPasswordComponent.vue"),
        name: 'auth.forgetPassword',
        meta: {
            isFrontend: true,
            auth: false
        }
    },
    
    {
        path: '/forget-password/reset-password',
        name: 'auth.resetPassword',
        component: () => import("../../components/frontend/auth/ResetPasswordComponent.vue"),
        meta: {
            isFrontend: true,
            auth: false
        }
    }

];
