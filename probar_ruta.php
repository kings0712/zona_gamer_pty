<?php
if (file_exists('dompdf/autoload.inc.php')) {
    echo "✅ Ruta correcta: dompdf/autoload.inc.php encontrado";
} else {
    echo "❌ Ruta incorrecta: dompdf/autoload.inc.php NO encontrado";
    echo "<br>Directorio actual: " . getcwd();
    echo "<br>Archivos en la carpeta: ";
    print_r(scandir('.'));
}
?>