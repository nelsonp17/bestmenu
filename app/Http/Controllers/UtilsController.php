<?php

namespace App\Http\Controllers;

use App\Http\Requests\PaginateRequest;
use App\Models\Country;
use Carbon\Carbon;
use Exception;
use InvalidArgumentException;
use libphonenumber\PhoneNumberUtil;
use libphonenumber\RegionCode;
class UtilsController extends Controller
{
    /**
     * @var mixed|string
     */

    public static function PaginateRequest(PaginateRequest $request): array
    {
        $orderColumn = $request->input('order_column', 'id');
        $orderType = $request->input('order_type', 'desc');
        $paginate = $request->input('paginate', 0);
        $perPage = $request->input('per_page', 10);
        $method = $paginate == 1 ? 'paginate' : 'get';
        $methodValue = $paginate == 1 ? $perPage : '*';
        $requests = $request->all();

        return [$orderColumn, $orderType, $paginate, $perPage, $method, $methodValue, $requests];
    }

    public static function intervalTimeReservationHour($hours, $interval=30): array
    {
        $hoursFormatted = [];

        foreach ($hours as $hour) {
            $times = $hour['time'];
            $_hours = $times['hours'];
            $_minutes = $times['minutes'];
            $_seconds = $times['seconds'];
            $date = Carbon::parse( "$_hours:$_minutes:$_seconds" );

            //$date = Carbon::parse( $hour['time'] );
            $diff = $date->addMinutes( $interval );
            $hour['diff_hour'] = $diff->format('H:i:s');
            $hoursFormatted[] = $hour;
        }

        return $hoursFormatted;
    }

    /**
     * Genera una contraseña temporal segura.
     *
     * Utiliza una combinación de letras minúsculas, mayúsculas, números y símbolos.
     * Asegura que al menos un carácter de cada tipo esté presente (si la longitud lo permite).
     *
     * @param int $length La longitud deseada para la contraseña (mínimo 8).
     * @return string La contraseña generada.
     * @throws Exception Si la generación segura de números aleatorios falla.
     */
    public static function generateTemporaryPassword(int $length = 12): string
    {
        // Asegurar una longitud mínima razonable
        if ($length < 8) {
            $length = 8;
        }

        // Definir los conjuntos de caracteres
        $lower = 'abcdefghijklmnopqrstuvwxyz';
        $upper = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';
        $symbols = '!@#$%^&*()_+-=[]{}|;:,.<>?'; // Puedes ajustar este conjunto si lo deseas

        // Crear el pool completo de caracteres
        $allChars = $lower . $upper . $numbers . $symbols;
        $password = '';

        // Asegurar al menos un carácter de cada conjunto esencial (si la longitud lo permite)
        // En este caso, aseguraremos minúscula, mayúscula y número como mínimo.
        $password .= $lower[random_int(0, strlen($lower) - 1)];
        $password .= $upper[random_int(0, strlen($upper) - 1)];
        $password .= $numbers[random_int(0, strlen($numbers) - 1)];

        // Añadir un símbolo si la longitud es suficiente (ej. >= 4)
        if ($length >= 4) {
             $password .= $symbols[random_int(0, strlen($symbols) - 1)];
        }


        // Rellenar el resto de la contraseña con caracteres aleatorios del pool completo
        $remainingLength = $length - strlen($password);
        $allCharsLength = strlen($allChars) - 1;

        for ($i = 0; $i < $remainingLength; $i++) {
            $password .= $allChars[random_int(0, $allCharsLength)];
        }

        // Mezclar la contraseña para que los caracteres garantizados no estén siempre al principio
        return str_shuffle($password);
    }

