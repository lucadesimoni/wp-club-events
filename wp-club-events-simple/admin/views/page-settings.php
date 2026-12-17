<?php defined( 'ABSPATH' ) || exit; ?>
<div class="wrap ce-admin-wrap">
    <h1 class="ce-page-title">
        <span class="dashicons dashicons-admin-settings"></span>
        <?php esc_html_e( 'Settings', 'wp-club-events-simple' ); ?>
    </h1>

    <?php if ( isset( $_GET['saved'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only view parameter, nothing is changed. ?>
    <div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'wp-club-events-simple' ); ?></p></div>
    <?php endif; ?>

    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
        <input type="hidden" name="action" value="ce_save_settings">
        <?php wp_nonce_field( 'ce_save_settings' ); ?>

        <div class="ce-card">
            <div class="ce-card-header"><h2><?php esc_html_e( 'Events Page & Display', 'wp-club-events-simple' ); ?></h2></div>

            <div class="ce-form-row">
                <label for="ce_events_page"><?php esc_html_e( 'Events Page', 'wp-club-events-simple' ); ?></label>
                <?php
                wp_dropdown_pages( [
                    'name'              => 'ce_events_page',
                    'id'                => 'ce_events_page',
                    'selected'          => (int) get_option( 'ce_events_page', 0 ),
                    'show_option_none'  => esc_html__( '— Use built-in events archive —', 'wp-club-events-simple' ),
                    'option_none_value' => 0,
                    'class'             => 'regular-text',
                ] );
                ?>
                <p class="description">
                    <?php esc_html_e( 'Pick an existing page (e.g. your "Events" page that already lists all events with a shortcode). Event links and the "All Events" back-link will point here instead of the built-in /events archive.', 'wp-club-events-simple' ); ?>
                </p>
            </div>

            <div class="ce-form-row">
                <label class="ce-checkbox-label">
                    <input type="checkbox" name="ce_hide_archive" value="1"
                           <?php checked( get_option( 'ce_hide_archive', '0' ), '1' ); ?>>
                    <?php esc_html_e( 'Hide the built-in events archive', 'wp-club-events-simple' ); ?>
                </label>
                <p class="description">
                    <?php esc_html_e( 'Redirects the /events archive to the selected Events Page above, so there is only one events index. (Requires an Events Page to be selected.)', 'wp-club-events-simple' ); ?>
                </p>
            </div>

            <div class="ce-form-row">
                <label class="ce-checkbox-label">
                    <input type="checkbox" name="ce_hide_past_in_search" value="1"
                           <?php checked( get_option( 'ce_hide_past_in_search', '1' ), '1' ); ?>>
                    <?php esc_html_e( 'Hide past events in the search', 'wp-club-events-simple' ); ?>
                </label>
                <p class="description">
                    <?php esc_html_e( 'Events that are over no longer show up in the site search or the search dropdown. Their pages stay reachable through links.', 'wp-club-events-simple' ); ?>
                </p>
            </div>

            <?php if ( class_exists( 'CE_Astra_Compat' ) && CE_Astra_Compat::is_active() ) : ?>
            <div class="ce-form-row">
                <label class="ce-checkbox-label">
                    <input type="checkbox" name="ce_live_search_grouped" value="1"
                           <?php checked( get_option( 'ce_live_search_grouped', '1' ), '1' ); ?>>
                    <?php esc_html_e( 'Sort the Astra live search by type', 'wp-club-events-simple' ); ?>
                </label>
                <p class="description">
                    <?php esc_html_e( 'The search dropdown shows pages first, then events, then posts, at most 5 of each. Events show their date and group, posts their date. Upcoming events come before past ones.', 'wp-club-events-simple' ); ?>
                </p>
            </div>
            <?php endif; ?>
        </div>

        <div class="ce-card">
            <div class="ce-card-header"><h2><?php esc_html_e( 'ICS / Calendar Feed', 'wp-club-events-simple' ); ?></h2></div>

            <div class="ce-form-row">
                <label class="ce-checkbox-label">
                    <input type="checkbox" name="ce_ics_feed_enabled" value="1"
                           <?php checked( get_option( 'ce_ics_feed_enabled', '1' ), '1' ); ?>>
                    <?php esc_html_e( 'Enable public ICS feed', 'wp-club-events-simple' ); ?>
                </label>
                <p class="description">
                    <?php esc_html_e( 'Allows external calendar apps (Google Calendar, Apple Calendar, Outlook) to subscribe.', 'wp-club-events-simple' ); ?>
                </p>
            </div>

            <?php if ( get_option( 'ce_ics_feed_enabled', '1' ) === '1' ) : ?>
            <div class="ce-feed-urls">
                <div class="ce-feed-url-row">
                    <label><?php esc_html_e( 'All Events Feed URL', 'wp-club-events-simple' ); ?></label>
                    <div class="ce-copy-row">
                        <input type="text" readonly value="<?php echo esc_attr( CE_ICS_Export::get_feed_url() ); ?>" class="large-text">
                        <button type="button" class="button ce-copy-btn" data-target="events-ics">
                            <?php esc_html_e( 'Copy', 'wp-club-events-simple' ); ?>
                        </button>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <div class="ce-card">
            <div class="ce-card-header"><h2><?php esc_html_e( 'Email Subscriptions', 'wp-club-events-simple' ); ?></h2></div>

            <div class="ce-form-row">
                <label class="ce-checkbox-label">
                    <input type="checkbox" name="ce_subscription_enabled" value="1"
                           <?php checked( get_option( 'ce_subscription_enabled', '1' ), '1' ); ?>>
                    <?php esc_html_e( 'Enable event subscription system', 'wp-club-events-simple' ); ?>
                </label>
            </div>

            <div class="ce-form-row">
                <label class="ce-checkbox-label">
                    <input type="checkbox" name="ce_subscribe_on_event" value="1"
                           <?php checked( get_option( 'ce_subscribe_on_event', '1' ), '1' ); ?>>
                    <?php esc_html_e( 'Show the subscription form on every event page', 'wp-club-events-simple' ); ?>
                </label>
                <p class="description"><?php esc_html_e( 'Off: the form only appears where you place the block or [club_events_subscribe], e.g. on the events overview.', 'wp-club-events-simple' ); ?></p>
            </div>

            <div class="ce-form-row">
                <label class="ce-checkbox-label">
                    <input type="checkbox" name="ce_subscribe_plain_choices" value="1"
                           <?php checked( get_option( 'ce_subscribe_plain_choices', '0' ), '1' ); ?>>
                    <?php esc_html_e( 'Show the group and category choice as a plain list', 'wp-club-events-simple' ); ?>
                </label>
                <p class="description"><?php esc_html_e( 'Plain checkboxes without a frame around each choice, in even columns. Off: each choice is a rounded chip.', 'wp-club-events-simple' ); ?></p>
            </div>

            <div class="ce-form-row ce-form-half">
                <div>
                    <label for="ce_subscription_from_name"><?php esc_html_e( 'From Name', 'wp-club-events-simple' ); ?></label>
                    <input type="text" id="ce_subscription_from_name" name="ce_subscription_from_name" class="regular-text"
                           value="<?php echo esc_attr( get_option( 'ce_subscription_from_name', get_bloginfo( 'name' ) ) ); ?>">
                </div>
                <div>
                    <label for="ce_subscription_from_email"><?php esc_html_e( 'From Email', 'wp-club-events-simple' ); ?></label>
                    <input type="email" id="ce_subscription_from_email" name="ce_subscription_from_email" class="regular-text"
                           value="<?php echo esc_attr( get_option( 'ce_subscription_from_email', get_option( 'admin_email' ) ) ); ?>">
                </div>
            </div>

            <div class="ce-form-row">
                <p class="description">
                    <?php esc_html_e( 'Use the shortcode', 'wp-club-events-simple' ); ?>
                    <code>[club_events_subscribe]</code>
                    <?php esc_html_e( 'to add a subscription form to any page.', 'wp-club-events-simple' ); ?>
                </p>
            </div>
        </div>

        <div class="ce-card">
            <div class="ce-card-header"><h2><?php esc_html_e( 'Self-Service / Frontend Submission', 'wp-club-events-simple' ); ?></h2></div>

            <div class="ce-form-row">
                <label class="ce-checkbox-label">
                    <input type="checkbox" name="ce_self_service_enabled" value="1"
                           <?php checked( get_option( 'ce_self_service_enabled', '0' ), '1' ); ?>>
                    <?php esc_html_e( 'Enable frontend event submission', 'wp-club-events-simple' ); ?>
                </label>
                <p class="description">
                    <?php esc_html_e( 'Allows logged-in users to submit events from the frontend.', 'wp-club-events-simple' ); ?>
                </p>
            </div>

            <div class="ce-form-row ce-form-half">
                <div>
                    <label for="ce_self_service_role"><?php esc_html_e( 'Minimum Role to Submit', 'wp-club-events-simple' ); ?></label>
                    <select id="ce_self_service_role" name="ce_self_service_role" class="regular-text">
                        <?php
                        $roles = [
                            'subscriber'   => __( 'Subscriber', 'wp-club-events-simple' ),
                            'contributor'  => __( 'Contributor', 'wp-club-events-simple' ),
                            'author'       => __( 'Author', 'wp-club-events-simple' ),
                            'editor'       => __( 'Editor', 'wp-club-events-simple' ),
                            'administrator'=> __( 'Administrator', 'wp-club-events-simple' ),
                        ];
                        $current_role = get_option( 'ce_self_service_role', 'subscriber' );
                        foreach ( $roles as $val => $label ) {
                            printf(
                                '<option value="%s" %s>%s</option>',
                                esc_attr( $val ),
                                selected( $current_role, $val, false ),
                                esc_html( $label )
                            );
                        }
                        ?>
                    </select>
                </div>
                <div>
                    <label for="ce_self_service_auto_publish_role"><?php esc_html_e( 'Auto-Publish Role', 'wp-club-events-simple' ); ?></label>
                    <select id="ce_self_service_auto_publish_role" name="ce_self_service_auto_publish_role" class="regular-text">
                        <?php
                        $current_auto = get_option( 'ce_self_service_auto_publish_role', 'editor' );
                        foreach ( $roles as $val => $label ) {
                            printf(
                                '<option value="%s" %s>%s</option>',
                                esc_attr( $val ),
                                selected( $current_auto, $val, false ),
                                esc_html( $label )
                            );
                        }
                        ?>
                    </select>
                    <p class="description">
                        <?php esc_html_e( 'Users at or above this role will have events published immediately. Lower roles go to "Pending Review".', 'wp-club-events-simple' ); ?>
                    </p>
                </div>
            </div>

            <div class="ce-form-row">
                <p class="description">
                    <?php esc_html_e( 'Shortcodes:', 'wp-club-events-simple' ); ?>
                    <code>[club_events_submit]</code> — <?php esc_html_e( 'submission form', 'wp-club-events-simple' ); ?>,
                    <code>[club_events_my_events]</code> — <?php esc_html_e( 'user\'s event list', 'wp-club-events-simple' ); ?>
                </p>
            </div>
        </div>

        <div class="ce-card">
            <div class="ce-card-header"><h2><?php esc_html_e( 'Uninstall', 'wp-club-events-simple' ); ?></h2></div>
            <div class="ce-form-row">
                <label class="ce-checkbox-label">
                    <input type="checkbox" name="ce_delete_data_on_uninstall" value="1"
                           <?php checked( get_option( 'ce_delete_data_on_uninstall', '0' ), '1' ); ?>>
                    <?php esc_html_e( 'Delete all data when the plugin is deleted', 'wp-club-events-simple' ); ?>
                </label>
                <p class="description">
                    <?php esc_html_e( 'Off by default: events, subscribers and settings stay when the plugin is deleted, for example to reinstall it. Turn this on only to remove everything for good.', 'wp-club-events-simple' ); ?>
                </p>
            </div>
        </div>

        <p class="submit">
            <button type="submit" class="button button-primary button-large">
                <?php esc_html_e( 'Save Settings', 'wp-club-events-simple' ); ?>
            </button>
        </p>
    </form>
</div>
