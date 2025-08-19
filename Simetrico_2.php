<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>🔐 AES-256-CBC | Cifrado y Descifrado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .card {
            border-radius: 0.75rem;
        }
        .btn-copy {
            float: right;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="text-center mb-4">
        <h1 class="display-5">🔐 AES-256-CBC</h1>
        <p class="lead">Cifra o descifra mensajes con una clave personalizada</p>
    </div>

    <div class="card shadow-sm p-4">
        <form method="POST">
            <div class="mb-3">
                <label for="mensaje" class="form-label fw-bold">📝 Mensaje o texto cifrado (Base64)</label>
                <textarea class="form-control" id="mensaje" name="mensaje" rows="3" required placeholder="Escribe tu mensaje o texto cifrado aquí..."></textarea>
            </div>
            <div class="mb-3">
                <label for="clave" class="form-label fw-bold">🔑 Clave secreta (opcional)</label>
                <input type="text" class="form-control" id="clave" name="clave" placeholder="Tu clave personalizada (mínimo 32 caracteres)">
            </div>
            <button type="submit" class="btn btn-primary w-100">Procesar</button>
        </form>
    </div>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["mensaje"])) {
        $entrada = $_POST["mensaje"];
        $clave_usuario = $_POST["clave"];

        $clave_final = !empty($clave_usuario)
            ? substr(hash('sha256', $clave_usuario, true), 0, 32)
            : substr(hash('sha256', "ClavePorDefectoSeguraDe32Bytes", true), 0, 32);

        $es_base64 = base64_encode(base64_decode($entrada, true)) === $entrada;

        echo '<div class="card mt-4 shadow-sm p-4">';
        if ($es_base64) {
            $mensaje_decodificado = base64_decode($entrada);
            $iv_length = openssl_cipher_iv_length('aes-256-cbc');
            $iv_obtenido = substr($mensaje_decodificado, 0, $iv_length);
            $texto_cifrado_obtenido = substr($mensaje_decodificado, $iv_length);
            $texto_descifrado = openssl_decrypt($texto_cifrado_obtenido, 'aes-256-cbc', $clave_final, 0, $iv_obtenido);

            echo '<h5 class="text-info">🔓 Descifrado Detectado</h5>';
            echo '<p><strong>Texto Cifrado:</strong> <span id="cifrado">' . htmlspecialchars($entrada) . '</span> <button class="btn btn-sm btn-outline-secondary btn-copy" onclick="copiarTexto(\'cifrado\')">📋 Copiar</button></p>';
            echo '<p><strong>Clave Usada:</strong> ' . htmlspecialchars($clave_usuario ?: "Clave por defecto") . '</p>';
            echo '<p><strong>Texto Descifrado:</strong> <span id="descifrado">' . ($texto_descifrado ?: "<em>No se pudo descifrar con esta clave</em>") . '</span> <button class="btn btn-sm btn-outline-secondary btn-copy" onclick="copiarTexto(\'descifrado\')">📋 Copiar</button></p>';
        } else {
            $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
            $texto_cifrado = openssl_encrypt($entrada, 'aes-256-cbc', $clave_final, 0, $iv);
            $mensaje_final = base64_encode($iv . $texto_cifrado);

            $mensaje_decodificado = base64_decode($mensaje_final);
            $iv_obtenido = substr($mensaje_decodificado, 0, openssl_cipher_iv_length('aes-256-cbc'));
            $texto_cifrado_obtenido = substr($mensaje_decodificado, openssl_cipher_iv_length('aes-256-cbc'));
            $texto_descifrado = openssl_decrypt($texto_cifrado_obtenido, 'aes-256-cbc', $clave_final, 0, $iv_obtenido);

            echo '<h5 class="text-success">🔐 Cifrado Realizado</h5>';
            echo '<p><strong>Texto Original:</strong> ' . htmlspecialchars($entrada) . '</p>';
            echo '<p><strong>Clave Usada:</strong> ' . htmlspecialchars($clave_usuario ?: "Clave por defecto") . '</p>';
            echo '<p><strong>Texto Cifrado (Base64):</strong> <span id="cifrado">' . $mensaje_final . '</span> <button class="btn btn-sm btn-outline-secondary btn-copy" onclick="copiarTexto(\'cifrado\')">📋 Copiar</button></p>';
            echo '<p><strong>Texto Descifrado:</strong> <span id="descifrado">' . $texto_descifrado . '</span> <button class="btn btn-sm btn-outline-secondary btn-copy" onclick="copiarTexto(\'descifrado\')">📋 Copiar</button></p>';
        }
        echo '</div>';
    }
    ?>

</div>

<script>
function copiarTexto(id) {
    const texto = document.getElementById(id).innerText;
    navigator.clipboard.writeText(texto).then(() => {
        alert("Texto copiado al portapapeles");
    });
}
</script>

</body>
</html>
