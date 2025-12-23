import { defineStore } from "pinia";
import axios from "axios";

export const useScheduleStore = defineStore("schedule", {
  state: () => ({
    openingHours: [],
    reservationHours: [],
  }),
  getters: {},
  actions: {
    async fetchOpeningHours(branchId) {
      if (this.openingHours.length === 0) {
        console.log("Pide");
        try {
          const response = await axios.get(`admin/opening_hours/${branchId}`);
          this.openingHours = response.data.data;
          this.initializeOpeningHours();
          return this.openingHours;
        } catch (err) {
          return err;
        }
      } else {
        console.log("No");
        // return Promise.resolve({ data: { data: this.openingHours } });
        return this.openingHours;
      }
    },

    initializeOpeningHours() {
      this.openingHours.forEach((day) => {
        if (day.hours.length === 0) {
          day.hours.push({
            start_time: null,
            end_time: null,
          });
        }
      });
    },

    async fetchReservationHours(branchId) {
      console.log("Pide");
      try {
        const response = await axios.get(`admin/reservation_hours/${branchId}`);
        this.reservationHours = response.data.data;
        this.initializeReservationHours();
        return this.reservationHours;
      } catch (err) {
        return err;
      }
    },

    initializeReservationHours() {
      this.reservationHours.forEach((day) => {
        if (day.reservation_times.length === 0) {
          day.reservation_times.push({
            time: null,
            max_diners: 1,
            is_active: false,
          });
        }
      });
    },

    async updateOpeningHours(payload) {
      console.log(payload);
      try {
        return await axios.put(`admin/opening_hours/${payload.id}`, payload);
      } catch (err) {
        return err;
      }
    },

    async updateReservationHours(payload) {
      try {
        return await axios.put(
          `admin/reservation_hours/${payload.id}`,
          payload,
        );
      } catch (err) {
        return err;
      }
    },

    async updateReservationHoursDays(payload) {
      try {
        return await axios.put(`admin/reservation_hours/days`, payload);
      } catch (err) {
        return err;
      }
    },
  },
});
