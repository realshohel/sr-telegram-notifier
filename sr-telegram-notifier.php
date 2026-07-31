<?php
/**
 * Plugin Name: SR Telegram Notifier
 * Plugin URI: https://shohelranaweb.com
 * Description: Lightweight Telegram notification plugin for WooCommerce. Supports Add to Cart, New Order, Payment Success, Open Order link, Test Notification and Notification ON/OFF controls.
 * Version: 1.1.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: Shohel Rana
 * Author URI: https://shohelranaweb.com
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: sr-telegram-notifier
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugin Constants
 */
define( 'SRTN_VERSION', '1.1.0' );
define( 'SRTN_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'SRTN_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'SRTN_PLUGIN_FILE', __FILE__ );

/**
 * Load Plugin Files
 */
require_once SRTN_PLUGIN_PATH . 'settings-page.php';
require_once SRTN_PLUGIN_PATH . 'telegram-api.php';
require_once SRTN_PLUGIN_PATH . 'hooks.php';