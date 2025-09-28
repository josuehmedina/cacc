<?php
require 'vendor/autoload.php';
use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription;

// Claves VAPID generadas
$vapidKeys = [
    'publicKey' => 'BCBl4tYuUDagqnHQfDnL8uYJT_VybepMt-0_ehnRaj9xSNtIZIdAXClzNLbGgZeSvPvSEcCNjl_EdozV2O3SoEQ',
    'privateKey' => '8xrYDzBKRSHhC2ZKH3-Nvh8lgW7u-vao4WLhEj28ORw'
];

// Obtener la suscripción almacenada (puedes guardarla en BD cuando el usuario se suscribe)
$subscription = Subscription::create(json_decode(file_get_contents('subscription.json'), true));

$webPush = new WebPush([
    'VAPID' => [
        'subject' => 'mailto:josuehmedina@gmail.com',
        'publicKey' => $vapidKeys['publicKey'],
        'privateKey' => $vapidKeys['privateKey'],
    ],
]);

// Crear el mensaje de notificación
$payload = json_encode([
    'title' => 'Alumno Validado',
    'body' => 'Tu validación ha sido confirmada con éxito.',
]);

// Enviar la notificación
$webPush->queueNotification($subscription, $payload);

foreach ($webPush->flush() as $report) {
    if ($report->isSuccess()) {
        echo "Notificación enviada con éxito.";
    } else {
        echo "Error al enviar notificación: " . $report->getReason();
    }
}
?>
