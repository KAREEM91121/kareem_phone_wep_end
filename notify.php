<?php
session_start();

// دوال إرسال النوتي فاي
function notify_success($message) {
    $_SESSION['notify'] = [
        'type' => 'success',
        'message' => $message
    ];
}

function notify_error($message) {
    $_SESSION['notify'] = [
        'type' => 'error',
        'message' => $message
    ];
}
?>