    /**
     * Genera un código OTP (One-Time Password) numérico aleatorio.
     *
     * @param int $length La longitud deseada para el código OTP (por defecto 6).
     * @return string El código OTP generado.
     * @throws Exception Si la generación segura de números aleatorios falla.
     */
    public static function generateOtp(int $length = 6): string
    {
        if ($length <= 0) {
            throw new \InvalidArgumentException("La longitud del OTP debe ser un número positivo.");
        }

        $otp = '';
        for ($i = 0; $i < $length; $i++) {
            $otp .= random_int(0, 9); // Genera un dígito aleatorio entre 0 y 9
        }

        return $otp;
    }

    /**
     * Genera un token de verificación de email seguro y aleatorio.
     *
     * El token generado es una cadena hexadecimal, adecuada para URLs.
     *
     * @param int $lengthInBytes La cantidad de bytes aleatorios a generar antes de la conversión a hexadecimal.
     *                           Un valor de 32 bytes resultará en un token de 64 caracteres hexadecimales.
     *                           Por defecto es 32.
     * @return string El token de verificación generado.
     * @throws Exception Si la generación segura de bytes aleatorios falla.
     */
    public static function generateEmailVerificationToken(int $lengthInBytes = 32): string
    {
        if ($lengthInBytes <= 0) {
            throw new InvalidArgumentException("La longitud en bytes para el token debe ser un número positivo.");
        }

        // Genera una cadena de bytes aleatorios criptográficamente segura
        $randomBytes = random_bytes($lengthInBytes);

        // Convierte los bytes a una representación hexadecimal
        // bin2hex duplica la longitud de la cadena (ej. 32 bytes -> 64 caracteres hexadecimales)
        return bin2hex($randomBytes);
    }



    public static function getCountryCodeForIso2(string $iso2, int $countryCode = null): ?string
    {
        if ($countryCode){
            $iso2 = Country::where(["cod_country" => $countryCode])->first()->iso2 ?? null;
        }
        $phoneUtil = PhoneNumberUtil::getInstance();
        try {
            $swissNumberProto = $phoneUtil->parse("04002100530", $iso2);
            $phoneUtil->format($swissNumberProto, \libphonenumber\PhoneNumberFormat::INTERNATIONAL);

            return '+' . $swissNumberProto->getCountryCode();
        } catch (\libphonenumber\NumberParseException $e) {
            return null;
        }
    }

    // Ejemplo de uso con el código ISO 2 de España:
//    $codigoISOEspana = 'ES';
//    $codigoTelefonoEspana = self::$getCountryCodeForIso2($codigoISOEspana);
//
//    if ($codigoTelefonoEspana) {
//        echo "El código de teléfono para el código ISO 2 {$codigoISOEspana} es: {$codigoTelefonoEspana}";
//    } else {
//        echo "No se pudo encontrar el código de teléfono para el código ISO 2 {$codigoISOEspana}";
//    }


    // Cifrado recomendado: AES-256-CBC
    private const CIPHER_ALGO = 'aes-256-cbc';

    // ¡¡¡ADVERTENCIA DE SEGURIDAD EXTREMA!!!
    // Esta clave DEBE ser generada de forma segura (ej. openssl_random_pseudo_bytes(32))
    // y NUNCA debe estar hardcodeada en el código de producción.
    // Almacénala en variables de entorno (ej. .env), un gestor de secretos (Vault),
    // o un servicio de KMS (Key Management Service).
    // Para este ejemplo, la generamos aquí, pero es solo para DEMOSTRACIÓN.
    // Una clave de 32 bytes para AES-256.
    private static mixed $encryptionKey;

