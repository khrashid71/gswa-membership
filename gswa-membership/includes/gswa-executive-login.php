<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/*
 * Process Executive Login In form.
 */

add_shortcode( 'gswa_executive_login', 'gswa_executive_login_form' );



function gswa_executive_login_form() {

    ob_start();

    /*
     * Default:
     * Normal visitor → login field remains blank.
     */
    $executive_login_identifier = '';

    
    
    if (
        isset( $_GET['gswa_executive_login'] ) &&
        '1' === $_GET['gswa_executive_login']
    ) {

        echo '<p class="gswa-executive-success">';
        echo ' Please login in to Executive Dashboard';
        echo '</p>';
    }


    /*
     * Process Executive Login In form.
     */
    
/*
 * Process Executive Login Form.
 */
if ( 'POST' === $_SERVER['REQUEST_METHOD'] ) {

    /*
     * Verify nonce.
     */
    if (
        ! isset( $_POST['gswa_executive_login_nonce'] ) ||
        ! wp_verify_nonce(
            sanitize_text_field(
                wp_unslash( $_POST['gswa_executive_login_nonce'] )
            ),
            'gswa_executive_login_action'
        )
    ) {
        wp_die(
            'Security verification failed. Please refresh the page and try again.'
        );
    }

    /*
     * Get submitted username.
     */
    $executive_login_identifier = sanitize_user(
        wp_unslash( $_POST['gswa_executive_login'] ?? '' )
    );

    /*
     * Get submitted password.
     */
    $password = isset( $_POST['gswa_executive_password'] )
        ? wp_unslash( $_POST['gswa_executive_password'] )
        : '';

    /*
     * Validate required fields.
     */
    if ( empty( $executive_login_identifier ) || '' === $password ) {

        echo '<p class="gswa-error">';
        echo 'Please enter your username and password.';
        echo '</p>';

    } else {

        /*
         * Find WordPress user by username.
         */
        $user = get_user_by(
            'login',
            $executive_login_identifier
        );

        if ( ! $user ) {

            echo '<p class="gswa-error">';
            echo 'Invalid username or password. Please try again.';
            echo '</p>';

        } else {

            /*
             * Verify GSWA executive account.
             */
            $position = get_user_meta(
                $user->ID,
                'executive_position',
                true
            );

            $jurisdiction = get_user_meta(
                $user->ID,
                'executive_jurisdiction',
                true
            );

            $valid_positions = array( 'P', 'M' );

            $valid_jurisdictions = array(
                '0', '1', '2', '3', '4', '5'
            );

            if (
                ! in_array( $position, $valid_positions, true ) ||
                ! in_array( (string) $jurisdiction, $valid_jurisdictions, true )
            ) {

                echo '<p class="gswa-error">';
                echo 'This account is not authorized for executive login.';
                echo '</p>';

            } else {

                /*
                 * Authenticate executive.
                 */
                $authenticated_user = wp_signon(
                    array(
                        'user_login'    => $user->user_login,
                        'user_password' => $password,
                        'remember'      => false,
                    ),
                    is_ssl()
                );

                /*
                 * Check authentication result.
                 */
                if ( is_wp_error( $authenticated_user ) ) {

                    echo '<p class="gswa-error">';
                    echo 'Invalid username or password. Please try again.';
                    echo '</p>';

                } else {



                    /*
                     * Redirect to Executive Dashboard.
                     */
                    /*
            * Redirect Executive Based on Jurisdiction.
            */

            // Central / District - dashboard
            if ( '0' === (string) $jurisdiction ) {

                wp_safe_redirect(
                    home_url( '/central-executive-dashboard/' )
                );

                exit;
            }

            // Muksudpur
            elseif ( '1' === (string) $jurisdiction ) {

                wp_safe_redirect(
                    home_url( '/muksudpur-admin-panel/' )
                );

                exit;
            }

            // Kashiani
            elseif ( '2' === (string) $jurisdiction ) {

                wp_safe_redirect(
                    home_url( '/kashiani-admin-panel/' )
                );

                exit;
            }

            // Gopalganj sadar
            elseif ( '3' === (string) $jurisdiction ) {

                wp_safe_redirect(
                    home_url( '/gopalganj-sadar-admin-panel/' )
                );

                exit;
            }

            // Kotalipara
            elseif ( '4' === (string) $jurisdiction ) {

                wp_safe_redirect(
                    home_url( '/kotalipara-admin-panel/' )
                );

                exit;
            }

            // Tungipara
            elseif ( '5' === (string) $jurisdiction ) {

                wp_safe_redirect(
                    home_url( '/tungipara-admin-panel/' )
                );

                exit;
            }else{

                   echo 'Invalid entry';
            }
                            



                }
            }
        }
    }
}
           

   
       

        
    ?>

    <div class="gswa-executive-login">

        <h3>GSWA Executive Dashboard</h3>

        <form method="post" action="">

            <?php
            wp_nonce_field(
                'gswa_executive_login_action',
                'gswa_executive_login_nonce'
            );
            ?>

            <p>
                <label for="gswa_executive_login">
                   Username
                </label><br>

                <input
                    type="text"
                    id="gswa_executive_login"
                    name="gswa_executive_login"
                    value="<?php echo esc_attr( $executive_login_identifier ?? '' ); ?>"
                    autocomplete="username"
                    required
                >
            </p>


            <p>
                <label for="gswa_executive_password">
                    Password
                </label><br>

                <input
                    type="password"
                    id="gswa_executive_password"
                    name="gswa_executive_password"
                    autocomplete="current-password"
                    required
                >
            </p>


            <p>
                <a
                    href="<?php echo esc_url( home_url( '/change-password/' ) ); ?>"
                    id="forget-password"
                >
                    Forgot Password?
                </a>
            </p>


            <p>
                <button type="submit">
                    Login
                </button>
            </p>

        </form>

    </div>

    <?php

    return ob_get_clean();
}