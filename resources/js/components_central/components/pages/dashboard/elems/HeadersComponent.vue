<script setup lang="ts">
import { ref, onMounted } from "vue";
import { Button, InputText, Textarea } from "primevue";
import { useToastService } from "@/components_central/services/useToastService";
import axios from "axios";

const toastService = useToastService();

interface MetaTag {
  name: string;
  content: string;
  saved?: boolean;
}

const favicon = ref<File | null>(null);
const faviconPreviewUrl = ref<string | null>(null);
const faviconButtonLabel = ref("Seleccionar Favicon");
const siteTitle = ref("");
const siteDescription = ref("");
const metaTags = ref<MetaTag[]>([]);
const faviconInput = ref<HTMLInputElement | null>(null);

const allowedFaviconTypes = [
  "image/png",
  "image/svg+xml",
  "image/webp",
  "image/x-icon",
  "image/vnd.microsoft.icon",
];

const handleFaviconChange = (event: Event) => {
  const file = (event.target as HTMLInputElement).files?.[0] || null;
  if (file) {
    if (!allowedFaviconTypes.includes(file.type)) {
      alert("Solo se permiten archivos PNG, SVG, WebP o ICO como favicon.");
      (event.target as HTMLInputElement).value = "";
      return;
    }
    favicon.value = file;
    // Crear URL para previsualización
    if (faviconPreviewUrl.value) {
      URL.revokeObjectURL(faviconPreviewUrl.value);
    }
    faviconPreviewUrl.value = URL.createObjectURL(file);
    faviconButtonLabel.value = "Cambiar Favicon";
  }
};

const addMetaTag = () => {
  metaTags.value.push({ name: "", content: "", saved: false });
};

// Cargar datos existentes al montar el componente
const loadHeadersData = async () => {
  try {
    const response = await axios.get("frontend/setting/theme/headers");
    const customMetaTags = await axios.get(
      "frontend/setting/theme/custom-meta-tags",
    );

    if (response.data) {
      const tags = response.data.data.basic_meta_tags || {};

      // Asignar los fijos
      siteTitle.value = tags.title || "";
      siteDescription.value = tags.description || "";

      // Asignar los personalizados y marcarlos como guardados
      metaTags.value = customMetaTags.data.data.custom_meta_tags.map(
        (tag: MetaTag) => ({
          ...tag,
          saved: true,
        }),
      );

      // Configurar la URL del favicon para previsualización si existe
      if (response.data.data.favicon_url) {
        faviconPreviewUrl.value = response.data.data.favicon_url;
        faviconButtonLabel.value = "Cambiar Favicon";
      }
    }
  } catch (error) {
    console.error("Error al cargar los datos de headers:", error);
  }
};

// Guardar cambios usando los endpoints del backend
const saveChanges = async () => {
  try {
    // Guardar favicon si existe
    if (favicon.value) {
      toastService.info("Guardando datos...");
      const formData = new FormData();
      formData.append("favicon_logo", favicon.value);

      const faviconResponse = await axios.post(
        "frontend/setting/theme/favicon",
        formData,
        {
          headers: {
            "Content-Type": "multipart/form-data",
          },
        },
      );

      // Actualizar la URL de previsualización con la respuesta del backend
      if (faviconResponse.data && faviconResponse.data.url) {
        faviconPreviewUrl.value = faviconResponse.data.url;
        faviconButtonLabel.value = "Cambiar Favicon";
      }

      toastService.success("Favicon guardado correctamente");
    }
  } catch (error) {
    toastService.error(`Error al guardar los cambios. ${error}`);
  }

  try {
    // Guardar meta tags básicos (título y descripción del sitio)
    const basicMetaTags = {
      meta_tags: [
        {
          title: String(siteTitle.value || ""),
          description: String(siteDescription.value || ""),
        },
      ],
    };

    if (
      !basicMetaTags.meta_tags[0].title.trim() &&
      !basicMetaTags.meta_tags[0].description.trim()
    ) {
      return;
    }

    await axios.post("frontend/setting/theme/basic-meta-tags", basicMetaTags);

    // Guardar meta tags personalizados (solo los que tienen nombre y contenido)
    const validCustomMetaTags = metaTags.value.filter(
      (tag) => tag.name.trim() && tag.content.trim(),
    );
    await axios.post("frontend/setting/theme/custom-meta-tags", {
      meta_tags: validCustomMetaTags,
    });

    // Marcar todos los meta tags como guardados
    metaTags.value.forEach((tag) => {
      if (tag.name.trim() && tag.content.trim()) {
        tag.saved = true;
      }
    });

    toastService.success("Meta tags guardados correctamente");

    // Limpiar el archivo temporal de favicon después de guardarlo
    // pero mantener la previsualización con la URL del backend
    favicon.value = null;
    if (faviconInput.value) {
      faviconInput.value.value = "";
    }
  } catch (error) {
    toastService.error(`Error al guardar los cambios. ${error}`);
  }
};

