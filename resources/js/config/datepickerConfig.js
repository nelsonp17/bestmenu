// Configuración simple para Datepicker de ofertas
// Solo bloquea fechas pasadas, permite todo lo demás

export const offerDatepickerConfig = {
  // Solo bloquear fechas pasadas
  minDate: new Date()
};

// Función para obtener configuración
export const getCustomDatepickerConfig = () => {
  return { ...offerDatepickerConfig };
};

// Función para obtener fecha mínima para fecha final
export const getMinDateForEndDate = (startDate) => {
  if (startDate) {
    const minDate = new Date(startDate);
    // Solo agregar 1 minuto en lugar de 1 día completo
    minDate.setMinutes(minDate.getMinutes() + 1);
    return minDate;
  }
  return new Date();
};
