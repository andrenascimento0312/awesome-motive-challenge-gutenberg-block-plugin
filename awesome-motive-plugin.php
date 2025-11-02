<?php
/**
 * Plugin Name: André Nascimento - Awesome Motive Challenge Plugin
 * Plugin URI: https://github.com/andrenascimento0312/awesome-motive-challenge-gutenberg-block-plugin
 * Description: API-based WordPress plugin that retrieves data from remote endpoint and displays it via Gutenberg block and admin page.
 * Version: 1.0.0
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Author: André Nascimento
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: awesome-motive-plugin
 * Domain Path: /languages
 *
 * @package AwesomeMotive\ChallengePlugin
 */

// Exit if accessed directly.
if (!defined('ABSPATH')) {
    exit;
}

// Plugin constants.
define('AWESOME_MOTIVE_PLUGIN_VERSION', '1.2.0');
define('AWESOME_MOTIVE_PLUGIN_FILE', __FILE__);
define('AWESOME_MOTIVE_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('AWESOME_MOTIVE_PLUGIN_URL', plugin_dir_url(__FILE__));
define('AWESOME_MOTIVE_PLUGIN_BASENAME', plugin_basename(__FILE__));

// Composer autoload.
if (file_exists(AWESOME_MOTIVE_PLUGIN_DIR . 'vendor/autoload.php')) {
    require_once AWESOME_MOTIVE_PLUGIN_DIR . 'vendor/autoload.php';
}

use AwesomeMotive\ChallengePlugin\Controller\AjaxController;
use AwesomeMotive\ChallengePlugin\Controller\AdminController;
use AwesomeMotive\ChallengePlugin\Controller\BlockController;
use AwesomeMotive\ChallengePlugin\CLI\RefreshCommand;

/**
 * Initialize the plugin.
 *
 * Simplified approach: Direct hook registration without unnecessary abstraction layers.
 *
 * @return void
 */
function awesome_motive_plugin_init(): void
{
    // Load text domain for translations.
    load_plugin_textdomain(
        'awesome-motive-plugin',
        false,
        dirname(AWESOME_MOTIVE_PLUGIN_BASENAME) . '/languages'
    );

    // AJAX Controller - Handle AJAX requests
    $ajax_controller = new AjaxController();
    add_action('wp_ajax_awesome_motive_get_data', [$ajax_controller, 'get_data']);
    add_action('wp_ajax_nopriv_awesome_motive_get_data', [$ajax_controller, 'get_data']);
    add_action('wp_ajax_awesome_motive_refresh_data', [$ajax_controller, 'refresh_data']);

    // Admin Controller - Admin pages and scripts
    $admin_controller = new AdminController();
    add_action('admin_menu', [$admin_controller, 'register_menu']);
    add_action('admin_enqueue_scripts', [$admin_controller, 'enqueue_scripts']);

    // Block Controller - Gutenberg block registration
    $block_controller = new BlockController();
    add_action('init', [$block_controller, 'register_block']);

    // WP-CLI Commands
    if (defined('WP_CLI') && WP_CLI) {
        WP_CLI::add_command('awesome-motive refresh-data', [RefreshCommand::class, 'refresh']);
    }
}

add_action('plugins_loaded', 'awesome_motive_plugin_init');

/**
 * Activation hook.
 *
 * @return void
 */
function awesome_motive_plugin_activate(): void
{
    // Set default options.
    if (false === get_option('awesome_motive_plugin_data_cache')) {
        add_option('awesome_motive_plugin_data_cache', '');
    }

    if (false === get_option('awesome_motive_plugin_cache_timestamp')) {
        add_option('awesome_motive_plugin_cache_timestamp', 0);
    }

    // Flush rewrite rules.
    flush_rewrite_rules();
}

register_activation_hook(__FILE__, 'awesome_motive_plugin_activate');

/**
 * Deactivation hook.
 *
 * @return void
 */
function awesome_motive_plugin_deactivate(): void
{
    // Flush rewrite rules.
    flush_rewrite_rules();
}

register_deactivation_hook(__FILE__, 'awesome_motive_plugin_deactivate');