const removeMetaTag = async (index: number) => {
  try {
    const tagToRemove = metaTags.value[index];

    // Solo intentar eliminar en el backend si el tag tiene un nombre
    if (tagToRemove.name.trim()) {
      await axios.delete("frontend/setting/theme/custom-meta-tags", {
        data: { name: tagToRemove.name },
      });
      toastService.success("Meta tag eliminado correctamente");
    }

    // Eliminar del array local
    metaTags.value.splice(index, 1);
  } catch (error) {
    console.error("Error al eliminar meta tag:", error);
    toastService.error("Error al eliminar el meta tag");
  }
};

// Cargar datos al montar el componente
onMounted(() => {
  loadHeadersData();
});
</script>

<template>
  <h3 class="mb-4 text-lg font-semibold">Configuración de SEO</h3>
  <div class="flex flex-col gap-6">
    <div class="rounded-lg border p-4 shadow-sm">
      <h4 class="mb-3 text-base font-medium">Favicon</h4>
      <div class="flex flex-col gap-3">
        <div class="flex items-center gap-2">
          <input
            type="file"
            @change="handleFaviconChange"
            accept=".ico,.png,.svg,.webp"
            class="hidden"
            ref="faviconInput"
          />
          <Button
            @click="faviconInput?.click()"
            icon="pi pi-upload"
            :label="faviconButtonLabel"
            outlined
          />
          <span v-if="favicon" class="text-sm text-gray-600">
            {{ favicon.name }}
          </span>
        </div>
        <small class="text-gray-500">
          Solo se aceptan archivos PNG, SVG, WebP o ICO. Tamaño recomendado:
          32x32 píxeles.
        </small>
        <div v-if="faviconPreviewUrl" class="mt-2">
          <img
            :src="faviconPreviewUrl"
            alt="Vista previa del favicon"
            class="h-8 w-8 border p-1"
          />
        </div>
      </div>
    </div>

    <div class="rounded-lg border p-4 shadow-sm">
      <h4 class="mb-3 text-base font-medium">Meta Tags Básicos</h4>
      <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div class="flex flex-col gap-2">
          <label class="font-medium">Título del sitio</label>
          <InputText
            v-model="siteTitle"
            placeholder="Ej: Mi Restaurante - Comida deliciosa"
          />
          <small class="text-gray-500">Recomendado: 50-60 caracteres</small>
        </div>
        <div class="flex flex-col gap-2">
          <label class="font-medium">Descripción</label>
          <Textarea
            v-model="siteDescription"
            rows="4"
            class="resize-none"
            placeholder="Breve descripción del sitio para motores de búsqueda"
            :autoResize="false"
            :maxLength="150"
          />
          <small class="text-gray-500"
            >{{ siteDescription ? siteDescription.length : 0 }}/150</small
          >
        </div>
      </div>
    </div>

    <div class="rounded-lg border p-4 shadow-sm">
      <h4 class="mb-3 text-base font-medium">Meta Tags Personalizados</h4>
      <div class="flex flex-col gap-3">
        <div
          v-if="metaTags.length === 0"
          class="py-2 text-center text-gray-500"
        >
          No hay meta tags personalizados. Añade uno con el botón de abajo.
        </div>
        <div
          v-for="(tag, index) in metaTags"
          :key="index"
          class="flex items-center gap-2 rounded border bg-gray-50 p-2"
        >
          <div class="grid flex-1 grid-cols-2 gap-2">
            <div>
              <label class="block text-xs text-gray-600">Nombre</label>
              <InputText
                v-model="tag.name"
                placeholder="Ej: keywords"
                class="w-full"
                :disabled="tag.saved"
                :class="{ 'bg-gray-100': tag.saved }"
              />
            </div>
            <div>
              <label class="block text-xs text-gray-600">Contenido</label>
              <InputText
                v-model="tag.content"
                placeholder="Ej: restaurante, comida"
                class="w-full"
              />
            </div>
          </div>
          <Button
            icon="pi pi-trash"
            text
            severity="danger"
            @click="removeMetaTag(index)"
            tooltip="Eliminar meta tag"
          />
        </div>
        <Button
          label="Agregar Meta Tag"
          icon="pi pi-plus"
          @click="addMetaTag"
          outlined
          class="w-fit"
        />
      </div>
    </div>

    <div class="mt-4 flex justify-end">
      <Button label="Guardar Cambios" icon="pi pi-save" @click="saveChanges" />
    </div>
  </div>
</template>
