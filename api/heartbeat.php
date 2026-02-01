<?php
/**
 * Server Uptime Heartbeat – ক্রন দিয়ে প্রতি ১–২ মিনিটে কল করুন।
 * ডাউন হলে অ্যাডমিনের কাছে ইমেইল যাবে (রিকভার হওয়ার পর)।
 */
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require_once __DIR__ . '/../config.php';

function getRecoveryEmailTemplate($siteName, $lastSeen, $recoveredAt, $durationMinutes) {
    $durationText = $durationMinutes >= 60
        ? floor($durationMinutes / 60) . ' ঘণ্টা ' . ($durationMinutes % 60) . ' মিনিট'
        : $durationMinutes . ' মিনিট';
    return '<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>সার্ভার রিকভারি নোটিফিকেশন</title>
</head>
<body style="margin:0; padding:0; font-family: \'Segoe UI\', Tahoma, Geneva, Verdana, sans-serif; background:#f1f5f9;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f1f5f9; padding: 24px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width: 520px; background:#ffffff; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.07); overflow: hidden;">
                    <tr>
                        <td style="background: linear-gradient(135deg, #0ea5e9 0%, #06b6d4 100%); padding: 24px; text-align: center;">
                            <h1 style="margin:0; color:#ffffff; font-size: 20px; font-weight: 700;">সার্ভার আবার চালু হয়েছে</h1>
                            <p style="margin: 8px 0 0; color: rgba(255,255,255,0.9); font-size: 14px;">' . htmlspecialchars($siteName) . '</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 28px 24px;">
                            <p style="margin:0 0 20px; color:#475569; font-size: 15px; line-height: 1.6;">ডাউনটাইম শেষ। আপনার সাইটের সার্ভার আবার সচল হয়েছে।</p>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f8fafc; border-radius: 8px; border: 1px solid #e2e8f0;">
                                <tr>
                                    <td style="padding: 16px 20px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                            <tr>
                                                <td style="padding: 8px 0; color:#64748b; font-size: 13px;">শেষ দেখা গিয়েছিল</td>
                                                <td style="padding: 8px 0; color:#0f172a; font-size: 14px; font-weight: 600; text-align: right;">' . htmlspecialchars($lastSeen) . '</td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 8px 0; color:#64748b; font-size: 13px;">আবার চালু</td>
                                                <td style="padding: 8px 0; color:#0f172a; font-size: 14px; font-weight: 600; text-align: right;">' . htmlspecialchars($recoveredAt) . '</td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 8px 0; color:#64748b; font-size: 13px;">ডাউনটাইম (আনুমানিক)</td>
                                                <td style="padding: 8px 0; color:#dc2626; font-size: 14px; font-weight: 600; text-align: right;">' . htmlspecialchars($durationText) . '</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                            <p style="margin: 20px 0 0; color:#94a3b8; font-size: 12px; line-height: 1.5;">এই ইমেইলটি অটোমেটিক পাঠানো হয়েছে। অ্যাডমিন ড্যাশবোর্ডে সার্ভার হেলথ দেখতে পারবেন।</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 16px 24px; background:#f8fafc; border-top: 1px solid #e2e8f0; text-align: center;">
                            <p style="margin:0; color:#94a3b8; font-size: 12px;">' . htmlspecialchars($siteName) . ' · Server Uptime Monitor</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';
}

$DOWN_THRESHOLD_MINUTES = 5;
$response = ['ok' => true, 'message' => 'Heartbeat recorded'];

try {
    $cols = $pdo->query("SHOW COLUMNS FROM site_settings LIKE 'server_last_heartbeat'");
    if ($cols->rowCount() === 0) {
        $pdo->exec("ALTER TABLE site_settings ADD COLUMN server_last_heartbeat DATETIME NULL DEFAULT NULL");
        $pdo->exec("ALTER TABLE site_settings ADD COLUMN server_down_since DATETIME NULL DEFAULT NULL");
    }
    $colAlert = $pdo->query("SHOW COLUMNS FROM site_settings LIKE 'server_alert_email'");
    if ($colAlert->rowCount() === 0) {
        $pdo->exec("ALTER TABLE site_settings ADD COLUMN server_alert_email VARCHAR(255) NULL DEFAULT NULL");
        $settings = $pdo->query("SELECT * FROM site_settings WHERE id=1")->fetch();
    }

    $stmt = $pdo->query("SELECT server_last_heartbeat, server_down_since FROM site_settings WHERE id = 1");
    $row = $stmt->fetch();
    $now = date('Y-m-d H:i:s');
    $last = $row['server_last_heartbeat'] ?? null;
    $downSince = $row['server_down_since'] ?? null;

    $gapMinutes = $last ? (strtotime($now) - strtotime($last)) / 60 : 0;
    // সার্ভার ডাউন রিকভারি ইমেইল: server_alert_email সেট থাকলে সেখানে, নাহলে সাইটের email
    $adminEmail = !empty($settings['server_alert_email']) ? trim($settings['server_alert_email']) : ($settings['email'] ?? null);
    $siteName = $settings['site_name'] ?? 'Site';

    // রিকভারি: আগের হার্টবিট ৫ মিনিটের বেশি আগে = ডাউন ছিল, এখন আপ
    if ($last && $gapMinutes > $DOWN_THRESHOLD_MINUTES && $adminEmail) {
        $subject = '[' . $siteName . '] সার্ভার আবার চালু – ডাউনটাইম শেষ';
        $lastFormatted = date('d F Y, h:i A', strtotime($last));
        $nowFormatted = date('d F Y, h:i A', strtotime($now));
        $durationMin = round($gapMinutes);
        $bodyHtml = getRecoveryEmailTemplate($siteName, $lastFormatted, $nowFormatted, $durationMin);
        $headers = "From: noreply@" . ($_SERVER['HTTP_HOST'] ?? 'localhost') . "\r\n";
        $headers .= "MIME-Version: 1.0\r\nContent-Type: text/html; charset=UTF-8\r\n";
        @mail($adminEmail, $subject, $bodyHtml, $headers);
        $response['recovery_email_sent'] = true;
    }

    $pdo->prepare("UPDATE site_settings SET server_last_heartbeat = ?, server_down_since = NULL WHERE id = 1")->execute([$now]);
} catch (PDOException $e) {
    $response = ['ok' => false, 'message' => 'Database error'];
}

echo json_encode($response);
