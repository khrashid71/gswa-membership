<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Check Executive Dashboard viewing permission.
 */
function gswa_executive_can_view_jurisdiction( $target_jurisdiction ) {

    if ( ! is_user_logged_in() ) {
        return false;
    }

    $user_id = get_current_user_id();

    $position = get_user_meta( $user_id, 'executive_position', true );
    $jurisdiction = get_user_meta( $user_id, 'executive_jurisdiction', true );

    $valid_positions = array( 'P', 'M' );
    $valid_jurisdictions = array( '0', '1', '2', '3', '4', '5' );

    if (
        ! in_array( $position, $valid_positions, true ) ||
        ! in_array( (string) $jurisdiction, $valid_jurisdictions, true )
    ) {
        return false;
    }

    $target_jurisdiction = (string) $target_jurisdiction;

    if ( ! in_array( $target_jurisdiction, $valid_jurisdictions, true ) ) {
        return false;
    }

    // Central executives can view all six dashboards.
    if ( '0' === (string) $jurisdiction ) {
        return true;
    }

    // Upazila executives can view their own dashboard only.
    return (string) $jurisdiction === $target_jurisdiction;
}


/**
 * Check EC Report submission permission.
 */
function gswa_executive_can_submit_ec_report( $target_jurisdiction ) {

    if ( ! is_user_logged_in() ) {
        return false;
    }

    $user_id = get_current_user_id();

    $position = get_user_meta( $user_id, 'executive_position', true );
    $jurisdiction = (string) get_user_meta( $user_id, 'executive_jurisdiction', true );

    $valid_jurisdictions = array( '0', '1', '2', '3', '4', '5' );

    $target_jurisdiction = (string) $target_jurisdiction;

    if (
        'M' !== $position ||
        ! in_array( $jurisdiction, $valid_jurisdictions, true ) ||
        ! in_array( $target_jurisdiction, $valid_jurisdictions, true )
    ) {
        return false;
    }

    // MD can submit reports for their own jurisdiction only.
    return $jurisdiction === $target_jurisdiction;
}


/**
 * Check Application Approval permission.
 */
function gswa_executive_can_approve_application( $target_jurisdiction ) {

    if ( ! is_user_logged_in() ) {
        return false;
    }

    $user_id = get_current_user_id();

    $position = get_user_meta( $user_id, 'executive_position', true );
    $jurisdiction = (string) get_user_meta( $user_id, 'executive_jurisdiction', true );

    $valid_jurisdictions = array( '0', '1', '2', '3', '4', '5' );

    $target_jurisdiction = (string) $target_jurisdiction;

    if (
        'P' !== $position ||
        ! in_array( $jurisdiction, $valid_jurisdictions, true ) ||
        ! in_array( $target_jurisdiction, $valid_jurisdictions, true )
    ) {
        return false;
    }

    // President can approve applications in their own jurisdiction only.
    return $jurisdiction === $target_jurisdiction;
}