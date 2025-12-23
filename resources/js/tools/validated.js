// calcular la letra del DNI
export function calculateDniLetter(dni) {
  let cadena = "TRWAGMYFPDXBNJZSQVHLCKET";
  dni = parseInt(dni);
  let posicion = dni % (cadena.length - 1);
  return cadena[posicion];
}

// validar el nif con la lectra
export function validateNifWithLetter(nif) {
  // Elimina espacios y convierte a mayúsculas
  nif = nif.replace(/\s/g, "").toUpperCase();

  // Comprueba si el NIF tiene el formato correcto (8 números y una letra)
  if (!/^\d{8}[A-Z]$/.test(nif)) {
    return false;
  }

  // Extrae los números y la letra
  const numeros = nif.substring(0, 8);
  const letra = nif.charAt(8);

  // Tabla de correspondencia entre el resto de la división y la letra
  const letras = "TRWAGMYFPDXBNJZSQVHLCKE";

  // Calcula el resto de la división entre 23
  const resto = numeros % 23;

  // Compara la letra calculada con la letra del NIF
  return letra === letras.charAt(resto);
}

// validar el nif españa
export function validateNif(nif) {
  // Elimina espacios y convierte a mayúsculas
  nif = nif.replace(/\s/g, "").toUpperCase();

  //nif: "required|regex:/^[0-9]{8}[A-Z]$/", // España
  //nif: "required|regex:/^[0-9]{11}$/", // Italia

  // Comprueba si el NIF tiene el formato correcto (8 números y una letra)
  if (!/^\d{8}[A-Z]$/.test(nif)) {
    return false;
  }

  return true;
}

// validar el teléfono
export function validatePhone(phone) {
  // "required|regex:/^\+?[0-9]{10,15}$/"
  // Expresión regular para validar números de teléfono con o sin código de país
  const regex =
    /^\+?(\d{1,3})?[- .]?\(?[0-9]{3}\)?[- .]?([0-9]{3,})[- .]?([0-9]{4})$/;

  // Elimina espacios y guiones
  const phoneClear = phone.replace(/\s|-/g, "");

  // Verifica si coincide con la expresión regular
  return regex.test(phoneClear);
}

// validar sitio web
export function valideWebsite(url) {
  /**
   * http://www.example.com <- true
   * www.example.com <- true
   * https://www.example.com <- true
   * example.com <- true
   * example <- false
   * http://123.456.789.123 <- false // no acepta ip
   */
  // /^(http:\/\/|https:\/\/)?(www\.)?[-a-z0-9]+(\.[a-z]{2,}){1,3}/i
  // Expresión regular para validar URLs
  const regex = /^(http:\/\/|https:\/\/)?(www\.)?[-a-z0-9]+(\.[a-z]{2,}){1,3}/i;

  // Verifica si la URL coincide con la expresión regular
  return regex.test(url);
}

// Valida y formatea precios según la validación del backend
export function validateAndFormatPrice(value) {
  // No permitir escribir un punto o una coma antes de haber agregado un número
  if (/^[.,]/.test(value)) {
    value = value.replace(/^[.,]/, "");
  }

  // Permitir solo números, puntos y comas
  value = value.replace(/[^0-9.,]/g, "");

  // Reemplazar puntos con comas
  value = value.replace(/\./g, ",");

  // Asegurarse de que solo haya una coma
  const parts = value.split(",");
  if (parts.length > 2) {
    value = parts[0] + "," + parts.slice(1).join("");
  }

  // No permitir escribir "00" a menos que haya un punto antes
  if (/^0{2,}/.test(value)) {
    value = value.replace(/^0{2,}/, "0");
  }

  // Limitar a un máximo de dos decimales
  if (parts.length === 2 && parts[1].length > 2) {
    value = parts[0] + "," + parts[1].slice(0, 2);
  }

  // Reemplazar un "0" inicial por un número del 1 al 9 si se intenta escribir un número del 1 al 9 después de un "0"
  value = value.replace(/^0([1-9])/, "$1");

  return value;
}

// Valida y formatea minutos según la validación del backend
export function validateAndFormatMinutes(value) {
  // Permitir solo números
  value = value.replace(/[^0-9]/g, "");

  // No permitir escribir "00" a menos que haya un número del 1 al 9 antes
  if (/^00/.test(value)) {
    value = value.replace(/^00/, "0");
  }

  // Reemplazar un "0" inicial por un número del 1 al 9 si se intenta escribir un número del 1 al 9 después de un "0"
  value = value.replace(/^0([1-9])/, "$1");

  return value;
}

// Valida y formatea números según la validación del backend
export function validateAndFormatNumber(value) {
  // Permitir solo números
  value = value.replace(/[^0-9]/g, "");

  // No permitir escribir "00" a menos que haya un número del 1 al 9 antes
  if (/^00/.test(value)) {
    value = value.replace(/^00/, "0");
  }

  // Reemplazar un "0" inicial por un número del 1 al 9 si se intenta escribir un número del 1 al 9 después de un "0"
  value = value.replace(/^0([1-9])/, "$1");

  return value;
}
