<?php
$dir = __DIR__ . '/public/uploads/';

echo "<h3>Diagnóstico de uploads</h3>";
echo "Ruta: <code>$dir</code><br>";
echo "¿Existe? " . (is_dir($dir) ? '✓ Sí' : '✗ No — CRÉALA') . "<br>";
echo "¿Escribible? " . (is_writable($dir) ? '✓ Sí' : '✗ No — problema de permisos') . "<br>";

echo "<hr><h4>Archivos en uploads:</h4>";
$files = glob($dir . '*');
if (empty($files)) {
    echo "Carpeta vacía — las imágenes no se están guardando";
} else {
    foreach ($files as $f) {
        echo basename($f) . "<br>";
    }
}