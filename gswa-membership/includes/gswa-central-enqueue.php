<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enqueue GSWA Membership frontend styles and scripts.
 */
function gswa_membership_enqueue_assets() {
    $plugin_url = plugin_dir_url( __DIR__ );

    // Signup page
    if ( is_page( 'sign-up-3' ) ) {
        // Ajax for email and mobile
        wp_enqueue_script(
            'gswa-signup-ajax',
            $plugin_url . 'assets/js/gswa-signup-ajax.js',
            array(),
            '1.0.2',
            true
        );

        // Adding css for gswa-signup page
        wp_enqueue_style(
            'gswa-signup-style',
            $plugin_url . 'assets/css/01-gswa-signup.css',
            array(),
            '1.0.0'
        );

        // Pass AJAX URL and nonce to JavaScript.
        wp_localize_script(
            'gswa-signup-ajax',
            'gswaAjax',
            array(
                'ajax_url' => admin_url( 'admin-ajax.php' ),
                'nonce'    => wp_create_nonce( 'gswa_ajax_nonce' ),
            )
        );

        // JavaScript file
        wp_enqueue_script(
            'gswa-signup',
            $plugin_url . 'assets/js/gswa-signup.js',
            array(),
            '1.0.1',
            true
        );
    }

    // Adding css for gswa-membership-form page
    wp_enqueue_style(
        'gswa-membership-application-style',
        $plugin_url . 'assets/css/03-gswa-mbr-application-form.css',
        array(),
        '1.0.0'
    );

    // CSS for GSWA Application Confirmation page.
    wp_enqueue_style(
        'gswa-application-confirmation-style',
        $plugin_url . 'assets/css/04-gswa-application-confirmation.css',
        array(),
        '1.0.0'
    );

    // Membership application page with js validation
    if ( is_page( 'member-application' ) ) {
        wp_enqueue_script(
            'gswa-application-validation',
            $plugin_url . 'assets/js/gswa-mbr-application-validation.js',
            array(),
            '1.0.0',
            true
        );

        // NID AJAX validation.
        wp_enqueue_script(
            'gswa-nid-ajax',
            $plugin_url . 'assets/js/gswa-nid-ajax.js',
            array(),
            '1.0.0',
            true
        );

        // Pass AJAX URL and nonce to NID JavaScript.
        wp_localize_script(
            'gswa-nid-ajax',
            'gswaNidAjax',
            array(
                'ajax_url' => admin_url( 'admin-ajax.php' ),
                'nonce'    => wp_create_nonce( 'gswa_ajax_nonce' ),
            )
        );
    }
}
add_action( 'wp_enqueue_scripts', 'gswa_membership_enqueue_assets' );

/**
 * Enqueue GSWA Membership Admin styles and scripts.
 */
function gswa_membership_admin_enqueue_assets( $hook_suffix ) {
    // Only load on admin.php?page=gswa-executive-accounts
     /*if ( strpos( $hook_suffix, 'gswa-executive-accounts' ) === false ) {
        return;
    }*/

    if ( 'gswa-membership_page_gswa-executive-accounts' !== $hook_suffix ) {
    return;
    // error_log( 'Current Admin Hook: ' . $hook_suffix );
}
    
     

    $plugin_url = plugin_dir_url( __DIR__ );

    wp_enqueue_script(
        'gswa-executive-validation',
        $plugin_url . 'assets/js/gswa-executive-account-mngment.js',
        array(),
        '1.0.1',
        true
    );
}
add_action( 'admin_enqueue_scripts', 'gswa_membership_admin_enqueue_assets' );
