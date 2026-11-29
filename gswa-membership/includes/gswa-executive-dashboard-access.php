<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Protect GSWA Executive Dashboard pages.
 */

add_action(
    'template_redirect',
    'gswa_check_executive_dashboard_access'
);

function gswa_check_executive_dashboard_access() {

    /*
     * Dashboard slug and jurisdiction mapping.
     */

    $dashboard_pages = array(

        'central-executive-dashboard' => '0',

        'muksudpur-admin-panel'       => '1',

        'kashiani-admin-panel'        => '2',

        'gopalganj-sadar-admin-panel' => '3',

        'kotalipara-admin-panel'      => '4',

        'tungipara-admin-panel'       => '5',

    );

    /*
     * Check whether current page is a dashboard.
     */

    if ( ! is_page( array_keys( $dashboard_pages ) ) ) {
        return;
    }

    /*
     * Get current page slug.
     */

    $current_page = get_post_field(
        'post_name',
        get_queried_object_id()
    );

    $target_jurisdiction = $dashboard_pages[ $current_page ];

    /*
     * Allow WordPress administrators.
     */

    if ( current_user_can( 'manage_options' ) ) {
        return;
    }

    /*
     * Require executive login.
     */

    if ( ! is_user_logged_in() ) {

        wp_safe_redirect(
            home_url( '/executive-login/?gswa_executive_login=1' )
        );

        exit;
    }

    /*
     * Check executive dashboard permission.
     */

    if (
        ! gswa_executive_can_view_jurisdiction(
            $target_jurisdiction
        )
    ) {

        wp_die(
            'Sorry, you are not authorized to access this Executive Dashboard.',
            'Access Denied',
            array( 'response' => 403 )
        );

    }

}