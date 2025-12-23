import { defineStore } from 'pinia';
import axios from 'axios';

export interface getVars {
	id?: number;
	slug?: string;
	name_unique?: string;
}
export interface TemplateEmailMicroT{
	id: number;
	image_preview: string;
	json: any;
	list: any;
	name: string;
	name_unique: string;
	share: boolean;
	slug: string;
	state: string;
	vars: any;
	url_preview: string;
	user_editor_id: number;
}
export interface TemplatesEmailT {
	result: TemplateEmailMicroT[];
	total: number;
}

export const useEmailMicroserviceStore = defineStore('emailMicroservice', {
	state: () => ({
		credentials: {
			email: 'juanasharkey13@gmail.com',
			password: 'Bestmenu08$.04-24',
		},
		baseUrl: "https://emails.autoges.eu",
		baseUrlApi: "https://emails.autoges.eu/api/v1",
		token: "",
		externalApi: null as any,
		templates: {} as TemplatesEmailT,
	}),
	actions: {
		externalLinkEditor (slug:string){
			return this.baseUrl + "/session/editor/" + slug + "?token=" + this.token
		},
		externalLinkPreview (id:any){
			return this.baseUrl + "/preview/template/" + id
		},
		async login() {
			try {
				const response = await this.externalApi.post(`/auth/login`, this.credentials);
				this.token = response.data.data;
			} catch (error) {
				console.error('Error al iniciar sesión en el microservicio de emails');
				return error;
			}
			return this.token;
		},
		async init() {

			this.externalApi = axios.create({
				baseURL: this.baseUrlApi,
			});
			this.externalApi.interceptors.request.use(
				(config:any) => {
					config.headers["Authorization"] = this.token ? `Bearer ${this.token}` : ""
					return config;
				},
				(error:any) => Promise.reject(error),
			);

			if (this.token) {
				return this.token;
			}
			await this.login();
		},

		// Todas las rutas protegidas por token

		// Grupo token
		async tokenEncode(value:any, secret:string, exp:number) {
			try {
				const response = await this.externalApi.post(`/token/encode`, {
					value,
					secret,
					exp,
				});
				return response.data;
			} catch (error) {
				console.error('Error al generar el secreto en el microservicio de emails');
				return error;
			}
		},
		async tokenDecode(secret:string, token:string) {
			try {
				const response = await this.externalApi.get(`/token/decode`, { secret, token });
				return response.data;
			}catch(error) {
				console.log('Error al decodificar el token');
				return error;
			}
		},
		async generateSecret(length: number) {
			try {
				const response = await this.externalApi.get(`/token/generate_secret?length=${length}`);
				return response.data;
			} catch (error) {
				console.error('Error al generar el secreto en el microservicio de emails');
				return error;
			}
		},

		// Grupo Send Email
		async sendEmailSimple(to:string|string[], subject:string, message:string) {
			try {
				const response = await this.externalApi.get(`/send/email`, { to, subject, message});
				return response.data;
			}catch(error) {
				console.log('Error al enviar el email');
				return error;
			}
		},
		async sendEmailHTML(to:string|string[], subject:string, html:string) {
			try {
				const response = await this.externalApi.get(`/send/email_html`, { to, subject, html});
				return response.data;
			}catch(error) {
				console.log('Error al enviar el email');
				return error;
			}
		},
		/** Las "vars" es obligatorio que tengan las misma estructura establecidas de ese registro **/
		async sendEmailTemplate(to:string|string[], subject:string, template_id:number, userEditorId:number, vars:null|string) {
			try {
				const response = await this.externalApi.get(`/send/email_html`, { to, subject, template_id, userEditorId, vars});
				return response.data;
			}catch(error) {
				console.log('Error al enviar el email');
				return error;
			}
		},


		// Grupo Template
		async templateCreate(name:string, slug:string, share:boolean, vars:string, content_html:string, content_json:string, imagen_base64:string, state:string="activo"){
			try {
				const response = await this.externalApi.get(`/templates/create`, { slug, state, vars, share, content_html, content_json, imagen_base64, name});
				return response.data;
			}catch(error) {
				console.log('Error al crear el template');
				return error;
			}
		},
		async templateGlobalList(){
			try {
				const response = await this.externalApi.post(`templates/global_list`);
				return response.data;
			} catch (error) {
				console.error('Error al obtener la lista de variables globales');
				return error;
			}
		},

		// Este es el endpoint que usa el editor para actualizar la plantilla (NORMALMENTE NO SE USA EXTERNAMENTE)
		async templateUpdate(id:number, state:string="activo", vars:null|string, content_html:string, content_json:string, imagen_base64:string){
			try {
				const response = await this.externalApi.post(`templates/update`, {  id, state, vars, content_html, content_json, imagen_base64});
				return response.data;
			} catch (error) {
				console.error('Error al actualizar el template');
				return error;
			}
		},
		async templateRename(id:number, name:string){
			try {
				const response = await this.externalApi.post(`templates/rename`, {  id, name });
				return response.data;
			} catch (error) {
				console.error('Error al renombrar el template');
				return error;
			}
		},
		async templateByUser(limit:number, offset:number){
			try {
				const response = await this.externalApi.post(`templates/by_user`, { limit, offset });
				this.templates = response.data.data;
				return response.data;
			} catch (error) {
				console.error('Error obtener las plantillas del usuario');
				return error;
			}
		},
		async templateById(id:number){
			try {
				const response = await this.externalApi.post(`templates/by_id`, { id });
				return response.data;
			} catch (error) {
				console.error('Error obtener la plantilla por id');
				return error;
			}
		},
		async templateBySlug(slug:string){
			try {
				const response = await this.externalApi.post(`templates/by_slug`, { slug });
				return response.data;
			} catch (error) {
				console.error('Error obtener la plantilla por slug');
				return error;
			}
		},
		async templateByNameUnique(name_unique:string){
			try {
				const response = await this.externalApi.post(`templates/by_name_unique`, { name_unique });
				return response.data;
			}catch (error) {
				console.error('Error obtener la plantilla por nombre único');
				return error;
			}
		},
		async templateDelete(id:number){
			try {
				const response = await this.externalApi.post(`templates/delete`, { id });
				return response.data;
			} catch (error) {
				console.error('Error al eliminar el template');
				return error;
			}
		},
		async templateSaveGlobalList(list:string){
			try {
				const response = await this.externalApi.post(`templates/save_global_list`, {list});
				return response.data;
			} catch (error) {
				console.error('Error al guardar la lista de variables globales');
				return error;
			}
		},
		async templateSendEmail(id:number, to:string|string[], subject:string, env:string, vars:null|string){
			try {
				// Simplificar la estructura para que coincida con otros métodos en el archivo
				const params = {
					id: id,
					emails: to, // Usar 'emails' como se espera en la API
					subject: subject,
					env: env,
					vars: vars
				};

				const response = await this.externalApi.post(`templates/send_email`, params);
				return response.data;
			} catch (error) {
				console.error('Error al enviar el template');
				return error;
			}
		},
		async templateDuplicate(id:number, name:string, slug:string){
			try {
				const response = await this.externalApi.post(`templates/duplicate`, { id, name, slug });
				return response.data;
			} catch (error) {
				console.error('Error al duplicar el template');
				return error;
			}
		},
		async templateGetVars(form:getVars){
			try {
				const response = await this.externalApi.post(`templates/template_vars`, form);
				return response.data;
			} catch (error) {
				console.error('Error al obtener la lista de variables del template');
				return error;
			}
		},

	},
	persist: true,
});
