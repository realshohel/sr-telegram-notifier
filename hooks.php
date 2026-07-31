<?php
if (!defined('ABSPATH')) {
    exit;
}




/**
 * Add to Cart Notification
 */
add_action('woocommerce_add_to_cart', 'srtn_add_to_cart_notification', 10, 6);

function srtn_add_to_cart_notification($cart_item_key, $product_id, $quantity, $variation_id, $variation, $cart_item_data)
{
    // Notification OFF থাকলে কিছুই করবে না
    if (!get_option('srtn_enable_cart')) {
        return;
    }

    $product = wc_get_product($product_id);

    if (!$product) {
        return;
    }

    $message  = "🛒 <b>Product Added to Cart</b>\n\n";

    // Product Details
    $message .= "📦 Product: <b>" . $product->get_name() . "</b>\n";
    $message .= "🔢 Quantity: " . $quantity . "\n";

    // Price
    $message .= "💰 Price: " . $product->get_price() . "৳\n";

    // Time
    $message .= "🕒 Time: " . date_i18n('d M Y | h:i A') . "\n";

    // Footer
    $message .= "\n━━━━━━━━━━━━━━━━━━\n";
    $message .= "🤖 SR Telegram Notifier";

    srtn_send_telegram_message($message);
}





/**
 * New Order Notification
 */
add_action('woocommerce_checkout_order_processed', 'srtn_new_order_notification', 10, 1);

function srtn_new_order_notification($order_id)
{
    
    if (!get_option('srtn_enable_order')) {
    return;
}
    
    $order = wc_get_order($order_id);

    if (!$order) {
        return;
    }

    $message  = "📦 <b>New Order Received</b>\n\n";

    // Customer Details
    $message .= "🆔 Order ID: #" . $order->get_id() . "\n";
    $message .= "👤 Full Name: " . trim($order->get_billing_first_name() . " " . $order->get_billing_last_name()) . "\n";
    $message .= "📱 Phone: " . $order->get_billing_phone() . "\n";
    $message .= "📧 Email: " . $order->get_billing_email() . "\n";
    $message .= "📍 District: " . $order->get_billing_state() . "\n\n";

    // Product List
    $message .= "🛍 Product:\n";

    foreach ($order->get_items() as $item) {

        $message .= "• <b>" . $item->get_name() . "</b> × " . $item->get_quantity() . "\n";

    }

    // Product Links
    $message .= "\n🔗 Link:\n";

    foreach ($order->get_items() as $item) {

        $meta_data = $item->get_formatted_meta_data();

        foreach ($meta_data as $meta) {

            $value = wp_strip_all_tags($meta->value);

            if (filter_var($value, FILTER_VALIDATE_URL)) {

                $message .= $value . "\n";

            }

        }

    }

    // Order Summary
    $message .= "\n💰 Total: " . $order->get_total() . "৳\n";
    $message .= "💳 Payment: " . $order->get_payment_method_title() . "\n";
    $message .= "📊 Status: " . wc_get_order_status_name($order->get_status()) . "\n";
    $message .= "🕒 Time: " . date_i18n('d M Y | h:i A', strtotime($order->get_date_created())) . "\n";

    // Footer
    $message .= "\n━━━━━━━━━━━━━━━━━━\n";
    $message .= "🤖 SR Telegram Notifier";

    srtn_send_telegram_message($message);
}






/**
 * Payment Success Notification
 */
add_action('woocommerce_payment_complete', 'srtn_payment_success_notification');

function srtn_payment_success_notification($order_id)
{
    
    if (!get_option('srtn_enable_payment')) {
    return;
}
    
    $order = wc_get_order($order_id);

    if (!$order) {
        return;
    }

    $message  = "✅ <b>Payment Successful</b>\n\n";

    // Customer Details
    $message .= "🆔 Order ID: #" . $order->get_id() . "\n";
    $message .= "👤 Full Name: " . trim($order->get_billing_first_name() . " " . $order->get_billing_last_name()) . "\n";
    $message .= "📱 Phone: " . $order->get_billing_phone() . "\n";
    $message .= "📧 Email: " . $order->get_billing_email() . "\n";
    $message .= "📍 District: " . $order->get_billing_state() . "\n\n";

    // Product List
    $message .= "🛍 Product:\n";

    foreach ($order->get_items() as $item) {

        $message .= "• <b>" . $item->get_name() . "</b> × " . $item->get_quantity() . "\n";

    }

    // Product Links
    $message .= "\n🔗 Link:\n";

    foreach ($order->get_items() as $item) {

        $meta_data = $item->get_formatted_meta_data();

        foreach ($meta_data as $meta) {

            $value = wp_strip_all_tags($meta->value);

            if (filter_var($value, FILTER_VALIDATE_URL)) {

                $message .= $value . "\n";

            }

        }

    }

    // Order Summary
    $message .= "\n💰 Total: " . $order->get_total() . "৳\n";
    $message .= "💳 Payment: " . $order->get_payment_method_title() . "\n";
    $message .= "📊 Status: " . wc_get_order_status_name($order->get_status()) . "\n";
    $message .= "🕒 Time: " . date_i18n('d M Y | h:i A', strtotime($order->get_date_created())) . "\n";

    // Open Order Link
    $order_link = admin_url('post.php?post=' . $order->get_id() . '&action=edit');

    $message .= "\n<a href='" . esc_url($order_link) . "'>🔗 Open Order</a>\n";

    // Footer
    $message .= "\n━━━━━━━━━━━━━━━━━━\n";
    $message .= "🤖 SR Telegram Notifier";

    srtn_send_telegram_message($message);
}


