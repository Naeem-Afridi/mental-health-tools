<?php

if(!defined('ABSPATH')) exit;

class MHT_Admin{
    public function __construct(){
        add_action('admin_menu', array($this, 'add_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action( 'wp_head', array( $this, 'output_colors' ) );
          // Replace old reset logic with a proper handler
    add_action('admin_post_mht_reset_colors', array($this, 'handle_reset_colors'));

    add_action('admin_notices', array($this, 'show_admin_notices'));
 // Hook for admin CSS/JS
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));


        
    }

public function add_menu(){
    add_menu_page(
        'Mental Health Tools',
        'Mental Health Tools',
        'manage_options',
        'mht-tools',
        array($this, 'render_admin_page'),
        'dashicons-heart',
        25
    );
}

public function render_admin_page(){
    ?>
    <div class="mht-wrap">
        <h1>Mental Health Tools</h1>
        <h2>Available Shortcodes</h2>
            <ul>
                <li><span class="mht-admin-label">BMI Calculator: </span><code>[bmi_calculator_v2]</code></li>
                <li><span class="mht-admin-label">Patient Health Questionnaire (PHQ-9)</span><code>[phq9_form]</code></li>
                <li><span class="mht-admin-label">GAD-7 Anxiety Test</span><code>[mht_gad7]</code></li>
                <li><span class="mht-admin-label">Pregnancy Due Date Calculator</span><code>[mht_due_date]</code></li>
                <li><span class="mht-admin-label">Pregnancy Due Date Calculator (by Ultrasound)</span><code>[pregnancy_due_date_scan]</code></li>
                <li><span class="mht-admin-label">Obsessive Compulsive Inventory - Revised (OCI-R)</span><code>[oci_form]</code></li>
                <li><span class="mht-admin-label">Health Anxiety Inventory (HAI-18)</span><code>[hai18_form]</code></li>
                <li><span class="mht-admin-label">Edinburgh Postnatal Depression Scale (EPDS)</span><code>[epds_form]</code></li>
                <li><span class="mht-admin-label">Impact of Event Scale – Revised (IES-R)</span><code>[iesr_form]</code></li>
               

            </ul>

            <hr>

            <h2>Customize Colors</h2>
            <!-- Save Colors Form -->
        <form method="post" action="options.php">
            <?php
            settings_fields('mht_settings_group');
            do_settings_sections('mht-tools');
            submit_button('Save Changes');
            ?>
        </form>

        <!-- Reset Colors Form -->
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <?php wp_nonce_field('mht_reset_colors_action', 'mht_reset_colors_nonce'); ?>
            <input type="hidden" name="action" value="mht_reset_colors">
            <?php submit_button('Reset Colors', 'secondary'); ?>
        </form>
            
    </div>
    <?php

}

public function register_settings() {
    // Section first
    add_settings_section(
        'mht_colors_section',
        'Color Settings',
        null,
        'mht-tools'
    );

    // Define all your CSS variables with default values
    $mht_colors = array(
    'mht_bg'      => '#f7f7fa',
    'mht_card'    => '#ffffff',
    'mht_border'  => '#e6e6ef',
    'mht_primary' => '#2c2f66',
    'mht_text'    => '#1f2330',
    'mht_muted'   => '#6b7280',
);


    foreach ( $mht_colors as $key => $default ) {
        register_setting( 'mht_settings_group', $key );

        add_settings_field(
            $key,
            ucfirst( str_replace( '_', ' ', $key ) ),
            array( $this, 'color_field_callback' ),
            'mht-tools',
            'mht_colors_section',
            array(
                'label_for' => $key,
                'default'   => $default
            )
        );
    }
}

public function color_field_callback( $args ) {
    $value = get_option( $args['label_for'], $args['default'] );
    echo '<input type="color" id="' . esc_attr( $args['label_for'] ) . '" 
           name="' . esc_attr( $args['label_for'] ) . '" 
           value="' . esc_attr( $value ) . '">';
}

public function output_colors() {
    // Define same defaults (to fall back if option not set)
    $mht_colors = array(
        'mht_bg'      => '#f7f7fa',
        'mht_card'    => '#ffffff',
        'mht_border'  => '#e6e6ef',
        'mht_primary' => '#2c2f66',
        'mht_text'    => '#1f2330',
        'mht_muted'   => '#6b7280',
    );

    echo '<style>:root {';
    foreach ( $mht_colors as $key => $default ) {
        $value = get_option( $key, $default );
        echo '--' . esc_attr( str_replace('_', '-', $key) ) . ':' . esc_attr( $value ) . ';';
    }
    echo '}</style>';
}
public function handle_reset_colors() {
    if (!current_user_can('manage_options')) {
        wp_die('Unauthorized');
    }

    check_admin_referer('mht_reset_colors_action', 'mht_reset_colors_nonce');

    // Defaults
    $mht_colors = array(
        'mht_bg'      => '#f7f7fa',
        'mht_card'    => '#ffffff',
        'mht_border'  => '#e6e6ef',
        'mht_primary' => '#2c2f66',
        'mht_text'    => '#1f2330',
        'mht_muted'   => '#6b7280',
    );

    // Reset options
    foreach ($mht_colors as $key => $default) {
        delete_option($key);
    }

    // ✅ Redirect back to settings page with notice
    wp_safe_redirect(
        add_query_arg(
            'mht_reset',
            '1',
            admin_url('admin.php?page=mht-tools')
        )
    );
    exit;
}


public function show_admin_notices() {
    if (isset($_GET['mht_reset']) && $_GET['mht_reset'] == '1') {
        echo '<div class="notice notice-success is-dismissible"><p>Colors reset to default.</p></div>';
    }

    if (isset($_GET['settings-updated']) && $_GET['settings-updated']) {
        echo '<div class="notice notice-success is-dismissible"><p>Settings saved.</p></div>';
    }
}
// public function reset_notice() {
//     if ( isset( $_GET['mht_reset'] ) && $_GET['mht_reset'] === 'true' ) {
//         echo '<div class="notice notice-success is-dismissible">
//                  <p>Colors have been reset to default.</p>
//               </div>';
//     }
// }

 public function enqueue_admin_assets($hook) {
        // Only load CSS on your plugin’s settings page
        if ($hook !== 'toplevel_page_mht-tools') {
            return;
        }

        wp_enqueue_style(
            'mht-admin-styles',
            plugin_dir_url(__FILE__) . '../assets/css/admin.css',
            array(),
            '1.0.0'
        );
    }


}

