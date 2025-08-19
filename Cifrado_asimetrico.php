<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cifrado Asimétrico RSA con OpenSSL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 0.75rem; }
        textarea { font-family: monospace; font-size: 0.9rem; }
    </style>
</head>
<body>

<div class="container py-5">
    <h1 class="text-center mb-4">🔐 Cifrado Asimétrico RSA con OpenSSL</h1>

    <div class="card p-4 shadow-sm">
        <form method="POST">
            <div class="mb-3">
                <label for="mensaje" class="form-label fw-bold">📝 Ingresa tu mensaje</label>
                <textarea class="form-control" id="mensaje" name="mensaje" rows="3" required placeholder="Escribe tu mensaje aquí..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Cifrar y Descifrar</button>
        </form>
    </div>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST["mensaje"])) {
        $mensaje_original = $_POST["mensaje"];

        // Ruta al ejecutable de OpenSSL
        $openssl_exe = "C:\\xampp\\apache\\bin\\openssl.exe";

        // Generar clave privada
        $clave_privada = shell_exec("\"$openssl_exe\" genrsa 2048");
        file_put_contents("clave_privada.pem", $clave_privada);

        // Generar clave pública
        $clave_publica = shell_exec("\"$openssl_exe\" rsa -in clave_privada.pem -pubout");

        // Cifrar con clave pública
        $mensaje_cifrado = '';
        $mensaje_descifrado = '';
        $mensaje_cifrado_base64 = '';

        if (openssl_public_encrypt($mensaje_original, $mensaje_cifrado, $clave_publica)) {
            $mensaje_cifrado_base64 = base64_encode($mensaje_cifrado);

            // Descifrar con clave privada
            if (openssl_private_decrypt($mensaje_cifrado, $mensaje_descifrado, $clave_privada)) {
                ?>
                <div class="mt-4 card p-4 bg-white shadow-sm">
                    <h5 class="text-success">✅ Resultado</h5>
                    <p><strong>📨 Mensaje Original:</strong> <?= htmlspecialchars($mensaje_original) ?></p>
                    <p><strong>📦 Mensaje Cifrado (Base64):</strong></p>
                    <textarea class="form-control" rows="3" readonly><?= $mensaje_cifrado_base64 ?></textarea>
                    <p><strong>🔓 Mensaje Descifrado:</strong> <?= htmlspecialchars($mensaje_descifrado) ?></p>
                    <hr>
                    <h6 class="text-primary">🔐 Clave Pública</h6>
                    <textarea class="form-control" rows="6" readonly><?= $clave_publica ?></textarea>
                    <h6 class="text-danger mt-3">🔒 Clave Privada</h6>
                    <textarea class="form-control" rows="8" readonly><?= $clave_privada ?></textarea>
                </div>
                <?php
            } else {
                echo "<div class='alert alert-warning mt-4'>⚠️ No se pudo descifrar el mensaje con la clave privada.</div>";
            }
        } else {
            echo "<div class='alert alert-warning mt-4'>⚠️ No se pudo cifrar el mensaje con la clave pública.</div>";
        }
    }
    ?>
</div>

</body>
</html>