    /**
     * Encripta un número de cuenta bancaria.
     *
     * @param string $accountNumber El número de cuenta bancaria a encriptar.
     * @return string|false El texto cifrado codificado en Base64, o false en caso de error.
     */
    public static function encrypt(string $accountNumber): string|false
    {
        self::$encryptionKey = env('ENCRYPT_KEY');

        // Genera un IV aleatorio para CADA cifrado. ¡Esto es CRÍTICO para la seguridad!
        $ivLength = openssl_cipher_iv_length(self::CIPHER_ALGO);
        $iv = openssl_random_pseudo_bytes($ivLength);

        // Encriptar el número de cuenta
        $encrypted = openssl_encrypt(
            $accountNumber,
            self::CIPHER_ALGO,
            self::$encryptionKey,
            0, // Opciones: 0 para las opciones predeterminadas (OPENSSL_RAW_DATA | OPENSSL_ZERO_PADDING si no se especifica)
            $iv
        );

        if ($encrypted === false) {
            // Manejar error de cifrado
            error_log('Error al encriptar: ' . openssl_error_string());
            return false;
        }

        // Combinar el IV con el texto cifrado para su almacenamiento/transmisión.
        // El IV no necesita ser secreto, pero debe ser el mismo para el descifrado.
        return base64_encode($iv . $encrypted);
    }

    /**
     * Desencripta un número de cuenta bancaria.
     *
     * @param string $encryptedData El texto cifrado codificado en Base64 (incluyendo el IV).
     * @return string|false El número de cuenta bancaria desencriptado, o false en caso de error.
     */
    public static function decrypt(string $encryptedData): string|false
    {
        self::$encryptionKey = env('ENCRYPT_KEY');

        // Decodificar el texto cifrado de Base64
        $decodedData = base64_decode($encryptedData);
        if ($decodedData === false) {
            error_log('Error al decodificar Base64.');
            return false;
        }

        $ivLength = openssl_cipher_iv_length(self::CIPHER_ALGO);

        // Extraer el IV del inicio de los datos decodificados
        $iv = substr($decodedData, 0, $ivLength);
        $encryptedText = substr($decodedData, $ivLength);

        // Desencriptar el texto
        $decrypted = openssl_decrypt(
            $encryptedText,
            self::CIPHER_ALGO,
            self::$encryptionKey,
            0, // Debe ser la misma opción que se usó para encriptar
            $iv
        );

        if ($decrypted === false) {
            // Manejar error de descifrado (ej. clave incorrecta, IV incorrecto, datos corruptos)
            error_log('Error al desencriptar: ' . openssl_error_string());
            return false;
        }

        return $decrypted;
    }

    // En tu App\Http\Controllers\UtilsController.php


    /**
     * Verifica si una fecha dada se encuentra entre una fecha de inicio y una de fin.
     *
     * @param string|Carbon $dateToCheck La fecha a verificar.
     * @param string|Carbon $startDate La fecha de inicio del rango.
     * @param string|Carbon $endDate La fecha de fin del rango.
     * @return bool
     */
    public static function isWithinDayMonthRange(Carbon|string $dateToCheck, Carbon|string $startDate, $endDate): bool
    {
        // Nos aseguramos de que todas las fechas sean instancias de Carbon para una comparación fiable.
        $check = Carbon::parse($dateToCheck);
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        // Usamos el método isBetween() de Carbon.
        // El tercer parámetro (true) hace que la comparación sea inclusiva (>= y <=).
        return $check->isBetween($start, $end, true);
    }

