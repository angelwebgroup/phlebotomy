<?php
/**
 * Notifications Custom Post Type, Banner Settings Metabox (With Live Preview)
 * & Frontend Top Slider Bar with Fixed / Evergreen Rolling Countdown Timers.
 *
 * Matches the approved dark topbar design with glowing lightning pill badge,
 * gold underlined highlight, and clock countdown pill (no currency switcher).
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

/* ==========================================================================
 * 1. CUSTOM POST TYPE: mc_notification
 * ========================================================================== */

function mc_register_notification_cpt() {
	register_post_type(
		'mc_notification',
		array(
			'labels'             => array(
				'name'               => __( 'Notifications', 'maxis-clinic' ),
				'singular_name'      => __( 'Notification', 'maxis-clinic' ),
				'menu_name'          => __( 'Notifications', 'maxis-clinic' ),
				'add_new'            => __( 'Add New', 'maxis-clinic' ),
				'add_new_item'       => __( 'Add New Notification', 'maxis-clinic' ),
				'edit_item'          => __( 'Edit Notification', 'maxis-clinic' ),
				'all_items'          => __( 'All Notifications', 'maxis-clinic' ),
				'search_items'       => __( 'Search Notifications', 'maxis-clinic' ),
				'not_found'          => __( 'No notifications found.', 'maxis-clinic' ),
			),
			'public'             => false,
			'publicly_queryable' => false,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_nav_menus'  => false,
			'show_in_rest'       => false,
			'has_archive'        => false,
			'hierarchical'       => false,
			'menu_position'      => 27,
			'menu_icon'          => 'dashicons-megaphone',
			'supports'           => array( 'title', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'mc_register_notification_cpt', 0 );

/* ==========================================================================
 * 2. METABOX: Notification Banner Settings (Exact Approved Admin UI + Preview)
 * ========================================================================== */

function mc_register_notification_metabox() {
	add_meta_box(
		'mc_notification_details',
		__( 'Notification Banner Settings', 'maxis-clinic' ),
		'mc_render_notification_metabox',
		'mc_notification',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'mc_register_notification_metabox' );

/**
 * Render Notification Banner Settings metabox with live banner preview.
 *
 * @param WP_Post $post Current notification post.
 */
function mc_render_notification_metabox( $post ) {
	wp_nonce_field( 'mc_save_notification_meta', 'mc_notification_nonce' );

	$active_meta   = get_post_meta( $post->ID, '_mc_notif_active', true );
	$is_active     = ( '' === $active_meta ) ? '1' : (string) $active_meta;
	$badge         = (string) get_post_meta( $post->ID, '_mc_notif_badge', true );
	$badge_style   = (string) get_post_meta( $post->ID, '_mc_notif_badge_style', true );
	if ( ! in_array( $badge_style, array( 'crimson', 'blue', 'gold', 'emerald' ), true ) ) {
		$badge_style = 'crimson';
	}
	$prefix        = (string) get_post_meta( $post->ID, '_mc_notif_prefix', true );
	$highlight     = (string) get_post_meta( $post->ID, '_mc_notif_highlight', true );
	$suffix        = (string) get_post_meta( $post->ID, '_mc_notif_suffix', true );
	$link          = (string) get_post_meta( $post->ID, '_mc_notif_link', true );
	$countdown_end = (string) get_post_meta( $post->ID, '_mc_notif_countdown_end', true );
	$rolling_hours = get_post_meta( $post->ID, '_mc_notif_rolling_hours', true );
	$rolling_hours = ( '' !== $rolling_hours ) ? absint( $rolling_hours ) : '';
	?>
	<style>
		.mc-notif-mb-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px 20px; margin-top: 8px; }
		.mc-notif-mb-field { display: flex; flex-direction: column; gap: 6px; }
		.mc-notif-mb-field--full { grid-column: 1 / -1; }
		.mc-notif-mb-field label { font-weight: 600; color: #1e293b; font-size: 13px; }
		.mc-notif-mb-field input[type="text"],
		.mc-notif-mb-field input[type="url"],
		.mc-notif-mb-field input[type="number"],
		.mc-notif-mb-field input[type="datetime-local"],
		.mc-notif-mb-field select { width: 100%; max-width: 100%; padding: 7px 11px; border-radius: 6px; border: 1px solid #cbd5e1; }
		.mc-notif-mb-desc { margin: 0; font-size: 12px; color: #64748b; }
		.mc-notif-mb-toggle { display: inline-flex; align-items: center; gap: 8px; padding: 10px 14px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; cursor: pointer; font-weight: 600; color: #0f172a; }
		.mc-notif-mb-preview {
			margin-top: 20px;
			padding: 13px 18px;
			border-radius: 10px;
			background: linear-gradient(90deg, #1a050c 0%, #3d0919 50%, #1a050c 100%);
			color: #ffffff;
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			justify-content: center;
			gap: 10px;
			font-size: 13.5px;
		}
		.mc-notif-mb-preview__badge {
			display: inline-flex; align-items: center; gap: 5px;
			padding: 4px 12px; border-radius: 999px; font-weight: 800; font-size: 11px;
			letter-spacing: 0.04em; text-transform: uppercase;
			border: 1px solid rgba(255,255,255,0.42);
			background: #be123c; color: #ffffff;
			box-shadow: 0 0 14px rgba(190, 18, 60, 0.45);
		}
		.mc-notif-mb-preview__badge--blue { background: #0C8870; box-shadow: 0 0 14px rgba(12, 136, 112, 0.45); }
		.mc-notif-mb-preview__badge--gold { background: #b45309; color: #fef3c7; box-shadow: 0 0 14px rgba(180, 83, 9, 0.45); }
		.mc-notif-mb-preview__badge--emerald { background: #047857; color: #ecfdf5; box-shadow: 0 0 14px rgba(4, 120, 87, 0.45); }
		.mc-notif-mb-preview__hl { color: #fbbf24; font-weight: 800; text-decoration: underline; text-underline-offset: 3px; }
		.mc-notif-mb-preview__timer {
			display: inline-flex; align-items: center; gap: 6px;
			background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.22);
			border-radius: 999px; padding: 3px 12px; color: #fde68a; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 12px;
		}
		@media (max-width: 782px) { .mc-notif-mb-grid { grid-template-columns: 1fr; } }
	</style>

	<div class="mc-notif-mb-grid">
		<div class="mc-notif-mb-field mc-notif-mb-field--full">
			<label class="mc-notif-mb-toggle">
				<input type="checkbox" name="mc_notif_active" value="1" <?php checked( $is_active, '1' ); ?> />
				<span><?php esc_html_e( 'Active — Display this notification in the top website slider bar', 'maxis-clinic' ); ?></span>
			</label>
		</div>

		<div class="mc-notif-mb-field">
			<label for="mc_notif_badge"><?php esc_html_e( 'Badge Text (Optional)', 'maxis-clinic' ); ?></label>
			<input type="text" id="mc_notif_badge" name="mc_notif_badge" value="<?php echo esc_attr( $badge ); ?>" placeholder="e.g. LONDON DATES OPEN" />
			<p class="mc-notif-mb-desc"><?php esc_html_e( 'Displayed as a glowing pill badge with a lightning icon on the left.', 'maxis-clinic' ); ?></p>
		</div>

		<div class="mc-notif-mb-field">
			<label for="mc_notif_badge_style"><?php esc_html_e( 'Badge Color Style', 'maxis-clinic' ); ?></label>
			<select id="mc_notif_badge_style" name="mc_notif_badge_style">
				<option value="crimson" <?php selected( $badge_style, 'crimson' ); ?>><?php esc_html_e( 'Crimson (Signature Red)', 'maxis-clinic' ); ?></option>
				<option value="blue" <?php selected( $badge_style, 'blue' ); ?>><?php esc_html_e( 'Maxis Brand Teal (#0C8870)', 'maxis-clinic' ); ?></option>
				<option value="gold" <?php selected( $badge_style, 'gold' ); ?>><?php esc_html_e( 'Gold (VIP / Limited Offer)', 'maxis-clinic' ); ?></option>
				<option value="emerald" <?php selected( $badge_style, 'emerald' ); ?>><?php esc_html_e( 'Emerald (New / Accredited)', 'maxis-clinic' ); ?></option>
			</select>
		</div>

		<div class="mc-notif-mb-field">
			<label for="mc_notif_prefix"><?php esc_html_e( 'Message Prefix', 'maxis-clinic' ); ?></label>
			<input type="text" id="mc_notif_prefix" name="mc_notif_prefix" value="<?php echo esc_attr( $prefix ); ?>" placeholder="e.g. NHS-Accepted Phlebotomy Training —" />
		</div>

		<div class="mc-notif-mb-field">
			<label for="mc_notif_highlight"><?php esc_html_e( 'Gold Underlined Highlight', 'maxis-clinic' ); ?></label>
			<input type="text" id="mc_notif_highlight" name="mc_notif_highlight" value="<?php echo esc_attr( $highlight ); ?>" placeholder="e.g. Medical £187 • Non-Medical £227" />
			<p class="mc-notif-mb-desc"><?php esc_html_e( 'Rendered in bold underlined gold for high visual impact.', 'maxis-clinic' ); ?></p>
		</div>

		<div class="mc-notif-mb-field mc-notif-mb-field--full">
			<label for="mc_notif_suffix"><?php esc_html_e( 'Message Suffix', 'maxis-clinic' ); ?></label>
			<input type="text" id="mc_notif_suffix" name="mc_notif_suffix" value="<?php echo esc_attr( $suffix ); ?>" placeholder="e.g. 59A Greenford Ave, London W7 1LL" />
		</div>

		<div class="mc-notif-mb-field mc-notif-mb-field--full">
			<label for="mc_notif_link"><?php esc_html_e( 'Click-Through Link URL (Optional)', 'maxis-clinic' ); ?></label>
			<input type="url" id="mc_notif_link" name="mc_notif_link" value="<?php echo esc_url( $link ); ?>" placeholder="<?php echo esc_attr( mc_get_page_url( 'book-your-clinic-slot' ) ); ?>" />
			<p class="mc-notif-mb-desc"><?php esc_html_e( 'Makes the entire notification slide clickable.', 'maxis-clinic' ); ?></p>
		</div>

		<div class="mc-notif-mb-field">
			<label for="mc_notif_countdown_end"><?php esc_html_e( 'Fixed Countdown End Date & Time (Optional)', 'maxis-clinic' ); ?></label>
			<input type="datetime-local" id="mc_notif_countdown_end" name="mc_notif_countdown_end" value="<?php echo esc_attr( $countdown_end ); ?>" />
			<p class="mc-notif-mb-desc"><?php esc_html_e( 'Automatically hides this notification once the fixed end time passes.', 'maxis-clinic' ); ?></p>
		</div>

		<div class="mc-notif-mb-field">
			<label for="mc_notif_rolling_hours"><?php esc_html_e( 'Evergreen Rolling Countdown (Hours)', 'maxis-clinic' ); ?></label>
			<input type="number" id="mc_notif_rolling_hours" name="mc_notif_rolling_hours" value="<?php echo esc_attr( (string) $rolling_hours ); ?>" min="0" max="720" step="1" placeholder="e.g. 14" />
			<p class="mc-notif-mb-desc"><?php esc_html_e( 'Used when Fixed End Date is blank. Resets smoothly per visitor when reaching 0.', 'maxis-clinic' ); ?></p>
		</div>
	</div>

	<div class="mc-notif-mb-preview" id="mc-notif-live-preview" aria-label="Banner Preview">
		<span class="mc-notif-mb-preview__badge mc-notif-mb-preview__badge--<?php echo esc_attr( $badge_style ); ?>" id="mc-prev-badge" <?php echo '' === $badge ? 'style="display:none;"' : ''; ?>>
			&#9889; <span id="mc-prev-badge-txt"><?php echo esc_html( $badge ); ?></span>
		</span>
		<span>
			<span id="mc-prev-prefix"><?php echo esc_html( $prefix ); ?></span>
			<strong class="mc-notif-mb-preview__hl" id="mc-prev-hl" <?php echo '' === $highlight ? 'style="display:none;"' : ''; ?>><?php echo esc_html( $highlight ); ?></strong>
			<span id="mc-prev-suffix"><?php echo esc_html( $suffix ); ?></span>
		</span>
		<span class="mc-notif-mb-preview__timer" id="mc-prev-timer" <?php echo ( '' === $countdown_end && ! ( is_numeric( $rolling_hours ) && (int) $rolling_hours > 0 ) ) ? 'style="display:none;"' : ''; ?>>
			&#9201; <span id="mc-prev-timer-txt">
			<?php
			if ( '' !== $countdown_end ) {
				echo esc_html( 'Ends ' . str_replace( 'T', ' ', $countdown_end ) );
			} elseif ( is_numeric( $rolling_hours ) && (int) $rolling_hours > 0 ) {
				echo esc_html( sprintf( 'Ends in %02dh : 00m : 00s', (int) $rolling_hours ) );
			}
			?>
			</span>
		</span>
	</div>

	<script>
	(function(){
		var badgeIn = document.getElementById('mc_notif_badge');
		var styleIn = document.getElementById('mc_notif_badge_style');
		var prefIn  = document.getElementById('mc_notif_prefix');
		var hlIn    = document.getElementById('mc_notif_highlight');
		var sufIn   = document.getElementById('mc_notif_suffix');
		var endIn   = document.getElementById('mc_notif_countdown_end');
		var rollIn  = document.getElementById('mc_notif_rolling_hours');

		function sync() {
			var bEl = document.getElementById('mc-prev-badge');
			var bTxt = document.getElementById('mc-prev-badge-txt');
			if (bEl && bTxt) {
				bTxt.textContent = badgeIn.value;
				bEl.style.display = badgeIn.value.trim() ? 'inline-flex' : 'none';
				bEl.className = 'mc-notif-mb-preview__badge mc-notif-mb-preview__badge--' + styleIn.value;
			}
			document.getElementById('mc-prev-prefix').textContent = prefIn.value ? prefIn.value + ' ' : '';
			var hEl = document.getElementById('mc-prev-hl');
			hEl.textContent = hlIn.value;
			hEl.style.display = hlIn.value.trim() ? 'inline' : 'none';
			document.getElementById('mc-prev-suffix').textContent = sufIn.value ? ' ' + sufIn.value : '';

			var tEl = document.getElementById('mc-prev-timer');
			var tTxt = document.getElementById('mc-prev-timer-txt');
			var hrs = parseInt(rollIn.value || '0', 10);
			if (endIn.value) {
				tTxt.textContent = 'Ends ' + endIn.value.replace('T', ' ');
				tEl.style.display = 'inline-flex';
			} else if (hrs > 0) {
				tTxt.textContent = 'Ends in ' + String(hrs).padStart(2, '0') + 'h : 00m : 00s';
				tEl.style.display = 'inline-flex';
			} else {
				tEl.style.display = 'none';
			}
		}
		[badgeIn, styleIn, prefIn, hlIn, sufIn, endIn, rollIn].forEach(function(el){
			if (el) { el.addEventListener('input', sync); el.addEventListener('change', sync); }
		});
	})();
	</script>
	<?php
}

/**
 * Save Notification Banner Settings metabox.
 *
 * @param int $post_id Notification post ID.
 */
function mc_save_notification_meta( $post_id ) {
	if ( ! isset( $_POST['mc_notification_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mc_notification_nonce'] ) ), 'mc_save_notification_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	update_post_meta( $post_id, '_mc_notif_active', isset( $_POST['mc_notif_active'] ) ? '1' : '0' );
	update_post_meta( $post_id, '_mc_notif_badge', sanitize_text_field( (string) wp_unslash( $_POST['mc_notif_badge'] ?? '' ) ) );

	$style = sanitize_key( (string) wp_unslash( $_POST['mc_notif_badge_style'] ?? 'crimson' ) );
	if ( ! in_array( $style, array( 'crimson', 'blue', 'gold', 'emerald' ), true ) ) {
		$style = 'crimson';
	}
	update_post_meta( $post_id, '_mc_notif_badge_style', $style );
	update_post_meta( $post_id, '_mc_notif_prefix', sanitize_text_field( (string) wp_unslash( $_POST['mc_notif_prefix'] ?? '' ) ) );
	update_post_meta( $post_id, '_mc_notif_highlight', sanitize_text_field( (string) wp_unslash( $_POST['mc_notif_highlight'] ?? '' ) ) );
	update_post_meta( $post_id, '_mc_notif_suffix', sanitize_text_field( (string) wp_unslash( $_POST['mc_notif_suffix'] ?? '' ) ) );
	update_post_meta( $post_id, '_mc_notif_link', esc_url_raw( trim( (string) wp_unslash( $_POST['mc_notif_link'] ?? '' ) ) ) );
	update_post_meta( $post_id, '_mc_notif_countdown_end', sanitize_text_field( (string) wp_unslash( $_POST['mc_notif_countdown_end'] ?? '' ) ) );

	$rolling = isset( $_POST['mc_notif_rolling_hours'] ) && '' !== trim( (string) wp_unslash( $_POST['mc_notif_rolling_hours'] ) )
		? absint( wp_unslash( $_POST['mc_notif_rolling_hours'] ) )
		: '';
	update_post_meta( $post_id, '_mc_notif_rolling_hours', $rolling );
}
add_action( 'save_post_mc_notification', 'mc_save_notification_meta' );

/* ==========================================================================
 * 2B. ADMIN LIST TABLE COLUMNS + 1-CLICK ACTIVATE / PAUSE TOGGLE
 * ========================================================================== */

add_filter(
	'manage_mc_notification_posts_columns',
	function ( $columns ) {
		return array(
			'cb'              => $columns['cb'] ?? '<input type="checkbox" />',
			'title'           => __( 'Title', 'maxis-clinic' ),
			'mc_notif_status' => __( 'Status', 'maxis-clinic' ),
			'mc_notif_badge'  => __( 'Banner Preview', 'maxis-clinic' ),
			'mc_notif_timer'  => __( 'Countdown', 'maxis-clinic' ),
			'mc_notif_order'  => __( 'Order', 'maxis-clinic' ),
			'date'            => $columns['date'] ?? __( 'Date', 'maxis-clinic' ),
		);
	}
);

add_action(
	'manage_mc_notification_posts_custom_column',
	function ( $column, $post_id ) {
		if ( 'mc_notif_status' === $column ) {
			$active  = '1' === (string) get_post_meta( $post_id, '_mc_notif_active', true );
			$raw_end = trim( (string) get_post_meta( $post_id, '_mc_notif_countdown_end', true ) );
			$expired = ( '' !== $raw_end && strtotime( $raw_end ) && strtotime( $raw_end ) <= time() );

			$toggle_url = wp_nonce_url(
				admin_url( 'admin.php?mc_toggle_notif=' . (int) $post_id ),
				'mc_toggle_notif_' . (int) $post_id
			);

			if ( $expired ) {
				echo '<span style="display:inline-block;background:#FEF2F2;color:#B91C1C;border:1px solid #FECACA;font-weight:700;font-size:12px;padding:3px 10px;border-radius:999px;">Expired</span>';
			} elseif ( $active ) {
				echo '<span style="display:inline-block;background:#E6F6EC;color:#007F3B;border:1px solid #A7F3D0;font-weight:700;font-size:12px;padding:3px 10px;border-radius:999px;">● Active</span> ';
				echo '<a href="' . esc_url( $toggle_url ) . '" class="button button-small" style="margin-left:6px;">Pause</a>';
			} else {
				echo '<span style="display:inline-block;background:#F1F5F9;color:#475569;border:1px solid #CBD5E1;font-weight:700;font-size:12px;padding:3px 10px;border-radius:999px;">⏸ Paused</span> ';
				echo '<a href="' . esc_url( $toggle_url ) . '" class="button button-small button-primary" style="margin-left:6px;">Activate</a>';
			}
		} elseif ( 'mc_notif_badge' === $column ) {
			$badge = (string) get_post_meta( $post_id, '_mc_notif_badge', true );
			$style = (string) get_post_meta( $post_id, '_mc_notif_badge_style', true ) ?: 'crimson';
			$hl    = (string) get_post_meta( $post_id, '_mc_notif_highlight', true );
			$bg    = array(
				'crimson' => '#be123c',
				'blue'    => '#0C8870',
				'gold'    => '#b45309',
				'emerald' => '#047857',
			);
			if ( '' !== $badge ) {
				echo '<span style="display:inline-block;background:' . esc_attr( $bg[ $style ] ?? '#be123c' ) . ';color:#fff;font-size:10.5px;font-weight:800;padding:2px 8px;border-radius:999px;margin-right:6px;">⚡ ' . esc_html( $badge ) . '</span>';
			}
			if ( '' !== $hl ) {
				echo '<strong>' . esc_html( $hl ) . '</strong>';
			}
		} elseif ( 'mc_notif_timer' === $column ) {
			$raw_end = trim( (string) get_post_meta( $post_id, '_mc_notif_countdown_end', true ) );
			$roll    = absint( get_post_meta( $post_id, '_mc_notif_rolling_hours', true ) );
			if ( '' !== $raw_end ) {
				echo '<span>Fixed: ' . esc_html( str_replace( 'T', ' ', $raw_end ) ) . '</span>';
			} elseif ( $roll > 0 ) {
				echo '<span>Rolling ' . esc_html( (string) $roll ) . 'h</span>';
			} else {
				echo '<span style="color:#94a3b8;">None</span>';
			}
		} elseif ( 'mc_notif_order' === $column ) {
			echo '<strong>' . esc_html( (string) get_post_field( 'menu_order', $post_id ) ) . '</strong>';
		}
	},
	10,
	2
);

add_action(
	'admin_init',
	function () {
		if ( empty( $_GET['mc_toggle_notif'] ) || ! current_user_can( 'edit_posts' ) ) {
			return;
		}
		$pid = absint( $_GET['mc_toggle_notif'] );
		if ( ! $pid || 'mc_notification' !== get_post_type( $pid ) ) {
			return;
		}
		check_admin_referer( 'mc_toggle_notif_' . $pid );

		$curr = '1' === (string) get_post_meta( $pid, '_mc_notif_active', true );
		update_post_meta( $pid, '_mc_notif_active', $curr ? '0' : '1' );

		wp_safe_redirect( admin_url( 'edit.php?post_type=mc_notification' ) );
		exit;
	},
	12
);

/* ==========================================================================
 * 3. SEED DEFAULT MAXIS NOTIFICATIONS (NON-DESTRUCTIVE)
 * ========================================================================== */

function mc_seed_default_notifications() {
	if ( ! post_type_exists( 'mc_notification' ) ) {
		mc_register_notification_cpt();
	}

	$existing = get_posts(
		array(
			'post_type'      => 'mc_notification',
			'post_status'    => array( 'publish', 'draft', 'private' ),
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	if ( ! empty( $existing ) ) {
		return;
	}

	$defaults = array(
		array(
			'slug'          => 'maxis-london-dates-open',
			'title'         => 'London Phlebotomy Training Dates 2026–2027',
			'badge'         => 'LONDON DATES OPEN',
			'badge_style'   => 'crimson',
			'prefix'        => 'NHS-Accepted Phlebotomy Training + Live Bloods —',
			'highlight'     => 'Medical £187 • Non-Medical £227',
			'suffix'        => '• 59A Greenford Ave, W7 1LL',
			'link'          => mc_get_page_url( 'book-your-clinic-slot' ),
			'rolling_hours' => 14,
			'order'         => 1,
		),
		array(
			'slug'          => 'maxis-iron-clad-guarantee',
			'title'         => '100% Iron-Clad Satisfaction Guarantee',
			'badge'         => '99.6% PASS RATE',
			'badge_style'   => 'emerald',
			'prefix'        => 'UKRLP Reg. 10029319 •',
			'highlight'     => '100% Iron-Clad Satisfaction Guarantee',
			'suffix'        => 'Full Refund + £25 Travel • Call 0203 004 9772',
			'link'          => mc_get_page_url( '100-guarantee' ),
			'rolling_hours' => '',
			'order'         => 2,
		),
	);

	foreach ( $defaults as $nf ) {
		$pid = wp_insert_post(
			array(
				'post_title'  => $nf['title'],
				'post_name'   => $nf['slug'],
				'post_status' => 'publish',
				'post_type'   => 'mc_notification',
				'menu_order'  => $nf['order'],
			)
		);
		if ( $pid && ! is_wp_error( $pid ) ) {
			update_post_meta( $pid, '_mc_notif_active', '1' );
			update_post_meta( $pid, '_mc_notif_badge', $nf['badge'] );
			update_post_meta( $pid, '_mc_notif_badge_style', $nf['badge_style'] );
			update_post_meta( $pid, '_mc_notif_prefix', $nf['prefix'] );
			update_post_meta( $pid, '_mc_notif_highlight', $nf['highlight'] );
			update_post_meta( $pid, '_mc_notif_suffix', $nf['suffix'] );
			update_post_meta( $pid, '_mc_notif_link', $nf['link'] );
			update_post_meta( $pid, '_mc_notif_countdown_end', '' );
			update_post_meta( $pid, '_mc_notif_rolling_hours', $nf['rolling_hours'] );
		}
	}
}
add_action( 'after_switch_theme', 'mc_seed_default_notifications', 25 );
add_action( 'admin_init', function () {
	if ( current_user_can( 'manage_options' ) && ! wp_doing_ajax() && ! get_option( 'mc_notifs_cpt_seeded' ) ) {
		mc_seed_default_notifications();
		update_option( 'mc_notifs_cpt_seeded', '1', false );
	}
}, 18 );

/* ==========================================================================
 * 4. QUERY ACTIVE NOTIFICATIONS & RENDER APPROVED DARK TOPBAR HEADER
 * ========================================================================== */

/**
 * Fetch active non-expired notifications ordered by Order ASC.
 *
 * @return array<int, array<string, mixed>>
 */
function mc_get_active_notifications() {
	$posts = get_posts(
		array(
			'post_type'      => 'mc_notification',
			'post_status'    => 'publish',
			'posts_per_page' => 20,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'meta_query'     => array(
				array(
					'key'     => '_mc_notif_active',
					'value'   => '1',
					'compare' => '=',
				),
			),
		)
	);

	if ( empty( $posts ) ) {
		return array();
	}

	$now   = time();
	$items = array();
	foreach ( $posts as $post ) {
		$pid       = (int) $post->ID;
		$raw_end   = trim( (string) get_post_meta( $pid, '_mc_notif_countdown_end', true ) );
		$end_ts    = 0;
		$end_iso   = '';

		if ( '' !== $raw_end ) {
			$end_ts = strtotime( $raw_end );
			if ( $end_ts && $end_ts <= $now ) {
				continue; // Automatically hide expired fixed-date notice.
			}
			if ( $end_ts ) {
				$end_iso = gmdate( 'c', $end_ts );
			}
		}

		$rolling = absint( get_post_meta( $pid, '_mc_notif_rolling_hours', true ) );
		$style   = (string) get_post_meta( $pid, '_mc_notif_badge_style', true );
		if ( ! in_array( $style, array( 'crimson', 'blue', 'gold', 'emerald' ), true ) ) {
			$style = 'crimson';
		}

		$items[] = array(
			'id'            => $pid,
			'badge'         => (string) get_post_meta( $pid, '_mc_notif_badge', true ),
			'badge_style'   => $style,
			'prefix'        => (string) get_post_meta( $pid, '_mc_notif_prefix', true ),
			'highlight'     => (string) get_post_meta( $pid, '_mc_notif_highlight', true ),
			'suffix'        => (string) get_post_meta( $pid, '_mc_notif_suffix', true ),
			'link'          => (string) get_post_meta( $pid, '_mc_notif_link', true ),
			'countdown_end' => $end_iso,
			'rolling_hours' => ( '' === $end_iso && $rolling > 0 ) ? $rolling : 0,
		);
	}

	return $items;
}

/**
 * Render the exact approved dark topbar notification header (zero currency switcher).
 */
function mc_render_notification_bar() {
	$items = mc_get_active_notifications();
	if ( empty( $items ) ) {
		return;
	}
	$multi = count( $items ) > 1;
	?>
	<div class="mc-notif-bar" role="region" aria-label="Site Announcements">
		<div class="mc-container mc-notif-inner">
			<?php if ( $multi ) : ?>
				<button type="button" class="mc-notif-arrow" id="mc-notif-prev" aria-label="Previous announcement">&lsaquo;</button>
			<?php endif; ?>

			<?php foreach ( $items as $idx => $item ) : ?>
				<?php
				$has_link  = ! empty( $item['link'] );
				$has_timer = ! empty( $item['countdown_end'] ) || ! empty( $item['rolling_hours'] );
				$tag_open  = $has_link ? '<a href="' . esc_url( $item['link'] ) . '" class="mc-notif-slide-link">' : '<div class="mc-notif-slide-link">';
				$tag_close = $has_link ? '</a>' : '</div>';
				?>
				<div class="mc-notif-slide<?php echo 0 === $idx ? ' is-active' : ''; ?>">
					<?php echo $tag_open; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php if ( '' !== $item['badge'] ) : ?>
							<span class="mc-notif-badge mc-notif-badge--<?php echo esc_attr( $item['badge_style'] ); ?>">
								<svg width="11" height="11" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13 2L3 14h7l-1 8 10-12h-7l1-8z"/></svg>
								<?php echo esc_html( $item['badge'] ); ?>
							</span>
						<?php endif; ?>

						<span class="mc-notif-copy">
							<?php if ( '' !== $item['prefix'] ) : ?>
								<span><?php echo esc_html( $item['prefix'] ); ?></span>
							<?php endif; ?>
							<?php if ( '' !== $item['highlight'] ) : ?>
								<strong class="mc-notif-highlight"><?php echo esc_html( $item['highlight'] ); ?></strong>
							<?php endif; ?>
							<?php if ( '' !== $item['suffix'] ) : ?>
								<span><?php echo esc_html( $item['suffix'] ); ?></span>
							<?php endif; ?>
						</span>

						<?php if ( $has_timer ) : ?>
							<span class="mc-notif-timer"
								data-notif-id="<?php echo esc_attr( (string) $item['id'] ); ?>"
								data-countdown-end="<?php echo esc_attr( $item['countdown_end'] ); ?>"
								data-rolling-hours="<?php echo esc_attr( (string) $item['rolling_hours'] ); ?>">
								<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg>
								<span class="mc-notif-timer-val">Ends in <?php echo esc_html( sprintf( '%02dh : 00m : 00s', max( 1, (int) $item['rolling_hours'] ) ) ); ?></span>
							</span>
						<?php endif; ?>
					<?php echo $tag_close; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endforeach; ?>

			<?php if ( $multi ) : ?>
				<button type="button" class="mc-notif-arrow" id="mc-notif-next" aria-label="Next announcement">&rsaquo;</button>
			<?php endif; ?>
		</div>
	</div>
	<?php
}
