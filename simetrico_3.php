<?php

/**
 * Cifra un mensaje usando una clave de sustitución.
 *
 * @param string $mensaje El mensaje a cifrar.
 * @param array $clave Un array asociativo que mapea las letras a sus sustituciones.
 * @return string El mensaje cifrado.
 */
function cifrar_mensaje($mensaje, $clave) {
    $mensaje_cifrado = "";
    // str_split divide el string en un array de caracteres
    $caracteres = str_split($mensaje);

    // Recorremos cada caracter del array
    foreach ($caracteres as $caracter) {
        // strtolower convierte el caracter a minúscula para que coincida con nuestra clave
        $caracter_minuscula = strtolower($caracter);

        // Verificamos si el caracter en minúscula está en nuestra clave
        if (array_key_exists($caracter_minuscula, $clave)) {
            // Si está, agregamos su valor cifrado.
            $mensaje_cifrado .= $clave[$caracter_minuscula];
        } else {
            // Si no está (es un espacio, número, etc.), lo dejamos tal cual
            $mensaje_cifrado .= $caracter;
        }
    }
    return $mensaje_cifrado;
}

/**
 * Descifra un mensaje cifrado usando una clave de sustitución.
 *
 * @param string $mensaje_cifrado El mensaje a descifrar.
 * @param array $clave Un array asociativo que mapea las letras a sus sustituciones.
 * @return string El mensaje descifrado.
 */
function descifrar_mensaje($mensaje_cifrado, $clave) {
    // Invertimos el array para el descifrado: de valor -> a letra
    $clave_inversa = array_flip($clave);
    
    // El descifrado es un poco más complejo si los valores son de más de un dígito.
    // Usaremos strtr para reemplazar todos los valores de una vez.
    // Primero, preparamos la clave inversa para strtr
    $traduccion = [];
    foreach ($clave_inversa as $valor => $letra) {
        $traduccion[$valor] = strtoupper($letra);
    }
    
    // strtr reemplaza todas las ocurrencias de las claves por sus valores
    $mensaje_descifrado = strtr($mensaje_cifrado, $traduccion);
    
    return $mensaje_descifrado;
}

// --- Configuración y uso del algoritmo ---

// Definimos nuestra clave de sustitución usando un array asociativo
// 'a': 0, 'b': 1, 'c': 2, etc. (usamos minúsculas)
$mi_clave = [
    'a' => '00', 'b' => '01', 'c' => '02', 'd' => '03', 'e' => '04', 'f' => '05', 'g' => '06',
    'h' => '07', 'i' => '08', 'j' => '09', 'k' => '10', 'l' => '11', 'm' => '12',
    'n' => '13', 'o' => '14', 'p' => '15', 'q' => '16', 'r' => '17', 's' => '18',
    't' => '19', 'u' => '20', 'v' => '21', 'w' => '22', 'x' => '23', 'y' => '24',
    'z' => '25'
];

// Mensaje que queremos cifrar
$mi_mensaje = "Hola mundo, esto es un mensaje secreto.";

// Ciframos el mensaje
$mensaje_cifrado_final = cifrar_mensaje($mi_mensaje, $mi_clave);
echo "Mensaje original: " . $mi_mensaje . "\n";
echo "Mensaje cifrado: " . $mensaje_cifrado_final . "\n";

// Desciframos el mensaje
$mensaje_descifrado_final = descifrar_mensaje($mensaje_cifrado_final, $mi_clave);
echo "Mensaje descifrado: " . $mensaje_descifrado_final . "\n";
?>