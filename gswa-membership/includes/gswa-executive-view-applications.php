<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}


/*
 * =========================================================
 * EXECUTIVE APPLICATION SHORTCODES
 * =========================================================
 */

// Central view (Central and Donor membership types).

add_shortcode(
    'gswa_executive_page_central_view',
    'gswa_executive_view_applications'
);


// Upazila-specific shortcodes.

add_shortcode( 'gswa_executive_view_muksudpur', function() {
    return gswa_executive_view_applications( 'Muksudpur' );
} );

add_shortcode( 'gswa_executive_view_kashiani', function() {
    return gswa_executive_view_applications( 'Kashiani' );
} );

add_shortcode( 'gswa_executive_view_gopalganj_sadar', function() {
    return gswa_executive_view_applications( 'Gopalganj Sadar' );
} );

add_shortcode( 'gswa_executive_view_kotalipara', function() {
    return gswa_executive_view_applications( 'Kotalipara' );
} );

add_shortcode( 'gswa_executive_view_tungipara', function() {
    return gswa_executive_view_applications( 'Tungipara' );
} );


/*
 * =========================================================
 * SHARED APPLICATION VIEW FUNCTION
 * =========================================================
 */

function gswa_executive_view_applications( $upazila = '' ) {

    global $wpdb;

    $table_name = $wpdb->prefix . 'gswa_applications';


    /*
     * Membership classification.
     */

    $central_types = array(
        'Life Member(LM)-Central',
        'General Member(GM)-Central',
        'Donor'
    );


    $upazila_types = array(
        'Life Member(LM)-Upazila',
        'General Member(GM)-Upazila',
        'Volunteer Member(VM)'
    );


    /*
     * =====================================================
     * RETRIEVE APPLICATIONS
     * =====================================================
     */

    if ( ! empty( $upazila ) ) {

        // Upazila-specific applications only.

        $placeholders = implode(
            ', ',
            array_fill( 0, count( $upazila_types ), '%s' )
        );

        $query_args = array_merge(
            array( $upazila ),
            $upazila_types
        );

        $applications = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT application_id,
                        application_number,
                        member_type,
                        native_upazila,
                        applicant_full_name,
                        mobile_number,
                        application_status
                 FROM {$table_name}
                 WHERE native_upazila = %s
                   AND member_type IN ($placeholders)
                 ORDER BY application_id DESC",
                $query_args
            )
        );


    } else {

        // Central and Donor applications only.

        $placeholders = implode(
            ', ',
            array_fill( 0, count( $central_types ), '%s' )
        );

        $applications = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT application_id,
                        application_number,
                        member_type,
                        native_upazila,
                        applicant_full_name,
                        mobile_number,
                        application_status
                 FROM {$table_name}
                 WHERE member_type IN ($placeholders)
                 ORDER BY native_upazila DESC, application_id DESC",
                $central_types
            )
        );

    }


    /*
     * =====================================================
     * CHECK APPLICATION RECORDS
     * =====================================================
     */

    if ( empty( $applications ) ) {

        return '<p>No membership application was found.</p>';

    }


    /*
     * =====================================================
     * DISPLAY APPLICATIONS
     * =====================================================
     */

    ob_start();

    ?>

    <div class="gswa-application-status">

        <h3>
            Membership Application Status
            <?php echo $upazila ? ' - ' . esc_html( $upazila ) : ''; ?>
        </h3>


        <?php foreach ( $applications as $application ) : ?>

            <table>

                <tr>
                    <th>Application ID</th>
                    <td>
                        <?php echo esc_html( $application->application_number ); ?>
                    </td>
                </tr>


                <tr>
                    <th>Member Type</th>
                    <td>
                        <?php echo esc_html( $application->member_type ); ?>
                    </td>
                </tr>


                <tr>
                    <th>Native Upazila</th>
                    <td>
                        <?php echo esc_html( $application->native_upazila ); ?>
                    </td>
                </tr>


                <tr>
                    <th>Full Name</th>
                    <td>
                        <?php echo esc_html( $application->applicant_full_name ); ?>
                    </td>
                </tr>


                <tr>
                    <th>Mobile Number</th>
                    <td>
                        <?php echo esc_html( $application->mobile_number ); ?>
                    </td>
                </tr>


                <tr>
                    <th>Application Status</th>
                    <td>
                        <strong>
                            <?php echo esc_html( $application->application_status ); ?>
                        </strong>
                    </td>
                </tr>

            </table>


            <button type="button">
                View Details
            </button>


        <?php endforeach; ?>

    </div>

    <?php

    return ob_get_clean();

}