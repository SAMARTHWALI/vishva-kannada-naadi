<?php
// includes/push_notification.php

function sendFCMNotification($title, $body, $articleId) {
    // TODO: Replace with your actual Firebase Cloud Messaging Legacy Server Key
    $serverKey = 'YOUR_FCM_SERVER_KEY_HERE';
    $url = 'https://fcm.googleapis.com/fcm/send';

    $notification = [
        'title' => 'New Article: ' . $title,
        'body' => substr(strip_tags($body), 0, 100) . '...',
        'sound' => 'default'
    ];

    $dataPayload = [
        'articleId' => $articleId
    ];

    $fields = [
        'to' => '/topics/all_users', // Devices should subscribe to this topic
        'notification' => $notification,
        'data' => $dataPayload
    ];

    $headers = [
        'Authorization: key=' . $serverKey,
        'Content-Type: application/json'
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));

    $result = curl_exec($ch);
    curl_close($ch);

    return $result;
}
?>