        /**
     * Verifica si una fecha dada está dentro de un rango de días y meses.
     * El año de la fecha a validar se usa para construir el rango.
     *
     * @param Carbon|string $date La fecha a verificar (puede ser un objeto Carbon o un string parseable por Carbon).
     * @param string $rangeStart La fecha de inicio del rango en formato "DD/MM" (ej. "01/12").
     * @param string $rangeEnd La fecha de fin del rango en formato "DD/MM" (ej. "31/12").
     * @return bool True si la fecha está dentro del rango, false en caso contrario.
     */
//    public static function isWithinDayMonthRange(Carbon|string $date, string $rangeStart, string $rangeEnd): bool
//    {
//        // formateo a dia/año con Carbon
//        if(strlen($rangeStart) != 5){
//            $rangeStart = Carbon::parse($rangeStart)->format("d/m");
//        }
//        if(strlen($rangeEnd) != 5){
//             $rangeEnd = Carbon::parse($rangeEnd)->format("d/m");
//        }
//
//        // 1. Convertir la fecha de entrada a un objeto Carbon si es un string
//        if (is_string($date)) {
//            try {
//                $date = Carbon::parse($date);
//            } catch (\Exception $e) {
//                // Manejo de error si el string de la fecha no es válido
//                trigger_error("La fecha proporcionada no es válida: " . $e->getMessage(), E_USER_WARNING);
//                return false;
//            }
//        }
//
//        // 2. Extraer el año de la fecha a verificar
//        $year = $date->year;
//
//        // 3. Parsear los strings de inicio y fin del rango y combinarlos con el año
//        try {
//            list($startDay, $startMonth) = explode('/', $rangeStart);
//            list($endDay, $endMonth) = explode('/', $rangeEnd);
//
//            $startDate = Carbon::createFromDate($year, (int)$startMonth, (int)$startDay)->startOfDay();
//            $endDate = Carbon::createFromDate($year, (int)$endMonth, (int)$endDay)->endOfDay();
//        } catch (\Exception $e) {
//            // Manejo de error si los strings de rango no son válidos
//            trigger_error("Los rangos de fecha proporcionados no son válidos (ej. '01/12'). start: {$rangeStart}, end: {$rangeEnd} Error: " . $e->getMessage(), E_USER_WARNING);
//            return false;
//        }
//
//        // 4. Verificar si la fecha está entre las fechas de inicio y fin del rango
//        return $date->between($startDate, $endDate);
//    }

    // --- Ejemplos de uso ---
//
//    // Fecha entre el 1 y 31 de diciembre
//    $fecha1 = Carbon::createFromDate(2023, 12, 15);
//    $estaEnDiciembre1 = UtilsController::isWithinDayMonthRange($fecha1, "01/12", "31/12");
//    echo "La fecha {$fecha1->format('d-m-Y')} está entre el 1 y 31 de diciembre: " . ($estaEnDiciembre1 ? 'Sí' : 'No') . "\n"; // Sí
//
//    // Fecha fuera del rango (enero)
//    $fecha2 = Carbon::createFromDate(2024, 1, 10);
//    $estaEnDiciembre2 = UtilsController::isWithinDayMonthRange($fecha2, "01/12", "31/12");
//    echo "La fecha {$fecha2->format('d-m-Y')} está entre el 1 y 31 de diciembre: " . ($estaEnDiciembre2 ? 'Sí' : 'No') . "\n"; // No
//
//    // Fecha límite (1 de diciembre)
//    $fecha3 = Carbon::createFromDate(2025, 12, 1);
//    $estaEnDiciembre3 = UtilsController::isWithinDayMonthRange($fecha3, "01/12", "31/12");
//    echo "La fecha {$fecha3->format('d-m-Y')} está entre el 1 y 31 de diciembre: " . ($estaEnDiciembre3 ? 'Sí' : 'No') . "\n"; // Sí
//
//    // Fecha límite (31 de diciembre)
//    $fecha4 = Carbon::createFromDate(2026, 12, 31);
//    $estaEnDiciembre4 = UtilsController::isWithinDayMonthRange($fecha4, "01/12", "31/12");
//    echo "La fecha {$fecha4->format('d-m-Y')} está entre el 1 y 31 de diciembre: " . ($estaEnDiciembre4 ? 'Sí' : 'No') . "\n"; // Sí
//
//    // Usando un string como fecha de entrada
//    $fechaString = "2023-12-20";
//    $estaEnDiciembreString = UtilsController::isWithinDayMonthRange($fechaString, "01/12", "31/12");
//    echo "La fecha '{$fechaString}' está entre el 1 y 31 de diciembre: " . ($estaEnDiciembreString ? 'Sí' : 'No') . "\n"; // Sí
//
//    // Otro rango de ejemplo (entre el 15 de abril y el 30 de junio)
//    $fechaOtroRango = Carbon::createFromDate(2023, 5, 20);
//    $estaEnOtroRango = UtilsController::isWithinDayMonthRange($fechaOtroRango, "15/04", "30/06");
//    echo "La fecha {$fechaOtroRango->format('d-m-Y')} está entre el 15 de abril y el 30 de junio: " . ($estaEnOtroRango ? 'Sí' : 'No') . "\n"; // Sí
//
//    $fechaFueraOtroRango = Carbon::createFromDate(2023, 7, 1);
//    $estaFueraOtroRango = UtilsController::isWithinDayMonthRange($fechaFueraOtroRango, "15/04", "30/06");
//    echo "La fecha {$fechaFueraOtroRango->format('d-m-Y')} está entre el 15 de abril y el 30 de junio: " . ($estaFueraOtroRango ? 'Sí' : 'No') . "\n"; // No
//
//    // Ejemplo de un string de rango mal formado
//    $fechaMalRango = Carbon::now();
//    $rangoInvalido = UtilsController::isWithinDayMonthRange($fechaMalRango, "1/1", "31-12"); // Esto generará un E_USER_WARNING
//    echo "Intento con rango inválido: " . ($rangoInvalido ? 'Sí' : 'No') . "\n";


