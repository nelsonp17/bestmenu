import { defineStore } from 'pinia';


export const useToastHandlerStore = defineStore('toastHandler', {
    state: () => ({
        toastService: {} as any,
    }),
    actions: {
        async handleAlertRes (res:any){
            console.log(res);
            console.log(res?.status);

            if( res.status == 404){
                this.toastService.error('No se ha encontrado encontrado', 'Error');
            }
            else if(res.status == 200 || res.status == 202 || res.status == 201){
                this.toastService.success('Operación realizada con éxito', 'Success');
            }
            else if(res.status == 422){ // error de validación
                const message = res.response.data.message || res.response.message || res.message;
                this.toastService.error(message, 'Error')
            }
            else if(res.status == 405){
                const message = res.response.data.message || res.response.message || res.message;
                this.toastService.error(message, 'Error')
            }
            else if(res.status == 500){
                this.toastService.error('Error interno del servidor', 'Error');
            }
            else{
                this.toastService.error('Error desconocido', 'Error');
            }
        },
    },
});