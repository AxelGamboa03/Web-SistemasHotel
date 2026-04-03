<?php 

$token = 'EAARlJ1ctA0kBO1N4gkJPQIGU07ZBT4o8FVjhD9X8BePaHuYj45sXz8Bxno4XKy5pJDAmSJfUFic6Y2kEvWRLhCCc2KR1v4EP2ZAl52AhF39ZAXAfm2xohw88TLtCcdyLysxVXOozLZByLPEdZBNpOtTXEWwPm31mucZBpigQSdZBD3o3jdwdjZCmT8SA0mreMGQmuxGg352Qq17mM1sMZCfO3boEkXlb9SGQc9GuOtiupoXwE';

// Número de teléfono
$telefono = '51952111004';
// URL de la API
$url = 'https://graph.facebook.com/v21.0/487967001064105/messages';

// Configuración del mensaje personalizado
$mensaje = json_encode([
    "messaging_product" => "whatsapp",
    "to" => $telefono,
    "type" => "text",
    "text" => [
        "body" => "Asunto: Orden de Servicio de Limpieza para Habitación

Estimado/a equipo de limpieza,
        
Por la presente, solicito que se realice el servicio de limpieza en la siguiente habitación:
        
        *Número de Habitación:* $numero_Habitacion
        *Horario Preferido:* 10 am. - 11 am.
        *Requerimientos Especiales: Ninguno* 

Les agradezco coordinar la limpieza en el horario indicado y asegurar que se cumplan los requerimientos mencionados. Quedo a la espera de su confirmación.
        
Saludos cordiales,"
    ]
]);

// Encabezados
$header = [
    "Authorization: Bearer " . $token,
    "Content-Type: application/json"
];

// Inicialización y configuración de cURL
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_POSTFIELDS, $mensaje);
curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

// Ejecución y respuesta
$response = json_decode(curl_exec($curl), true);
print_r($response);
$status_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
curl_close($curl);
?>