    /**
     * Compara dos fechas para determinar si la primera fecha ha pasado la segunda.
     *
     * @param Carbon|string $date1 La primera fecha (puede ser un objeto Carbon o un string parseable por Carbon).
     * @param Carbon|string $date2 La segunda fecha (puede ser un objeto Carbon o un string parseable por Carbon).
     * @return bool True si la fecha1 es posterior a la fecha2, false en caso contrario o si hay error al parsear.
     */
    public static function isDate1PastDate2(Carbon|string $date1, Carbon|string $date2): bool
    {
        try {
            // Convertir a objetos Carbon si son strings
            $carbonDate1 = ($date1 instanceof Carbon) ? $date1 : Carbon::parse($date1);
            $carbonDate2 = ($date2 instanceof Carbon) ? $date2 : Carbon::parse($date2);

            // Comprobar si date1 es mayor (posterior) que date2
            return $carbonDate1->gt($carbonDate2);
        } catch (\Exception $e) {
            // Manejo de error si los strings de fecha no son válidos
            // Puedes loggear el error si lo deseas: error_log("Error al parsear fechas: " . $e->getMessage());
            return false; // O lanzar la excepción, según prefieras
        }
    }

    // Ejemplos de uso dentro de alguna clase o contexto donde UtilsController esté disponible:

// $fechaActual = Carbon::now();
// $fechaPasada = Carbon::now()->subDay();
// $fechaFutura = Carbon::now()->addDay();

// echo "Fecha actual vs fecha pasada: ";
// var_dump(UtilsController::isDate1PastDate2($fechaActual, $fechaPasada)); // true

// echo "Fecha pasada vs fecha actual: ";
// var_dump(UtilsController::isDate1PastDate2($fechaPasada, $fechaActual)); // false

// echo "Fecha actual vs fecha futura: ";
// var_dump(UtilsController::isDate1PastDate2($fechaActual, $fechaFutura)); // false

// echo "Fecha futura vs fecha actual: ";
// var_dump(UtilsController::isDate1PastDate2($fechaFutura, $fechaActual)); // true

// echo "Fecha actual vs fecha actual: ";
// var_dump(UtilsController::isDate1PastDate2($fechaActual, $fechaActual)); // false

// Usando strings
// echo "String '2023-10-27' vs '2023-10-26': ";
// var_dump(UtilsController::isDate1PastDate2('2023-10-27', '2023-10-26')); // true

// echo "String '2023-10-26' vs '2023-10-27': ";
// var_dump(UtilsController::isDate1PastDate2('2023-10-26', '2023-10-27')); // false
}
