import dayjs from "dayjs";

export function roundNumber(input) {
  const number = typeof input === 'string' ? parseFloat(input) : input;

  if (isNaN(number)) return 'Invalid input';

  const roundedNumber = number % 1 === 0 ? number.toFixed(0) : number.toFixed(2);
  return roundedNumber;
}

export function formatDateMoreTime(date, time){
    const FixedDate = date.replace(/(\d{2})-(\d{2})-(\d{4})/, '$3-$2-$1');
    return `${FixedDate}, ${time}`;
}

// Nueva función más robusta para formatear fechas con tiempo
export function formatDateWithTime(date, time) {
    if (!date) {
        return null;
    }

    // Si no hay tiempo, usar tiempo por defecto (00:00)
    const defaultTime = time || "00:00";

    try {
        // Si la fecha ya está en formato YYYY-MM-DD, usarla directamente
        if (/^\d{4}-\d{2}-\d{2}$/.test(date)) {
            return `${date}, ${defaultTime}`;
        }

        // Si está en formato DD-MM-YYYY, convertir a YYYY-MM-DD
        if (/^\d{2}-\d{2}-\d{4}$/.test(date)) {
            const parts = date.split('-');
            const formattedDate = `${parts[2]}-${parts[1]}-${parts[0]}`;
            return `${formattedDate}, ${defaultTime}`;
        }

        // Si está en formato DD/MM/YYYY, convertir a YYYY-MM-DD
        if (/^\d{2}\/\d{2}\/\d{4}$/.test(date)) {
            const parts = date.split('/');
            const formattedDate = `${parts[2]}-${parts[1]}-${parts[0]}`;
            return `${formattedDate}, ${defaultTime}`;
        }

        // Si está en formato YYYY/MM/DD, convertir a YYYY-MM-DD
        if (/^\d{4}\/\d{2}\/\d{2}$/.test(date)) {
            const formattedDate = date.replace(/\//g, '-');
            return `${formattedDate}, ${defaultTime}`;
        }

        // Si no coincide con ningún patrón conocido, intentar parsear con dayjs
        const parsedDate = dayjs(date);
        if (parsedDate.isValid()) {
            return `${parsedDate.format('YYYY-MM-DD')}, ${defaultTime}`;
        }

        return null;
    } catch (error) {
        console.error("formatDateWithTime: error al formatear", { date, time, error });
        return null;
    }
}
