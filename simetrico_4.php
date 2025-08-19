<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cifrado por Sustitución</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 0.75rem;
        }
        .result-box {
            background-color: #fff;
            padding: 1rem;
            border-radius: 0.5rem;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="text-center mb-4">
        <h1 class="display-5">🔐 Cifrado por Sustitución</h1>
        <p class="lead">Convierte tu mensaje en código numérico y recupéralo fácilmente</p>
    </div>

    <div class="card p-4 shadow-sm">
        <form method="POST">
            <div class="mb-3">
                <label for="mensaje" class="form-label fw-bold">📝 Mensaje a cifrar</label>
                <textarea class="form-control" id="mensaje" name="mensaje" rows="3" required placeholder="Escribe tu mensaje aquí..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Procesar</button>
        </form>
    </div>

    <?php
    // Función para cifrar
function cifrar_mensaje($mensaje, $clave) {
    $mensaje_cifrado = "";
    $caracteres = str_split($mensaje);
    foreach ($caracteres as $caracter) {
        if (array_key_exists($caracter, $clave)) {
            $mensaje_cifrado .= $clave[$caracter] . " ";
        } else {
            $mensaje_cifrado .= $caracter . " ";
        }
    }
    return trim($mensaje_cifrado);
}


    // Función para descifrar
function descifrar_mensaje($mensaje_cifrado, $clave) {
    $clave_inversa = array_flip($clave);
    $mensaje_descifrado = "";
    $codigos = explode(" ", $mensaje_cifrado);
    foreach ($codigos as $codigo) {
        if (array_key_exists($codigo, $clave_inversa)) {
            $mensaje_descifrado .= $clave_inversa[$codigo];
        } else {
            $mensaje_descifrado .= $codigo;
        }
    }
    return $mensaje_descifrado;
}


    // Clave de sustitución
   $mi_clave = [
    'a' => '3',
    'b' => '5',
    'c' => '2',
    'd' => '8',
    'e' => '1',
    'f' => '6',
    'g' => '4',
    'h' => '9',
    'i' => '7',
    'j' => '0',
    'k' => '11  ',
    'l' => '13',
    'm' => '15',
    'n' => '17',
    'o' => '19',
    'p' => '21',
    'q' => '23',
    'r' => '25',
    's' => '27',
    't' => '29',
    'u' => '31',
    'v' => '33',
    'w' => '35',
    'x' => '37',
    'y' => '39',
    'z' => '41'
];


    if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["mensaje"])) {
        $mi_mensaje = $_POST["mensaje"];
        $mensaje_cifrado_final = cifrar_mensaje($mi_mensaje, $mi_clave);
        $mensaje_descifrado_final = descifrar_mensaje($mensaje_cifrado_final, $mi_clave);
    ?>
    <div class="mt-4 result-box">
        <h5 class="text-success">✅ Resultado</h5>
        <p><strong>Mensaje Original:</strong> <?= htmlspecialchars($mi_mensaje) ?></p>
        <p><strong>Mensaje Cifrado:</strong> <?= $mensaje_cifrado_final ?></p>
        <p><strong>Mensaje Descifrado:</strong> <?= $mensaje_descifrado_final ?></p>
    </div>
    <?php } ?>
</div>

</body>
</html>
