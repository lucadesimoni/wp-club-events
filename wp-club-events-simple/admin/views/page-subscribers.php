<?php defined( 'ABSPATH' ) || exit; ?>
<div class="wrap ce-admin-wrap">
    <h1 class="ce-page-title">
        <span class="dashicons dashicons-email-alt"></span>
        <?php esc_html_e( 'Subscribers', 'wp-club-events-simple' ); ?>
        <span class="ce-count-badge"><?php echo esc_html( $result['total'] ); ?></span>
    </h1>

    <div class="ce-card">
        <div class="ce-card-header">
            <h2><?php esc_html_e( 'Email Subscribers', 'wp-club-events-simple' ); ?></h2>
            <span class="ce-hint">
                <?php
                /* translators: %d: number of confirmed subscribers. */
                printf( esc_html__( '%d confirmed subscribers', 'wp-club-events-simple' ), (int) $result['total'] );
                ?>
            </span>
        </div>

        <?php if ( empty( $result['rows'] ) ) : ?>
        <div class="ce-empty-state ce-empty-state--centered">
            <span class="dashicons dashicons-email-alt ce-empty-icon"></span>
            <p><?php esc_html_e( 'No subscribers yet.', 'wp-club-events-simple' ); ?></p>
            <p class="ce-hint">
                <?php esc_html_e( 'Add the subscription form to a page with', 'wp-club-events-simple' ); ?>
                <code>[club_events_subscribe]</code>
            </p>
        </div>
        <?php else : ?>
        <table class="wp-list-table widefat fixed striped ce-table">
            <thead>
                <tr>
                    <th><?php esc_html_e( 'Email', 'wp-club-events-simple' ); ?></th>
                    <th><?php esc_html_e( 'Name', 'wp-club-events-simple' ); ?></th>
                    <th><?php esc_html_e( 'Status', 'wp-club-events-simple' ); ?></th>
                    <th><?php esc_html_e( 'Categories', 'wp-club-events-simple' ); ?></th>
                    <th><?php esc_html_e( 'Subscribed', 'wp-club-events-simple' ); ?></th>
                    <th><?php esc_html_e( 'Actions', 'wp-club-events-simple' ); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ( $result['rows'] as $sub ) : ?>
                <tr data-id="<?php echo esc_attr( $sub->id ); ?>">
                    <td><strong><?php echo esc_html( $sub->email ); ?></strong></td>
                    <td><?php echo esc_html( $sub->name ?: '—' ); ?></td>
                    <td>
                        <?php if ( $sub->confirmed ) : ?>
                        <span class="ce-badge ce-badge--green"><?php esc_html_e( 'Confirmed', 'wp-club-events-simple' ); ?></span>
                        <?php else : ?>
                        <span class="ce-badge ce-badge--yellow"><?php esc_html_e( 'Pending', 'wp-club-events-simple' ); ?></span>
                        <?php endif; ?>
                    </td>
                    <td><?php $ce_choice = implode( ', ', array_filter( [ $sub->categories, $sub->types ?? '' ] ) ); echo $ce_choice ? esc_html( str_replace( ',', ', ', $ce_choice ) ) : '<span class="ce-hint">' . esc_html__( 'All', 'wp-club-events-simple' ) . '</span>'; ?></td>
                    <td><?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $sub->created_at ) ) ); ?></td>
                    <td>
                        <button class="button button-small ce-delete-sub-btn" data-id="<?php echo esc_attr( $sub->id ); ?>">
                            <?php esc_html_e( 'Delete', 'wp-club-events-simple' ); ?>
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <?php if ( $result['total'] > 50 ) : ?>
        <div class="ce-pagination">
            <?php
            $total_pages = ceil( $result['total'] / 50 );
            for ( $i = 1; $i <= $total_pages; $i++ ) {
                $url = add_query_arg( [ 'page' => 'ce-subscribers', 'paged' => $i ], admin_url( 'admin.php' ) );
                printf(
                    '<a href="%s" class="button%s">%d</a> ',
                    esc_url( $url ),
                    $page === $i ? ' button-primary' : '',
                    (int) $i
                );
            }
            ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </div>

    <div class="ce-card">
        <div class="ce-card-header">
            <h2><?php esc_html_e( 'Subscription Form', 'wp-club-events-simple' ); ?></h2>
        </div>
        <p>
            <?php esc_html_e( 'Add the subscription form to any page or post using:', 'wp-club-events-simple' ); ?>
            <code>[club_events_subscribe]</code>
        </p>
        <p>
            <?php esc_html_e( 'Or place it in a template with PHP:', 'wp-club-events-simple' ); ?>
            <code>&lt;?php echo do_shortcode( \'[club_events_subscribe]\' ); ?&gt;</code>
        </p>
    </div>
</div>
