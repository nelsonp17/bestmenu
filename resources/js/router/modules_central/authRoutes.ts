export default [
    {
        path: '/login',
        component: () => import("../../components_central/frontend/auth/LoginComponent.vue"),
        name: 'auth.login',
        meta: {
            isFrontend: true,
            auth: false
        }
    },
    {
        path: '/forget-password',
        component: () => import("../../components_central/frontend/auth/ForgetPasswordComponent.vue"),
        name: 'auth.forgetPassword',
        meta: {
            isFrontend: true,
            auth: false
        }
    },
    {
        path: '/forget-password/verify',
        name: 'auth.verifyEmail',
        component: () => import("../../components_central/frontend/auth/VerifyEmailComponent.vue"),
        meta: {
            isFrontend: true,
            auth: false
        }
    },
    {
        path: '/forget-password/reset-password',
        name: 'auth.resetPassword',
        component: () => import("../../components_central/frontend/auth/ResetPasswordComponent.vue"),
        meta: {
            isFrontend: true,
            auth: false
        }
    }

];
