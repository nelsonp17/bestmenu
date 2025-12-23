import axios from 'axios';
import { defineStore } from 'pinia';

export const useEnumsStore = defineStore('enums', {
    state: () => ({
        enums: [] as any,
    }),
    actions: {
        async fetchEnums() {
            if(this.enums.length > 0) {
                return this.enums;
            }
            try{
                const res = await axios.get('/admin/enums');
                if (res.status === 200) {
                    this.enums = res.data.data;
                } else {
                    console.error('Failed to fetch enums:', res.statusText);
                }

            }catch (error) {
                console.error('Error fetching enums:', error);
            }
            return this.enums;
        },
        setEnum(key: string, value: any) {
            this.enums[key] = value;
        },
        getEnum(key: string) {
            return this.enums[key];
        },
        clearEnums() {
            this.enums = {};
        },
    },
});