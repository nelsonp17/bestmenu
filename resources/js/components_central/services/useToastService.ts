import { useToast } from 'primevue/usetoast';

export function useToastService() {
    const toast = useToast();

    const success = (detail: string, summary: string = 'Success Message', life: number = 3000) => {
        toast.add({ severity: 'success', summary, detail, life });
    };

    const info = (detail: string, summary: string = 'Info Message', life: number = 3000) => {
        toast.add({ severity: 'info', summary, detail, life });
    };

    const warning = (detail: string, summary: string = 'Warn Message', life: number = 3000) => {
        toast.add({ severity: 'warn', summary, detail, life });
    };

    const error = (detail: string, summary: string = 'Error Message', life: number = 3000) => {
        toast.add({ severity: 'error', summary, detail, life });
    };

    const secondary = (detail: string, summary: string = 'Secondary Message', life: number = 3000) => {
        toast.add({ severity: 'secondary', summary, detail, life });
    };

    const contrast = (detail: string, summary: string = 'Contrast Message', life: number = 3000) => {
        toast.add({ severity: 'contrast', summary, detail, life });
    };

    return {
        success,
        info,
        warning,
        error,
        secondary,
        contrast,
    };
}