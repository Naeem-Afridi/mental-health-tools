<?php
/**
 * Plugin Name: Mental Health Tools & BMI Calculator
 * Description: Shortcodes for PHQ-9, OCI-R, HAI-18, EPDS, IES-R and a styled BMI calculator.
 * Version: 1.1.0
 * Author: Naeem Afridi
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define('MHT_PLUGIN_URL', plugin_dir_url(__FILE__));
define('MHT_PLUGIN_PATH', plugin_dir_path(__FILE__));
require_once plugin_dir_path( __FILE__ ) . 'includes/bmi-calculator-v2.php';


require_once MHT_PLUGIN_PATH . 'includes/shortcodes.php';

require_once MHT_PLUGIN_PATH . 'includes/class-mht-admin.php';
new MHT_Admin();


add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('mht-style', MHT_PLUGIN_URL . 'assets/css/style.css', [], '1.1.0');
    wp_enqueue_script('mht-script', MHT_PLUGIN_URL . 'assets/js/script.js', [], '1.1.0', true);
});
