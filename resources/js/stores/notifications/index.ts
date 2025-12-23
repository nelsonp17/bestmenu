import { defineStore } from "pinia";
import axios from "axios";

export interface Notification {
    id: number;
    title: string;
    message: string;
    type: string;
    read: boolean;
    created_at: string;
    additional_data?: Record<string, any> | null;
}

interface NotificationState {
    notifications: Notification[];
    isLoading: boolean;
    error: string | null;
}

export const useNotificationStore = defineStore("notification", {
    state: (): NotificationState => ({
        notifications: [],
        isLoading: false,
        error: null,
    }),

    getters: {
        unreadCount: (state) =>
            state.notifications.filter((n) => !n.read).length,
        allNotifications: (state) => {
            // Ordenar notificaciones por fecha de creación (más recientes primero)
            return [...state.notifications].sort((a, b) => {
                const dateA = new Date(a.created_at).getTime();
                const dateB = new Date(b.created_at).getTime();
                return dateB - dateA; // Orden descendente
            });
        },
        hasUnread: (state) => state.notifications.some((n) => !n.read),
        getByType: (state) => (type: string) =>
            state.notifications.filter((n) => n.type === type),
    },

    actions: {
        async fetchNotifications() {
            this.isLoading = true;
            this.error = null;

            try {
                const response = await axios.get("/admin/notification");

                if (response.data && response.data.data) {
                    this.notifications = response.data.data;
                } else {
                    this.notifications = [];
                }
            } catch (error) {
                this.error = "Error al cargar las notificaciones";
                console.error("Error al cargar notificaciones:", error);
            } finally {
                this.isLoading = false;
            }
        },

        async fetchUnreadNotifications() {
            try {
                const response = await axios.get("/admin/notification");
                const unreadNotifications = (response.data.data || []).filter(
                    (notification: Notification) => !notification.read
                );

                const newNotifications = unreadNotifications.filter(
                    (notification: Notification) =>
                        !this.notifications.some(
                            (n) => n.id === notification.id,
                        ),
                );

                if (newNotifications.length > 0) {
                    this.notifications = [
                        ...newNotifications,
                        ...this.notifications,
                    ];
                }
            } catch (error) {
                console.error(
                    "Error al cargar notificaciones no leídas:",
                    error,
                );
            }
        },

        async markAsReadOrUnread(id: number) {
            try {
                // Encuentra la notificación y obtén su estado actual
                // cambiando al estado opuesto del actual
                const notification = this.notifications.find(n => n.id === id);
                const index = this.notifications.findIndex((n) => n.id === id);
                if (index !== -1) {
                    this.notifications[index].read = !this.notifications[index].read;
                }
                if (!notification) return;

                // Llama a la API con el nuevo estado
                await axios.put(`/admin/notification/${id}`);


            } catch (error) {
                this.error = "Error al marcar notificación como leída";
                console.error("Error al marcar como leída:", error);
            }
        },

        async deleteNotification(id: number) {
            try {
                await axios.delete(`/admin/notification/${id}`);
                this.notifications = this.notifications.filter(
                    (n) => n.id !== id,
                );
            } catch (error) {
                this.error = "Error al eliminar notificación";
                console.error("Error al eliminar notificación:", error);
            }
        },

        async deleteAllReadNotifications(){
            try {
                await axios.delete(`/admin/notification/all`);
            } catch (error) {
                this.error = "Error al eliminar notificación";
                console.error("Error al eliminar notificación:", error);
            }

        },

        clearNotifications() {
            this.notifications = [];
            this.error = null;
        },
    },
});
