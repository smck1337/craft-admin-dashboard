<?php
/**
 * Plugin Name: SleekAdmin
 * Plugin URI:  https://example.com/sleekadmin
 * Description: Replaces the default WordPress dashboard with a modern Tailwind CSS experience.
 * Version:     1.0.0
 * Author:      Me
 * Author URI:  https://example.com
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: sleek-admin
 * Domain Path: /languages
 */

define( 'SLEEK_ADMIN_VERSION', '1.0.0' );
define( 'SLEEK_ADMIN_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SLEEK_ADMIN_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

// Load the main plugin class.
require_once SLEEK_ADMIN_PLUGIN_DIR . 'includes/class-sleek-admin.php';

// Initialize the plugin.
add_action( 'plugins_loaded', array( 'SleekAdmin', 'init' ) );
