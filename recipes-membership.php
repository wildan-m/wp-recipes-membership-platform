<?php
/**
 * Plugin Name: Recipes Membership Platform
 * Description: Custom recipe CPT, Algolia search, BunnyCDN signed-URL media offload, and a subscriber dashboard for culinary education sites.
 * Version: 1.0.0
 * Requires PHP: 8.1
 * Author: Wildan
 * License: MIT
 */

if (!defined('ABSPATH')) {
    exit;
}

define('RMP_PLUGIN_FILE', __FILE__);
define('RMP_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('RMP_PLUGIN_URL', plugin_dir_url(__FILE__));
define('RMP_VERSION', '1.0.0');

require_once RMP_PLUGIN_DIR . 'includes/class-recipe-cpt.php';
require_once RMP_PLUGIN_DIR . 'includes/class-algolia-sync.php';
require_once RMP_PLUGIN_DIR . 'includes/class-membership-dashboard.php';
require_once RMP_PLUGIN_DIR . 'includes/class-bunnycdn-signed-urls.php';
require_once RMP_PLUGIN_DIR . 'includes/class-recipe-pdf.php';

add_action('plugins_loaded', function () {
    (new \RMP\Recipe_CPT())->register();
    (new \RMP\Algolia_Sync())->register();
    (new \RMP\Membership_Dashboard())->register();
    (new \RMP\BunnyCDN_Signed_URLs())->register();
    (new \RMP\Recipe_PDF())->register();
});

register_activation_hook(__FILE__, function () {
    (new \RMP\Recipe_CPT())->register();
    flush_rewrite_rules();
});

register_deactivation_hook(__FILE__, function () {
    flush_rewrite_rules();
});
