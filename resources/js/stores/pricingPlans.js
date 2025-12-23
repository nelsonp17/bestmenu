import { defineStore } from "pinia";
import axios from "axios";
// import { updatePricingPlans } from "../api/pricingPlans.js";

export const usePricingPlansStore = defineStore("pricingPlans", {
  state: () => ({}),
  actions: {
    async getPricingPlans() {
      const res = await axios.get("/dashboard/services");
      const servicesData = res.data.data;
      // La respuesta tiene estructura { services: [...], trashed_services: [...] }
      return servicesData.services || [];
    },

    async getPricingPlanShow() {
      try {
        // Primero obtener la lista de servicios para obtener el ID real
        const servicesRes = await axios.get("/dashboard/services");
        const servicesData = servicesRes.data.data;

        // La respuesta tiene estructura { services: [...], trashed_services: [...] }
        const services = servicesData.services || [];

        // Buscar el servicio de "Gestión de restaurantes" (el que tiene los planes)
        const restaurantService = services.find(service => service.name === "Gestión de restaurantes");

        if (!restaurantService) {
          console.error("Servicios disponibles:", services.map(s => s.name));
          throw new Error("No se encontró el servicio de Gestión de restaurantes");
        }

        // Ahora obtener los detalles del servicio usando su ID real (UUID)
        const res = await axios.get(`/dashboard/services/show/${restaurantService.id}`);
        return res.data.data;
      } catch (error) {
        console.error("Error al obtener los planes de pricing:", error);
        throw error;
      }
    },
  },
});
