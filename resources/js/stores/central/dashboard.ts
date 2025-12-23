import { defineStore } from 'pinia';

export const useDashboardStore = defineStore('dashboard', {
    state: () => ({
        isLoaded: false,
        domainsCount: 4,
        tenantsCount: 5,
        usersCount: 1,
        verifiedCount: 3,

        pages: [] as Record<string, any>[],
    }),
    actions: {
        async loadPages() {
            try {
                const response = await fetch('/dashboard/page');
                const data = await response.json();
                if (response.ok) {
                    this.pages = data.data;
                }
            } catch (error) {
                console.error('Error loading pages:', error);
            }
        },
        updatePage(updatedPage: Record<string, any>) {
            const index = this.pages.findIndex(page => page.id === updatedPage.id);
            if (index !== -1) {
                this.pages[index] = updatedPage;
            } else {
                this.pages.push(updatedPage);
            }
        }
    },
});
