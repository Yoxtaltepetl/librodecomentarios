<?php
session_start();

$file = 'guestbook.txt';
$mensaje_confirmacion = '';

if (isset($_SESSION['mensaje_confirmacion'])) {
    $mensaje_confirmacion = $_SESSION['mensaje_confirmacion'];
    unset($_SESSION['mensaje_confirmacion']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = htmlspecialchars(trim($_POST['nombre'] ?? ''));
    $mensaje = htmlspecialchars(trim($_POST['mensaje'] ?? ''));

    if (!empty($nombre) && !empty($mensaje)) {
        $fecha = date('Y-m-d H:i:s');
        $entrada = "[$fecha] $nombre: $mensaje\n---\n";

        file_put_contents($file, $entrada, FILE_APPEND | LOCK_EX);
        $_SESSION['mensaje_confirmacion'] = "¡Gracias por tu mensaje!";

        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        $mensaje_confirmacion = "Por favor completa todos los campos.";
    }
}


$mensajes = [];
if (file_exists($file)) {
    $contenido = file_get_contents($file);
    $entradas = explode("---\n", $contenido);
    $mensajes = array_filter($entradas);
    $mensajes = array_reverse($mensajes);
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Libro de Visitas</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>📖 Libro de Visitas</h1>
        <p class="subtitle">Déjanos tu mensaje y comparte tus pensamientos</p>

        <?php if (!empty($mensaje_confirmacion)): ?>
            <?php if (strpos($mensaje_confirmacion, 'Gracias') !== false): ?>
                <div class="mensaje-confirmacion">
                <?php else: ?>
                    <div class="mensaje-error">
                    <?php endif; ?>
                    <?php echo $mensaje_confirmacion; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="nombre">Tu nombre:</label>
                    <input type="text" id="nombre" name="nombre" required maxlength="100">
                </div>

                <div class="form-group">
                    <label for="mensaje">Tu mensaje:</label>
                    <textarea id="mensaje" name="mensaje" required maxlength="500"></textarea>
                </div>
                <button type="submit">Enviar Mensaje</button>
            </form>

            <div class="mensajes-section">
                <h2>Mensajes de visitantes (<?php echo count($mensajes); ?>)</h2>

                <?php if (empty($mensajes)): ?>
                    <div class="no-mensajes">
                        <p>Aún no hay mensajes. ¡Sé el primero en dejar uno!</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($mensajes as $entrada): ?>
                        <?php
                 
                        preg_match('/\[(.*?)\]\s*(.*?):\s*(.*)/s', $entrada, $matches);
                        if (count($matches) >= 4):
                            $fecha = $matches[1];
                            $nombre = $matches[2];
                            $texto = $matches[3];
                            ?>
                            <div class="mensaje-item">
                                <div class="mensaje-header">
                                    <span class="mensaje-nombre"><?php echo htmlspecialchars($nombre); ?></span>
                                    <span class="mensaje-fecha"><?php echo htmlspecialchars($fecha); ?></span>
                                </div>
                                <div class="mensaje-texto">
                                    <?php echo nl2br(htmlspecialchars($texto)); ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
</body>

</html>