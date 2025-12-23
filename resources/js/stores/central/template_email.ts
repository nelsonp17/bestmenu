import { defineStore } from "pinia";
import axios from "axios";

export interface TemplateEmailT {
  id?: string;
  slug?: string;
  template_id?: string;
  name_unique?: string;
  category?: string;
  created_at?: string;
  updated_at?: string;
}
export interface EventT {
  id: string;
  template_email_id: string;
  class_type: string;
  class_method: string;
  action_type?: string;
  created_at?: string;
  updated_at?: string;
}

export const useTemplateEmailStore = defineStore("templateEmails", {
  state: () => ({
    templates: [] as TemplateEmailT[],
    events: [] as EventT[],
    template: {} as TemplateEmailT,
    event: {} as EventT,
  }),
  actions: {
    async fetchTemplates() {
      try {
        const response = await axios.get("/dashboard/template_emails");
        this.templates = response.data.data;
      } catch (error) {
        console.error("Error fetching templates");
      }

      console.log(this.templates);
      return this.templates;
    },
    async fetchEvents() {
      try {
        const response = await axios.get("/dashboard/template_email_action");
        this.events = response.data.data;
      } catch (error) {
        console.error("Error fetching events");
      }
      return this.events;
    },
    async fetchTemplate(id: string) {
      try {
        const response = await axios.get(`/dashboard/template_emails/${id}`);
        this.template = response.data.data;
      } catch (error) {
        console.error("Error fetching template");
      }
      return this.template;
    },
    async fetchEvent(id: string) {
      try {
        const response = await axios.get(
          `/dashboard/template_email_action/${id}`,
        );
        this.event = response.data.data;
      } catch (error) {
        console.error("Error fetching template");
      }
      return this.event;
    },
    async createTemplate(data: TemplateEmailT) {
      try {
        const response = await axios.post("/dashboard/template_emails", data);
        this.template = response.data.data;
      } catch (error) {
        console.error("Error creating template");
      }
      return this.template;
    },
    async createEvent(data: EventT) {
      try {
        const response = await axios.post(
          "/dashboard/template_email_action",
          data,
        );
        this.event = response.data.data;
      } catch (error) {
        console.error("Error creating template");
      }
      return this.event;
    },
    async updateTemplate(data: TemplateEmailT) {
      try {
        const response = await axios.put(
          `/dashboard/template_emails/${data.id}`,
          data,
        );
        this.template = response.data.data;
      } catch (error) {
        console.error("Error updating template");
      }
      return this.template;
    },
    async updateEvent(data: EventT) {
      try {
        const response = await axios.put(
          `/dashboard/template_email_action/${data.id}`,
          data,
        );
        this.event = response.data.data;
      } catch (error) {
        console.error("Error updating template");
      }
      return this.event;
    },
    async deleteTemplate(id: string) {
      try {
        await axios.delete(`/dashboard/template_emails/${id}`);
      } catch (error) {
        console.error("Error deleting template");
      }
    },
    async deleteEvent(id: string) {
      try {
        await axios.delete(`/dashboard/template_email_action/${id}`);
      } catch (error) {
        console.error("Error deleting template");
      }
    },

    async init() {
      await this.fetchTemplates();
      await this.fetchEvents();
    },
  },
});
