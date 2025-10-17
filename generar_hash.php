<?php
$password = 'estudiante123';
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "Hash generado para 'estudiante123':\n";
echo $hash . "\n\n";

// Verificar que funciona
if (password_verify($password, $hash)) {
    echo "✓ Verificación exitosa!\n";
} else {
    echo "✗ Error en verificación\n";
}
?>
