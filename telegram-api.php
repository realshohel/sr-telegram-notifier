<?php
if (!defined('ABSPATH')) {
    exit;
}

function srtn_send_telegram_message($message) {

    $bot_token = get_option('srtn_bot_token');
    $chat_id   = get_option('srtn_chat_id');

    if (empty($bot_token) || empty($chat_id)) {
        return false;
    }

    $url = "https://api.telegram.org/bot{$bot_token}/sendMessage";

    $body = array(
        'chat_id' => $chat_id,
        'text'    => $message,
        'parse_mode' => 'HTML'
    );

    $response = wp_remote_post($url, array(
        'body'    => $body,
        'timeout' => 20
    ));

    return $response;
}



/**
 * Send Test Notification
 */
add_action('admin_init', 'srtn_send_test_notification');

function srtn_send_test_notification()
{
    if (!isset($_GET['page']) || $_GET['page'] !== 'sr-telegram-notifier') {
        return;
    }

    if (!isset($_GET['srtn_test'])) {
        return;
    }

    $message  = "🧪 <b>Test Notification</b>\n\n";
    $message .= "✅ SR Telegram Notifier is working correctly.\n\n";
    $message .= "📡 Connection: Successful\n";
    $message .= "🕒 Time: " . date_i18n('d M Y | h:i A');
    $message .= "\n\n━━━━━━━━━━━━━━━━━━\n";
    $message .= "🤖 SR Telegram Notifier";

    srtn_send_telegram_message($message);

    wp_redirect(admin_url('admin.php?page=sr-telegram-notifier&test=success'));
    exit;
}