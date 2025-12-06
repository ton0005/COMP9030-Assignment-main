<?php
// Event + Alerts helper functions

if (!function_exists('record_event')) {
    function record_event(mysqli $conn, string $type, array $actor, string $entity_type, int $entity_id, array $payload = []): int {
        $actor_id = isset($actor['user_id']) ? (int)$actor['user_id'] : null;
        $payload_json = !empty($payload) ? json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null;

        if ($stmt = $conn->prepare("INSERT INTO events (type, actor_id, entity_type, entity_id, payload_json) VALUES (?,?,?,?,?)")) {
            $stmt->bind_param('sisis', $type, $actor_id, $entity_type, $entity_id, $payload_json);
            $stmt->execute();
            $id = (int)$conn->insert_id;
            $stmt->close();
            return $id;
        }
        return 0;
    }
}

if (!function_exists('enqueue_alerts_for_event')) {
    function enqueue_alerts_for_event(mysqli $conn, int $event_id, string $type): void {
        // Find admins who opted into this event_type
        $sql = "SELECT ap.admin_id, ap.notify_email, ap.notify_in_app, u.email, u.full_name
                FROM admin_alert_prefs ap
                JOIN users u ON u.id = ap.admin_id
                WHERE ap.event_type = ?";
        if ($st = $conn->prepare($sql)) {
            $st->bind_param('s', $type);
            $st->execute();
            $res = $st->get_result();
            while ($row = $res->fetch_assoc()) {
                $adminId = (int)$row['admin_id'];
                $notifyEmail = (int)$row['notify_email'] === 1;
                $notifyInApp = (int)$row['notify_in_app'] === 1;

                if ($notifyInApp) {
                    // Create in-app notification (pending until read)
                    if ($ins = $conn->prepare("INSERT INTO notifications (admin_id, event_id, channel, status) VALUES (?,?, 'in_app', 'pending')")) {
                        $ins->bind_param('ii', $adminId, $event_id);
                        $ins->execute();
                        $ins->close();
                    }
                }

                if ($notifyEmail) {
                    // Queue email notification as pending; a dispatcher can send and update to 'sent'.
                    if ($ins = $conn->prepare("INSERT INTO notifications (admin_id, event_id, channel, status) VALUES (?,?, 'email', 'pending')")) {
                        $ins->bind_param('ii', $adminId, $event_id);
                        $ins->execute();
                        $ins->close();
                    }
                }
            }
            $st->close();
        }
    }
}

if (!function_exists('send_email_notifications_for_event')) {
    function send_email_notifications_for_event(mysqli $conn, int $event_id): void {
        // Fetch event details
        $evt = null;
        if ($st = $conn->prepare("SELECT id, type, payload_json, created_at FROM events WHERE id=?")) {
            $st->bind_param('i', $event_id);
            $st->execute();
            $res = $st->get_result();
            $evt = $res->fetch_assoc();
            $st->close();
        }
        if (!$evt) return;

        // For each pending email notification on this event, send a basic mail
        $sql = "SELECT n.id, u.email, u.full_name
                FROM notifications n
                JOIN users u ON u.id = n.admin_id
                WHERE n.event_id = ? AND n.channel = 'email' AND n.status = 'pending'";
        if ($st = $conn->prepare($sql)) {
            $st->bind_param('i', $event_id);
            $st->execute();
            $res = $st->get_result();
            while ($row = $res->fetch_assoc()) {
                $notifId = (int)$row['id'];
                $email   = (string)$row['email'];
                $toName  = (string)($row['full_name'] ?? 'Admin');

                $subject = "Alert: " . $evt['type'];
                $payload = $evt['payload_json'] ?: '{}';
                $message = "Hello {$toName},\n\nAn event occurred: {$evt['type']}\nDetails: {$payload}\nTime: {$evt['created_at']}\n\n-- Indigenous Art Atlas";
                // Suppress errors; we still update status optimistically
                @mail($email, $subject, $message, "From: no-reply@example.com\r\n");

                if ($up = $conn->prepare("UPDATE notifications SET status='sent' WHERE id=?")) {
                    $up->bind_param('i', $notifId);
                    $up->execute();
                    $up->close();
                }
            }
            $st->close();
        }
    }
}

?>
