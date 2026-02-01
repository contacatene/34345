<?php
header('Content-Type: application/json');
header('Cache-Control: no-cache, must-revalidate');

/**
 * CHECK DINÁMICO v7 - Sincronizado con Panel Pro
 */

// 1. Identificar al usuario por su IP (ID único)
$ip = $_SERVER['REMOTE_ADDR'];
$ip_clean = str_replace([':', '.'], '_', $ip);

// 2. Ruta del archivo JSON que genera el panel
// El panel guarda archivos como: status_127_0_0_1.json
$file_path = "status_" . $ip_clean . ".json";

// 3. Lógica de respuesta al Index
if (file_exists($file_path)) {
    $content = file_get_contents($file_path);
    $data = json_decode($content, true);
    
    // Verificamos si el JSON es válido y tiene una acción
    if (isset($data['action'])) {
        $accion = $data['action'];

        // Enviamos la respuesta al JavaScript
        echo json_encode(["action" => $accion]);

        /**
         * LÓGICA DE AUTO-LIMPIEZA
         * Si la acción es un error, borramos el archivo para que el usuario
         * pueda reintentar y el panel no lo deje pegado en error infinito.
         */
        if (in_array($accion, ['error', 'error_otp'])) {
            unlink($file_path); 
        }
    } else {
        echo json_encode(["action" => "waiting"]);
    }
} else {
    // Si no existe el archivo para esa IP, el usuario sigue en "Espere por favor..."
    echo json_encode(["action" => "waiting"]);
}
?>