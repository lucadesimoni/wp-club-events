<?php defined( 'ABSPATH' ) || exit; ?>
<div class="wrap ce-admin-wrap">
    <h1 class="ce-page-title">
        <span class="dashicons dashicons-calendar-alt"></span>
        <?php esc_html_e( 'Club Events', 'wp-club-events-simple' ); ?>
    </h1>

    <div class="ce-dashboard-stats">
        <div class="ce-stat-card">
            <div class="ce-stat-icon ce-stat-icon--blue">
                <span class="dashicons dashicons-calendar-alt"></span>
            </div>
            <div class="ce-stat-body">
                <div class="ce-stat-value"><?php echo esc_html( $total_events ); ?></div>
                <div class="ce-stat-label"><?php esc_html_e( 'Published Events', 'wp-club-events-simple' ); ?></div>
            </div>
        </div>
        <div class="ce-stat-card">
            <div class="ce-stat-icon ce-stat-icon--green">
                <span class="dashicons dashicons-email-alt"></span>
            </div>
            <div class="ce-stat-body">
                <div class="ce-stat-value"><?php echo esc_html( $total_subs ); ?></div>
                <div class="ce-stat-label"><?php esc_html_e( 'Subscribers', 'wp-club-events-simple' ); ?></div>
            </div>
        </div>
        <div class="ce-stat-card">
            <div class="ce-stat-icon ce-stat-icon--purple">
                <span class="dashicons dashicons-google"></span>
            </div>
            <div class="ce-stat-body">
                <div class="ce-stat-value"><?php echo esc_html( $total_cals ); ?></div>
                <div class="ce-stat-label"><?php esc_html_e( 'Google Calendars', 'wp-club-events-simple' ); ?></div>
            </div>
        </div>
        <div class="ce-stat-card">
            <div class="ce-stat-icon ce-stat-icon--orange">
                <span class="dashicons dashicons-tag"></span>
            </div>
            <div class="ce-stat-body">
                <div class="ce-stat-value"><?php echo esc_html( $type_count ); ?></div>
                <div class="ce-stat-label"><?php esc_html_e( 'Event Types', 'wp-club-events-simple' ); ?></div>
            </div>
        </div>
    </div>

    <!-- ── Upcoming Events — switchable views ───────────────────── -->
    <div class="ce-card">
        <div class="ce-card-header">
            <h2><?php esc_html_e( 'Upcoming Events', 'wp-club-events-simple' ); ?>
                <span class="ce-count-badge"><?php echo esc_html( count( $upcoming ) ); ?></span>
            </h2>
            <div class="ce-view-toggle">
                <button class="ce-view-toggle-btn active" data-view="tiles" title="<?php esc_attr_e( 'Tiles', 'wp-club-events-simple' ); ?>">
                    <span class="dashicons dashicons-grid-view"></span>
                </button>
                <button class="ce-view-toggle-btn" data-view="table" title="<?php esc_attr_e( 'Table', 'wp-club-events-simple' ); ?>">
                    <span class="dashicons dashicons-list-view"></span>
                </button>
                <button class="ce-view-toggle-btn" data-view="timeline" title="<?php esc_attr_e( 'Timeline', 'wp-club-events-simple' ); ?>">
                    <span class="dashicons dashicons-editor-ul"></span>
                </button>
            </div>
        </div>

        <?php if ( empty( $upcoming ) ) : ?>
        <div class="ce-empty-state ce-empty-state--centered">
            <span class="dashicons dashicons-calendar-alt ce-empty-icon"></span>
            <p><?php esc_html_e( 'No upcoming events. Create your first event!', 'wp-club-events-simple' ); ?></p>
            <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=club_event' ) ); ?>" class="button button-primary">
                <?php esc_html_e( 'Add Event', 'wp-club-events-simple' ); ?>
            </a>
        </div>
        <?php else : ?>

        <!-- ── TILES VIEW ──────────────────────────────────────── -->
        <div class="ce-dash-view ce-dash-tiles" data-view="tiles">
            <div class="ce-tiles-grid">
                <?php foreach ( $upcoming as $ev_post ) :
                    $start    = get_post_meta( $ev_post->ID, '_ce_start_date', true );
                    $end      = get_post_meta( $ev_post->ID, '_ce_end_date', true );
                    $color    = get_post_meta( $ev_post->ID, '_ce_color', true ) ?: '#3b82f6';
                    $location = get_post_meta( $ev_post->ID, '_ce_location', true );
                    $all_day  = get_post_meta( $ev_post->ID, '_ce_all_day', true );
                    $source   = get_post_meta( $ev_post->ID, '_ce_source', true ) ?: 'manual';
                    $types    = wp_get_post_terms( $ev_post->ID, 'event_type', [ 'fields' => 'names' ] );
                    if ( is_wp_error( $types ) ) $types = [];
                ?>
                <div class="ce-tile" style="--tile-color:<?php echo esc_attr( $color ); ?>">
                    <div class="ce-tile-date">
                        <?php if ( $start ) : ?>
                        <span class="ce-tile-day"><?php echo esc_html( date_i18n( 'd', strtotime( $start ) ) ); ?></span>
                        <span class="ce-tile-month"><?php echo esc_html( date_i18n( 'M', strtotime( $start ) ) ); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="ce-tile-body">
                        <a href="<?php echo esc_url( get_edit_post_link( $ev_post->ID ) ); ?>" class="ce-tile-title">
                            <?php echo esc_html( $ev_post->post_title ); ?>
                        </a>
                        <?php if ( $start ) : ?>
                        <span class="ce-tile-meta">
                            <span class="dashicons dashicons-clock"></span>
                            <?php
                            if ( $all_day ) {
                                esc_html_e( 'All day', 'wp-club-events-simple' );
                            } else {
                                echo esc_html( date_i18n( get_option( 'time_format' ), strtotime( $start ) ) );
                                if ( $end ) {
                                    echo ' – ' . esc_html( date_i18n( get_option( 'time_format' ), strtotime( $end ) ) );
                                }
                            }
                            ?>
                        </span>
                        <?php endif; ?>
                        <?php if ( $location ) : ?>
                        <span class="ce-tile-meta">
                            <span class="dashicons dashicons-location"></span>
                            <?php echo esc_html( $location ); ?>
                        </span>
                        <?php endif; ?>
                        <?php if ( ! empty( $types ) ) : ?>
                        <div class="ce-tile-types">
                            <?php foreach ( array_slice( $types, 0, 2 ) as $type_name ) : ?>
                            <span class="ce-tile-type-badge"><?php echo esc_html( $type_name ); ?></span>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="ce-tile-source">
                        <?php if ( 'google' === $source ) : ?>
                        <span class="ce-tile-source-dot ce-tile-source--google" title="Google Calendar"></span>
                        <?php else : ?>
                        <span class="ce-tile-source-dot ce-tile-source--manual" title="Manual"></span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- ── TABLE VIEW ──────────────────────────────────────── -->
        <div class="ce-dash-view ce-dash-table" data-view="table" hidden>
            <table class="wp-list-table widefat fixed striped ce-table">
                <thead>
                    <tr>
                        <th class="ce-th-date"><?php esc_html_e( 'Date', 'wp-club-events-simple' ); ?></th>
                        <th><?php esc_html_e( 'Event', 'wp-club-events-simple' ); ?></th>
                        <th><?php esc_html_e( 'Time', 'wp-club-events-simple' ); ?></th>
                        <th><?php esc_html_e( 'Location', 'wp-club-events-simple' ); ?></th>
                        <th><?php esc_html_e( 'Type', 'wp-club-events-simple' ); ?></th>
                        <th><?php esc_html_e( 'Source', 'wp-club-events-simple' ); ?></th>
                        <th class="ce-th-actions"><?php esc_html_e( 'Actions', 'wp-club-events-simple' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $upcoming as $ev_post ) :
                        $start    = get_post_meta( $ev_post->ID, '_ce_start_date', true );
                        $end      = get_post_meta( $ev_post->ID, '_ce_end_date', true );
                        $color    = get_post_meta( $ev_post->ID, '_ce_color', true ) ?: '#3b82f6';
                        $location = get_post_meta( $ev_post->ID, '_ce_location', true );
                        $all_day  = get_post_meta( $ev_post->ID, '_ce_all_day', true );
                        $source   = get_post_meta( $ev_post->ID, '_ce_source', true ) ?: 'manual';
                        $types    = wp_get_post_terms( $ev_post->ID, 'event_type', [ 'fields' => 'names' ] );
                        if ( is_wp_error( $types ) ) $types = [];
                    ?>
                    <tr>
                        <td>
                            <span class="ce-color-swatch" style="background:<?php echo esc_attr( $color ); ?>"></span>
                            <?php echo $start ? esc_html( date_i18n( 'D, d M Y', strtotime( $start ) ) ) : '—'; ?>
                        </td>
                        <td>
                            <strong>
                                <a href="<?php echo esc_url( get_edit_post_link( $ev_post->ID ) ); ?>">
                                    <?php echo esc_html( $ev_post->post_title ); ?>
                                </a>
                            </strong>
                        </td>
                        <td>
                            <?php
                            if ( $all_day ) {
                                esc_html_e( 'All day', 'wp-club-events-simple' );
                            } elseif ( $start ) {
                                echo esc_html( date_i18n( get_option( 'time_format' ), strtotime( $start ) ) );
                                if ( $end ) {
                                    echo ' – ' . esc_html( date_i18n( get_option( 'time_format' ), strtotime( $end ) ) );
                                }
                            } else {
                                echo '—';
                            }
                            ?>
                        </td>
                        <td><?php echo esc_html( $location ?: '—' ); ?></td>
                        <td>
                            <?php if ( ! empty( $types ) ) : ?>
                                <?php foreach ( $types as $tn ) : ?>
                                <span class="ce-badge ce-badge--blue"><?php echo esc_html( $tn ); ?></span>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <span class="ce-hint">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ( 'google' === $source ) : ?>
                            <span class="ce-badge ce-badge--blue"><?php esc_html_e( 'Google', 'wp-club-events-simple' ); ?></span>
                            <?php else : ?>
                            <span class="ce-badge ce-badge--gray"><?php esc_html_e( 'Manual', 'wp-club-events-simple' ); ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="ce-row-actions">
                            <a href="<?php echo esc_url( get_edit_post_link( $ev_post->ID ) ); ?>" class="button button-small">
                                <?php esc_html_e( 'Edit', 'wp-club-events-simple' ); ?>
                            </a>
                            <a href="<?php echo esc_url( get_permalink( $ev_post->ID ) ); ?>" target="_blank" class="button button-small">
                                <?php esc_html_e( 'View', 'wp-club-events-simple' ); ?>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- ── TIMELINE VIEW ───────────────────────────────────── -->
        <div class="ce-dash-view ce-dash-timeline" data-view="timeline" hidden>
            <ul class="ce-upcoming-list">
                <?php foreach ( $upcoming as $ev_post ) :
                    $start    = get_post_meta( $ev_post->ID, '_ce_start_date', true );
                    $color    = get_post_meta( $ev_post->ID, '_ce_color', true ) ?: '#3b82f6';
                    $location = get_post_meta( $ev_post->ID, '_ce_location', true );
                ?>
                <li class="ce-upcoming-item" style="--ce-color:<?php echo esc_attr( $color ); ?>">
                    <div class="ce-upcoming-date">
                        <?php if ( $start ) : ?>
                        <span class="ce-upcoming-day"><?php echo esc_html( date_i18n( 'd', strtotime( $start ) ) ); ?></span>
                        <span class="ce-upcoming-mon"><?php echo esc_html( date_i18n( 'M', strtotime( $start ) ) ); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="ce-upcoming-info">
                        <a href="<?php echo esc_url( get_edit_post_link( $ev_post->ID ) ); ?>" class="ce-upcoming-title">
                            <?php echo esc_html( $ev_post->post_title ); ?>
                        </a>
                        <?php if ( $location ) : ?>
                        <span class="ce-upcoming-loc"><?php echo esc_html( $location ); ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="ce-upcoming-actions">
                        <a href="<?php echo esc_url( get_permalink( $ev_post->ID ) ); ?>" target="_blank" class="button button-small">
                            <?php esc_html_e( 'View', 'wp-club-events-simple' ); ?>
                        </a>
                    </div>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <div class="ce-card-footer-link">
            <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=club_event' ) ); ?>">
                <?php esc_html_e( 'View all events', 'wp-club-events-simple' ); ?> →
            </a>
        </div>
        <?php endif; ?>
    </div>

    <!-- ── Quick Actions + Shortcodes side-by-side ──────────── -->
    <div class="ce-dashboard-grid">
        <div class="ce-card">
            <div class="ce-card-header">
                <h2><?php esc_html_e( 'Quick Actions', 'wp-club-events-simple' ); ?></h2>
            </div>
            <div class="ce-quick-actions">
                <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=club_event' ) ); ?>" class="ce-quick-btn">
                    <span class="dashicons dashicons-plus-alt"></span>
                    <?php esc_html_e( 'New Event', 'wp-club-events-simple' ); ?>
                </a>
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=ce-calendars' ) ); ?>" class="ce-quick-btn">
                    <span class="dashicons dashicons-google"></span>
                    <?php esc_html_e( 'Manage Calendars', 'wp-club-events-simple' ); ?>
                </a>
                <button class="ce-quick-btn" id="ce-sync-btn">
                    <span class="dashicons dashicons-update"></span>
                    <?php esc_html_e( 'Sync Now', 'wp-club-events-simple' ); ?>
                </button>
                <a href="<?php echo esc_url( home_url( '/events.ics' ) ); ?>" target="_blank" class="ce-quick-btn">
                    <span class="dashicons dashicons-download"></span>
                    <?php esc_html_e( 'ICS Feed', 'wp-club-events-simple' ); ?>
                </a>
                <a href="<?php echo esc_url( CE_CPT::archive_url() ); ?>" target="_blank" class="ce-quick-btn">
                    <span class="dashicons dashicons-visibility"></span>
                    <?php esc_html_e( 'View Events Page', 'wp-club-events-simple' ); ?>
                </a>
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=ce-settings' ) ); ?>" class="ce-quick-btn">
                    <span class="dashicons dashicons-admin-settings"></span>
                    <?php esc_html_e( 'Settings', 'wp-club-events-simple' ); ?>
                </a>
            </div>
            <div id="ce-sync-result" class="ce-sync-result" hidden></div>
        </div>

        <div class="ce-card ce-shortcodes-card">
            <div class="ce-card-header">
                <h2><?php esc_html_e( 'Shortcodes & Blocks', 'wp-club-events-simple' ); ?></h2>
            </div>
            <div class="ce-shortcode-list">
                <div class="ce-shortcode-item-compact">
                    <code>[club_events_timeline]</code>
                    <span><?php esc_html_e( 'Vertical timeline with month groups', 'wp-club-events-simple' ); ?></span>
                </div>
                <div class="ce-shortcode-item-compact">
                    <code>[club_events_overview]</code>
                    <span><?php esc_html_e( 'Monthly calendar grid + event list', 'wp-club-events-simple' ); ?></span>
                </div>
                <div class="ce-shortcode-item-compact">
                    <code>[club_events_cards]</code>
                    <span><?php esc_html_e( 'Responsive card grid', 'wp-club-events-simple' ); ?></span>
                </div>
                <div class="ce-shortcode-item-compact">
                    <code>[club_events]</code>
                    <span><?php esc_html_e( 'Full events hub: search + view switch + subscribe', 'wp-club-events-simple' ); ?></span>
                </div>
                <div class="ce-shortcode-item-compact">
                    <code>[club_events_tiles]</code>
                    <span><?php esc_html_e( 'Tiles preview, filterable by type', 'wp-club-events-simple' ); ?></span>
                </div>
                <div class="ce-shortcode-item-compact">
                    <code>[club_events_share]</code>
                    <span><?php esc_html_e( 'Share buttons (WhatsApp, FB, mail, copy)', 'wp-club-events-simple' ); ?></span>
                </div>
                <div class="ce-shortcode-item-compact">
                    <code>[club_events_yearly]</code>
                    <span><?php esc_html_e( 'Full-year agenda by month', 'wp-club-events-simple' ); ?></span>
                </div>
                <div class="ce-shortcode-item-compact">
                    <code>[club_events_list]</code>
                    <span><?php esc_html_e( 'Compact list for sidebars', 'wp-club-events-simple' ); ?></span>
                </div>
                <div class="ce-shortcode-item-compact">
                    <code>[club_events_subscribe]</code>
                    <span><?php esc_html_e( 'Email subscription form', 'wp-club-events-simple' ); ?></span>
                </div>
                <div class="ce-shortcode-item-compact">
                    <code>[club_events_submit]</code>
                    <span><?php esc_html_e( 'Frontend event submission', 'wp-club-events-simple' ); ?></span>
                </div>
                <div class="ce-shortcode-item-compact">
                    <code>[club_events_my_events]</code>
                    <span><?php esc_html_e( 'User event dashboard', 'wp-club-events-simple' ); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>
