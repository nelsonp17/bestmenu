import { computed } from "vue";
import { useI18n } from "vue-i18n";

/**
 * Composable para manejar la localización automática del DatePicker
 * basado en el idioma actual de la aplicación
 */
export function useDatepickerLocale() {
  const datepickerLocale = computed(() => {
    const { locale } = useI18n();
    const currentLocale = locale.value;

    // Mapeo de idiomas de la aplicación a locales del DatePicker
    const localeMap = {
      'es': 'es-ES',
      'en': 'en-US'
    };

    return localeMap[currentLocale] || 'es-ES';
  });

  return {
    datepickerLocale
  };
}
