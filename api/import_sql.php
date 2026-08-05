<?php
$host = '127.0.0.1';
$port = '8889';
$db   = 'inventario_laboratorio';
$user = 'root';
$pass = 'root';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $sql = file_get_contents('/Users/estuvar4/Documents/2. software/13. SIVAR/import_inventory.sql');
    
    // Ejecutar el script SQL
    $pdo->exec($sql);
    
    echo "¡Datos importados con éxito desde import_inventory.sql!\n";
} catch (PDOException $e) {
    echo "Error de BD: " . $e->getMessage() . "\n";
} catch (Exception $e) {
    echo "Error general: " . $e->getMessage() . "\n";
}
