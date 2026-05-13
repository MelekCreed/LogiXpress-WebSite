<?php
require_once '../../../vendor/autoload.php'; // Adjust path to Twilio autoload
require_once '../../../config/config.php';   // Adjust path to your config.php
require_once '../../../config/env.php';

use Twilio\Rest\Client;

date_default_timezone_set('Africa/Tunis');
set_time_limit(0); // Prevent script timeout

// Twilio credentials
$sid = app_env_required('TWILIO_ACCOUNT_SID');
$token = app_env_required('TWILIO_AUTH_TOKEN');
$twilio = new Client($sid, $token);
$toNumber = app_env_required('TWILIO_TO_NUMBER');
$fromNumber = app_env_required('TWILIO_FROM_NUMBER');

// Get DB connection
$pdo = config::getConnexion();

// Log messages to file
function logMessage($message) {
    file_put_contents('sms_log.txt', "[" . date('Y-m-d H:i:s') . "] " . $message . "\n", FILE_APPEND);
}

while (true) {
    try {
        logMessage("🔍 Checking for upcoming entretiens...");

        $now = time();
        $windowStart = date('Y-m-d H:i:s', $now + 10); // Start in 10s
        $windowEnd   = date('Y-m-d H:i:s', $now + 70); // End in 70s

        $sql = "SELECT id_vehicule, Date, statut FROM entretiens_vehicules 
                WHERE statut = 'non soumis' AND Date BETWEEN :start AND :end";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['start' => $windowStart, 'end' => $windowEnd]);
        $rows = $stmt->fetchAll();

        if ($rows) {
            foreach ($rows as $row) {
                logMessage("📅 Entretien found: Vehicle ID {$row['id_vehicule']} at {$row['Date']}");

                $currentTime = time();
                $entretienTime = strtotime($row['Date']);
                $timeRemaining = $entretienTime - $currentTime;

                if ($timeRemaining > 0 && $timeRemaining <= 60) {
                    logMessage("⏳ Countdown: {$timeRemaining}s to SMS...");

                    sleep($timeRemaining); // Wait exactly until the entretien time

                    // Send SMS
                    $message = $twilio->messages->create(
                        $toNumber,
                        [
                            "from" => $fromNumber,
                            "body" => "⏰ Reminder: Entretien vehicle scheduled at {$row['Date']}."
                        ]
                    );
                    
                    logMessage("✔ SMS sent: Vehicle ID {$row['id_vehicule']} - SID {$message->sid}");
                }
            }
        } else {
            logMessage("🕒 No entretien found in the next minute.");
        }

    } catch (Exception $e) {
        //logMessage("❌ Error: " . $e->getMessage());
    }

    sleep(5); // Polling interval
}
