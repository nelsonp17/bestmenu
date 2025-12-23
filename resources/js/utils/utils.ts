import { el } from "date-fns/locale";

type TimeUnit = 'year' | 'month' | 'day' | 'hour' | 'minute' | 'second';

/**
 * Traduce una cadena de tiempo en inglés (ej. "1 month", "2 years") a español.
 *
 * @param timeString La cadena de tiempo en inglés a traducir (ej. "1 month", "2 years", "5 days").
 * @returns La cadena de tiempo traducida a español.
 */
export function translateTimeStringToSpanish(timeString: string): string {
    if (!timeString) {
        return '';
    }

    // Convertimos a minúsculas y limpiamos espacios extra
    const lowerCaseString = timeString.trim().toLowerCase();

    // Expresión regular para capturar el número y la unidad (singular o plural)
    const match = lowerCaseString.match(/^(\d+)\s*(\w+)/);

    if (!match) {
        // Si no coincide con el formato esperado, devolvemos la cadena original
        return timeString;
    }

    const value = parseInt(match[1], 10);
    const unit = match[2];

    // Mapeo de unidades singulares y plurales a español
    const translations: Record<string, { singular: string; plural: string }> = {
        'year': { singular: 'año', plural: 'años' },
        'years': { singular: 'año', plural: 'años' },
        'month': { singular: 'mes', plural: 'meses' },
        'months': { singular: 'mes', plural: 'meses' },
        'day': { singular: 'día', plural: 'días' },
        'days': { singular: 'día', plural: 'días' },
        'hour': { singular: 'hora', plural: 'horas' },
        'hours': { singular: 'hora', plural: 'horas' },
        'minute': { singular: 'minuto', plural: 'minutos' },
        'minutes': { singular: 'minuto', plural: 'minutos' },
        'second': { singular: 'segundo', plural: 'segundos' },
        'seconds': { singular: 'segundo', plural: 'segundos' },
    };

    const translatedUnit = translations[unit];

    if (!translatedUnit) {
        // Si la unidad no está mapeada, devolvemos la cadena original
        return timeString;
    }

    // Determinamos si usar la forma singular o plural
    const translatedWord = value === 1 ? translatedUnit.singular : translatedUnit.plural;

    return `${value} ${translatedWord}`;
}

// --- Ejemplos de uso ---
// console.log(translateTimeStringToSpanish('1 month'));     // Salida: "1 mes"
// console.log(translateTimeStringToSpanish('2 months'));    // Salida: "2 meses"
// console.log(translateTimeStringToSpanish('1 year'));      // Salida: "1 año"
// console.log(translateTimeStringToSpanish('3 years'));     // Salida: "3 años"
// console.log(translateTimeStringToSpanish('5 days'));      // Salida: "5 días"
// console.log(translateTimeStringToSpanish('1 day'));       // Salida: "1 día"
// console.log(translateTimeStringToSpanish('1 hour'));      // Salida: "1 hora"
// console.log(translateTimeStringToSpanish('10 minutes'));  // Salida: "10 minutos"
// console.log(translateTimeStringToSpanish('30 seconds')); // Salida: "30 segundos"
// console.log(translateTimeStringToSpanish('invalid string')); // Salida: "invalid string"
// console.log(translateTimeStringToSpanish('  1   Month  ')); // Salida: "1 mes"


export function getFunctionsPlans(plans:any, findPlan:string|null) {
    try{
        if(findPlan == null) return false;
        let functionsMap: Record<string, any> = {};
        plans.forEach((element:any) => {
            if(element.functions && element.name == findPlan){
                functionsMap[element.name] = element.functions;
            }
        });
        return functionsMap;
    }catch (error) {
        return false;
    }

}
