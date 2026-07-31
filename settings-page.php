<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Admin Menu
 */
add_action('admin_menu', 'srtn_admin_menu');

function srtn_admin_menu() {

    add_menu_page(
        'SR Telegram Notifier',
        'SR Telegram',
        'manage_options',
        'sr-telegram-notifier',
        'srtn_settings_page',
        'dashicons-format-chat',
        56
    );

}

/**
 * Register Settings
 */
add_action('admin_init', 'srtn_register_settings');

function srtn_register_settings() {

    register_setting('srtn_settings_group', 'srtn_bot_token');
    register_setting('srtn_settings_group', 'srtn_chat_id');
    
    register_setting('srtn_settings_group', 'srtn_enable_cart');
    register_setting('srtn_settings_group', 'srtn_enable_order');
    register_setting('srtn_settings_group', 'srtn_enable_payment');

}

/**
 * Settings Page
 */
function srtn_settings_page() {
?>

<div class="wrap">

    <h1>SR Telegram Notifier</h1>

    <form method="post" action="options.php">

        <?php
        settings_fields('srtn_settings_group');
        do_settings_sections('srtn_settings_group');
        ?>

        <table class="form-table">

            <tr>
                <th>Bot Token</th>
                <td>
                    <input
                        type="text"
                        name="srtn_bot_token"
                        value="<?php echo esc_attr(get_option('srtn_bot_token')); ?>"
                        class="regular-text">
                </td>
            </tr>

            <tr>
                <th>Chat ID</th>
                <td>
                    <input
                        type="text"
                        name="srtn_chat_id"
                        value="<?php echo esc_attr(get_option('srtn_chat_id')); ?>"
                        class="regular-text">
                </td>
            </tr>
            
            
            <tr>
    <th>Add to Cart</th>
    <td>
        <label>
            <input type="checkbox"
                   name="srtn_enable_cart"
                   value="1"
                   <?php checked(get_option('srtn_enable_cart'), 1); ?>>
            Enable Add to Cart Notification
        </label>
    </td>
</tr>

<tr>
    <th>New Order</th>
    <td>
        <label>
            <input type="checkbox"
                   name="srtn_enable_order"
                   value="1"
                   <?php checked(get_option('srtn_enable_order'), 1); ?>>
            Enable New Order Notification
        </label>
    </td>
</tr>

<tr>
    <th>Payment Success</th>
    <td>
        <label>
            <input type="checkbox"
                   name="srtn_enable_payment"
                   value="1"
                   <?php checked(get_option('srtn_enable_payment'), 1); ?>>
            Enable Payment Success Notification
        </label>
    </td>
</tr>
            

        </table>
        
        
        
        <hr>

<p>
    <a href="<?php echo admin_url('admin.php?page=sr-telegram-notifier&srtn_test=1'); ?>"
       class="button button-secondary">
        🧪 Send Test Notification
    </a>
</p>
        
        

        <?php submit_button('Save Settings'); ?>

    </form>

</div>

<?php
}