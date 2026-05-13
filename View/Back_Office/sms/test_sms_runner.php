<?php
require_once '../../../vendor/autoload.php'; // Adjust path to Twilio autoload
require_once '../../../config/config.php'; // Adjust path to your config.php
require_once '../../../config/env.php';

use Twilio\Rest\Client;

// Twilio credentials
$sid = app_env_required('TWILIO_ACCOUNT_SID');
$token = app_env_required('TWILIO_AUTH_TOKEN');
$twilio = new Client($sid, $token);
$toNumber = app_env_required('TWILIO_TO_NUMBER');
$messagingServiceSid = app_env_required('TWILIO_MESSAGING_SERVICE_SID');

// Use your config class to get PDO connection
$pdo = config::getConnexion();

// Monitoring loop
while (true) {
    // Get current time and window for 1 minute from now
    $now = time();
    $windowStart = date('Y-m-d H:i:s', $now); // current time
    $windowEnd   = date('Y-m-d H:i:s', $now + 60); // 1 minute from now

    // Query entretiens scheduled in this window (within the next minute)
    $sql = "SELECT id_vehicule, Date FROM entretiens_vehicules 
            WHERE statut = 'non soumis' AND Date BETWEEN :start AND :end";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['start' => $windowStart, 'end' => $windowEnd]);
    $rows = $stmt->fetchAll();

    if (count($rows) > 0) {
        foreach ($rows as $row) {
            $message = $twilio->messages->create(
                $toNumber,
                [
                    "messagingServiceSid" => $messagingServiceSid,
                    "body" => "⏰ Rappel: Entretien véhicule prévu à {$row['Date']} dans les prochaines 1 minute."
                ]
            );
            echo "✔ SMS envoyé pour l'entretien véhicule ID {$row['id_vehicule']}: SID {$message->sid}\n";
        }
    } else {
        echo "❌ Aucun entretien prévu dans la prochaine minute.\n";
    }

    // Sleep for 5 seconds before the next check (adjust as needed)
    sleep(5);
}
?>
