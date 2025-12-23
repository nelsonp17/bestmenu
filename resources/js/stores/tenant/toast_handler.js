import { defineStore } from 'pinia';
// import { useToastServiceTenant } from "@/services/useToastServiceTenant";

// if (err.response && err.response.data) {
//     if (err.response.data.errors) {
//         errors.value = err.response.data.errors;
//     }
//     if (err.response.data.message) {
//         alertService.error(err.response.data.message);
//     }
// } else {
//     alertService.error(err);
// }

export const useToastHandlerTenantStore = defineStore('toastHandlerTenant', {
    state: () => ({
        toastServiceTenant: {},
        errorsForm: {},
        errorMain: '',
    }),
    actions: {
        async handleAlertRes (res, message = null){
            // Verificar si el servicio de toast está inicializado
            if(!this.toastServiceTenant){
                console.error('Toast service is not initialized');
                return;
            }
            if(!res || !res.status){
                console.error('Response object is not valid', res);
                this.toastServiceTenant.error('Respuesta no válida');
                return;
            }

            if (res.status == 403){
                this.toastServiceTenant.error(message || 'No tienes permisos para acceder a esta página');
                return;
            }

            // Manejo de errores y mensajes
            if( res.status == 404){
                this.toastServiceTenant.error('No se ha encontrado el recurso solicitado');
            }

            else if (res.status == 200 || res.status == 202 || res.status == 201 || res.status == 204){
                if(message === ""){
                    return; // No mostrar mensaje si está vacío
                }
                this.toastServiceTenant.success(message ?? 'Operación realizada con éxito');
            }
            else if (res.status == 422){
                // error de validación
                const message = res.response.data.message || res.response.message || res.message;
                this.toastServiceTenant.error(message)
                this.errorsForm = res.response.data.errors || {};
                this.errorMain = message;
            }
            else if (res.status == 405){
                const message = res.response.data.message || res.response.message || res.message;
                this.toastServiceTenant.error(message)
            }
            else if (res.status == 500){
                this.toastServiceTenant.error('Error interno del servidor');
            }
            else{
                this.toastServiceTenant.error('Error desconocido');
            }
        },
    },
});
