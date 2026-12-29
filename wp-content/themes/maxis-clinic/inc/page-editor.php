<?php
/**
 * Lightweight Universal Page Content, Image & CTA Editor
 *
 * Lets the site owner edit any page's Kicker, H1 Heading, Subtitle,
 * Hero/Featured Image, and CTA Button Label/URL directly from Pages -> Edit,
 * plus manage Global Logo, Header CTA, and Footer text from
 * Clinic Bookings -> Site & Pages Editor — with ZERO frontend bloat.
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

/**
 * Helper: Get a page-level editable field with safe fallback to existing theme text.
 *
 * @param string $key     Field key ('kicker', 'h1', 'subtitle', 'cta_label', 'cta_url', 'image_url').
 * @param string $default Default text/URL from the template.
 * @param int    $post_id Optional post ID.
 * @return string
 */
function mc_pf( $key, $default = '', $post_id = 0 ) {
    if ( ! $post_id ) {
        $post_id = get_queried_object_id();
    }
    if ( ! $post_id ) {
        return $default;
    }
    $val = get_post_meta( $post_id, '_mc_pe_' . $key, true );
    if ( is_string( $val ) && '' !== trim( $val ) ) {
        return $val;
    }
    return $default;
}

/**
 * Render WordPress Classic / Block Editor content on custom inner page templates.
 * Outputs nothing when the page editor is empty so existing templates stay unchanged.
 *
 * @param bool $wrap_section Whether to wrap in a full-width .mc-section container.
 */
function mc_render_classic_editor_content( $wrap_section = true ) {
    $post_id = get_queried_object_id();
    if ( ! $post_id ) {
        $post_id = get_the_ID();
    }
    if ( ! $post_id ) {
        return;
    }
    $raw = (string) get_post_field( 'post_content', $post_id );
    if ( '' === trim( $raw ) ) {
        return;
    }
    $html = apply_filters( 'the_content', $raw );
    if ( '' === trim( $html ) ) {
        return;
    }
    if ( $wrap_section ) {
        echo '<section class="mc-section" style="padding:34px 0 10px;"><div class="mc-container"><div class="mc-classic-content">' . $html . '</div></div></section>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    } else {
        echo '<div class="mc-classic-content">' . $html . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }
}

/**
 * Helper: Get global site branding / header / footer overrides.
 *
 * @return array
 */
function mc_get_site_branding() {
    $saved = get_option( 'mc_site_branding', array() );
    if ( ! is_array( $saved ) ) {
        $saved = array();
    }
    $s         = function_exists( 'mc_get_settings' ) ? mc_get_settings() : array();
    $def_logo  = ! empty( $s['logo_url'] ) ? $s['logo_url'] : '';
    $def_cta   = function_exists( 'mc_get_page_url' ) ? mc_get_page_url( 'book-your-clinic-slot' ) : home_url( '/book-your-clinic-slot/' );
    $def_tag   = ! empty( $s['clinic_name'] )
        ? $s['clinic_name'] . ' — Specialist UK Phlebotomy Training established since 2005. ' . ( $s['ukrlp_number'] ?? '' ) . ' · Skills for Health NOS Aligned · ' . ( $s['pass_rate'] ?? '99.6%' ) . ' Pass Rate.'
        : '';
    $def_copy  = '© ' . gmdate( 'Y' ) . ' ' . ( $s['clinic_name'] ?? 'Maxis Healthcare' ) . ' — Phlebotomy Training Specialists. All rights reserved.';

    $defaults = array(
        'logo_url'          => $def_logo,
        'footer_logo_url'   => $def_logo,
        'header_tel_label'  => 'Have any queries Call Us Anytime',
        'header_cta_label'  => 'Book Now →',
        'header_cta_url'    => $def_cta,
        'footer_tagline'    => $def_tag,
        'footer_col2_title' => 'Compliance & Policies',
        'footer_col3_title' => 'UK Contact & Venue',
        'footer_copyright'  => $def_copy,
    );

    $merged = wp_parse_args( $saved, $defaults );
    // If a saved value was left blank, fall back to the live default so fields show current content.
    foreach ( $defaults as $k => $v ) {
        if ( '' === trim( (string) $merged[ $k ] ) ) {
            $merged[ $k ] = $v;
        }
    }
    return $merged;
}

/**
 * Add "Page Content, Image & CTA" meta box only on inner pages that use custom templates.
 * (Excludes Home page, Default template, Legal, and Thank You pages.)
 */
function mc_pe_add_meta_box() {
    global $post;
    if ( ! $post || 'page' !== $post->post_type ) {
        return;
    }

    $front_id = (int) get_option( 'page_on_front' );
    if ( $front_id > 0 && (int) $post->ID === $front_id ) {
        return;
    }

    $tpl = get_page_template_slug( $post->ID );
    $excluded_tpls = array( '', 'default', 'templates/template-legal.php', 'templates/template-thank-you.php' );
    if ( in_array( $tpl, $excluded_tpls, true ) ) {
        return;
    }

    add_meta_box(
        'mc_pe_page_editor',
        'Page Heading, Image & CTA Editor',
        'mc_pe_render_meta_box',
        'page',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'mc_pe_add_meta_box' );

function mc_pe_enqueue_media( $hook ) {
    global $post_type;
    $is_page_edit   = ( 'post.php' === $hook || 'post-new.php' === $hook ) && 'page' === $post_type;
    $is_site_editor = isset( $_GET['page'] ) && in_array( $_GET['page'], array( 'mc-site-editor', 'mc-header-footer' ), true );
    if ( $is_page_edit || $is_site_editor ) {
        wp_enqueue_media();
    }
}
add_action( 'admin_enqueue_scripts', 'mc_pe_enqueue_media' );

function mc_pe_render_meta_box( $post ) {
    wp_nonce_field( 'mc_pe_save_page', 'mc_pe_nonce' );

    $kicker    = get_post_meta( $post->ID, '_mc_pe_kicker', true );
    $h1        = get_post_meta( $post->ID, '_mc_pe_h1', true );
    $subtitle  = get_post_meta( $post->ID, '_mc_pe_subtitle', true );
    $cta_label = get_post_meta( $post->ID, '_mc_pe_cta_label', true );
    $cta_url   = get_post_meta( $post->ID, '_mc_pe_cta_url', true );
    $image_url = get_post_meta( $post->ID, '_mc_pe_image_url', true );

    $tpl          = get_page_template_slug( $post->ID );
    $cta_tpls     = array(
        'templates/template-about.php',
        'templates/template-guarantee.php',
        'templates/template-testimonials.php',
        'templates/template-what-is-phlebotomy.php',
        'templates/template-fake-trainer.php',
    );
    $image_tpls   = array(
        'templates/template-about.php',
        'templates/template-guarantee.php',
    );
    $show_cta     = in_array( $tpl, $cta_tpls, true );
    $show_image   = in_array( $tpl, $image_tpls, true );
    ?>
    <p class="description" style="margin-bottom:12px;">
        <strong>Main Page Body:</strong> Use the <strong>WordPress Classic Editor</strong> above to add or edit paragraphs, headings, lists, and images on this page.<br>
        <strong>Top Hero Banner:</strong> Use the optional fields below only to override the top Heading, short Subtitle, Image, or CTA button (leave blank to keep default text).
    </p>
    <table class="form-table">
        <tr>
            <th><label for="mc_pe_kicker">Top Kicker / Badge</label></th>
            <td><input type="text" id="mc_pe_kicker" name="mc_pe[kicker]" value="<?php echo esc_attr( $kicker ); ?>" class="large-text" placeholder="e.g. Established Since 2005 · London W7 1LL" /></td>
        </tr>
        <tr>
            <th><label for="mc_pe_h1">Hero Heading (H1)</label></th>
            <td><input type="text" id="mc_pe_h1" name="mc_pe[h1]" value="<?php echo esc_attr( $h1 ); ?>" class="large-text" placeholder="Overrides the main page heading" /></td>
        </tr>
        <tr>
            <th><label for="mc_pe_subtitle">Hero Subtitle / Intro</label></th>
            <td><textarea id="mc_pe_subtitle" name="mc_pe[subtitle]" rows="3" class="large-text" placeholder="Short intro paragraph under the main heading"><?php echo esc_textarea( $subtitle ); ?></textarea></td>
        </tr>
        <?php if ( $show_cta ) : ?>
        <tr>
            <th><label for="mc_pe_cta_label">Primary CTA Button Text</label></th>
            <td><input type="text" id="mc_pe_cta_label" name="mc_pe[cta_label]" value="<?php echo esc_attr( $cta_label ); ?>" class="regular-text" placeholder="e.g. Book Your Clinic Slot →" /></td>
        </tr>
        <tr>
            <th><label for="mc_pe_cta_url">Primary CTA Button Link</label></th>
            <td><input type="url" id="mc_pe_cta_url" name="mc_pe[cta_url]" value="<?php echo esc_attr( $cta_url ); ?>" class="large-text" placeholder="https://..." /></td>
        </tr>
        <?php endif; ?>
        <?php if ( $show_image ) : ?>
        <tr>
            <th><label for="mc_pe_image_url">Page Image / Banner</label></th>
            <td>
                <input type="url" id="mc_pe_image_url" name="mc_pe[image_url]" value="<?php echo esc_attr( $image_url ); ?>" class="large-text" placeholder="https://.../image.jpg" />
                <p style="margin-top:8px;">
                    <button type="button" class="button button-secondary" id="mc_pe_upload_img">Upload / Change Image</button>
                    <button type="button" class="button" id="mc_pe_clear_img" style="margin-left:6px;">Remove</button>
                </p>
                <div id="mc_pe_img_preview" style="margin-top:10px;">
                    <?php if ( $image_url ) : ?>
                        <img src="<?php echo esc_url( $image_url ); ?>" style="max-width:260px;height:auto;border-radius:8px;border:1px solid #d1d5db;" alt="" />
                    <?php endif; ?>
                </div>
            </td>
        </tr>
        <?php endif; ?>
    </table>
    <script>
    jQuery(function($){
        var frame;
        $('#mc_pe_upload_img').on('click', function(e){
            e.preventDefault();
            if (frame) { frame.open(); return; }
            frame = wp.media({
                title: 'Select or Upload Page Image',
                button: { text: 'Use This Image' },
                library: { type: 'image' },
                multiple: false
            });
            frame.on('select', function(){
                var att = frame.state().get('selection').first().toJSON();
                $('#mc_pe_image_url').val(att.url);
                $('#mc_pe_img_preview').html('<img src="' + att.url + '" style="max-width:260px;height:auto;border-radius:8px;border:1px solid #d1d5db;" />');
            });
            frame.open();
        });
        $('#mc_pe_clear_img').on('click', function(){
            $('#mc_pe_image_url').val('');
            $('#mc_pe_img_preview').empty();
        });
    });
    </script>
    <?php
}

function mc_pe_save_meta_box( $post_id ) {
    if ( ! isset( $_POST['mc_pe_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mc_pe_nonce'] ) ), 'mc_pe_save_page' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }
    if ( empty( $_POST['mc_pe'] ) || ! is_array( $_POST['mc_pe'] ) ) {
        return;
    }

    $raw = wp_unslash( $_POST['mc_pe'] );
    $map = array(
        'kicker'    => 'sanitize_text_field',
        'h1'        => 'sanitize_text_field',
        'subtitle'  => 'sanitize_textarea_field',
        'cta_label' => 'sanitize_text_field',
        'cta_url'   => 'esc_url_raw',
        'image_url' => 'esc_url_raw',
    );

    foreach ( $map as $key => $sanitizer ) {
        $val = isset( $raw[ $key ] ) ? call_user_func( $sanitizer, $raw[ $key ] ) : '';
        update_post_meta( $post_id, '_mc_pe_' . $key, $val );
    }
}
add_action( 'save_post_page', 'mc_pe_save_meta_box' );

/**
 * Add "Header & Footer" and "Site & Pages Editor" submenus under Clinic Bookings.
 */
function mc_pe_register_admin_page() {
    add_submenu_page(
        'mc-settings',
        'Header & Footer Settings',
        'Header & Footer',
        'manage_options',
        'mc-header-footer',
        'mc_pe_render_header_footer_page'
    );

    add_submenu_page(
        'mc-settings',
        'Pages Content Editor',
        'Pages Content Editor',
        'manage_options',
        'mc-site-editor',
        'mc_pe_render_site_editor_page'
    );
}
add_action( 'admin_menu', 'mc_pe_register_admin_page', 35 );

function mc_pe_register_branding_settings() {
    register_setting( 'mc_site_branding_group', 'mc_site_branding', 'mc_pe_sanitize_branding' );
}
add_action( 'admin_init', 'mc_pe_register_branding_settings' );

function mc_pe_sanitize_branding( $input ) {
    if ( ! is_array( $input ) ) {
        return array();
    }
    return array(
        'logo_url'          => isset( $input['logo_url'] ) ? esc_url_raw( $input['logo_url'] ) : '',
        'footer_logo_url'   => isset( $input['footer_logo_url'] ) ? esc_url_raw( $input['footer_logo_url'] ) : '',
        'header_tel_label'  => isset( $input['header_tel_label'] ) ? sanitize_text_field( $input['header_tel_label'] ) : '',
        'header_cta_label'  => isset( $input['header_cta_label'] ) ? sanitize_text_field( $input['header_cta_label'] ) : '',
        'header_cta_url'    => isset( $input['header_cta_url'] ) ? esc_url_raw( $input['header_cta_url'] ) : '',
        'footer_tagline'    => isset( $input['footer_tagline'] ) ? sanitize_textarea_field( $input['footer_tagline'] ) : '',
        'footer_col2_title' => isset( $input['footer_col2_title'] ) ? sanitize_text_field( $input['footer_col2_title'] ) : '',
        'footer_col3_title' => isset( $input['footer_col3_title'] ) ? sanitize_text_field( $input['footer_col3_title'] ) : '',
        'footer_copyright'  => isset( $input['footer_copyright'] ) ? sanitize_text_field( $input['footer_copyright'] ) : '',
    );
}

function mc_pe_render_header_footer_page() {
    $b = mc_get_site_branding();
    ?>
    <div class="wrap">
        <h1>Header &amp; Footer Settings</h1>
        <p>Customize your Header logo/CTA and Footer text independently. Phone, email, and clinic address are managed under <a href="<?php echo esc_url( admin_url( 'admin.php?page=mc-settings' ) ); ?>">Clinic Bookings &rarr; Settings</a>.</p>

        <form method="post" action="options.php" style="max-width:920px;margin-top:16px;">
            <?php settings_fields( 'mc_site_branding_group' ); ?>

            <div style="background:#fff;border:1px solid #d1d5db;border-radius:10px;padding:20px;margin-bottom:20px;">
                <h2 style="margin-top:0;">Header Settings</h2>
                <table class="form-table">
                    <tr>
                        <th><label for="mc_sb_logo">Header Logo</label></th>
                        <td>
                            <input type="url" id="mc_sb_logo" name="mc_site_branding[logo_url]" value="<?php echo esc_attr( $b['logo_url'] ); ?>" class="large-text" placeholder="Leave blank for default theme logo" />
                            <p style="margin-top:6px;">
                                <button type="button" class="button button-secondary mc-media-pick" data-target="#mc_sb_logo" data-title="Select Header Logo">Upload / Change Header Logo</button>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="mc_sb_tel_lbl">Header Phone Label</label></th>
                        <td><input type="text" id="mc_sb_tel_lbl" name="mc_site_branding[header_tel_label]" value="<?php echo esc_attr( $b['header_tel_label'] ); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th><label for="mc_sb_cta_lbl">Header CTA Button Text</label></th>
                        <td><input type="text" id="mc_sb_cta_lbl" name="mc_site_branding[header_cta_label]" value="<?php echo esc_attr( $b['header_cta_label'] ); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th><label for="mc_sb_cta_url">Header CTA Button URL</label></th>
                        <td><input type="url" id="mc_sb_cta_url" name="mc_site_branding[header_cta_url]" value="<?php echo esc_attr( $b['header_cta_url'] ); ?>" class="large-text" placeholder="Leave blank for Book Your Clinic Slot page" /></td>
                    </tr>
                </table>
            </div>

            <div style="background:#fff;border:1px solid #d1d5db;border-radius:10px;padding:20px;margin-bottom:20px;">
                <h2 style="margin-top:0;">Top Navigation Menu</h2>
                <p class="description" style="margin-bottom:12px;">Your top main menu is managed via WordPress Menus (assigned to <strong>Primary Navigation</strong>).</p>
                <a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>" class="button button-secondary">Manage Top Menu in Appearance &rarr; Menus</a>
            </div>

            <div style="background:#fff;border:1px solid #d1d5db;border-radius:10px;padding:20px;margin-bottom:16px;">
                <h2 style="margin-top:0;">Footer Settings</h2>
                <table class="form-table">
                    <tr>
                        <th><label for="mc_sb_flogo">Footer Logo (Optional)</label></th>
                        <td>
                            <input type="url" id="mc_sb_flogo" name="mc_site_branding[footer_logo_url]" value="<?php echo esc_attr( $b['footer_logo_url'] ); ?>" class="large-text" placeholder="Leave blank to use the same logo as Header" />
                            <p style="margin-top:6px;">
                                <button type="button" class="button button-secondary mc-media-pick" data-target="#mc_sb_flogo" data-title="Select Footer Logo">Upload / Change Footer Logo</button>
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="mc_sb_footer_tag">Footer Description / Tagline</label></th>
                        <td><textarea id="mc_sb_footer_tag" name="mc_site_branding[footer_tagline]" rows="3" class="large-text" placeholder="Leave blank for default description"><?php echo esc_textarea( $b['footer_tagline'] ); ?></textarea></td>
                    </tr>
                    <tr>
                        <th><label for="mc_sb_col2">Middle Column Heading</label></th>
                        <td><input type="text" id="mc_sb_col2" name="mc_site_branding[footer_col2_title]" value="<?php echo esc_attr( $b['footer_col2_title'] ); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th><label for="mc_sb_col3">Right Column Heading</label></th>
                        <td><input type="text" id="mc_sb_col3" name="mc_site_branding[footer_col3_title]" value="<?php echo esc_attr( $b['footer_col3_title'] ); ?>" class="regular-text" /></td>
                    </tr>
                    <tr>
                        <th><label for="mc_sb_footer_copy">Footer Copyright Text</label></th>
                        <td><input type="text" id="mc_sb_footer_copy" name="mc_site_branding[footer_copyright]" value="<?php echo esc_attr( $b['footer_copyright'] ); ?>" class="large-text" placeholder="Leave blank for default copyright" /></td>
                    </tr>
                </table>
            </div>

            <?php submit_button( 'Save Header & Footer Settings' ); ?>
        </form>
    </div>
    <script>
    jQuery(function($){
        $('.mc-media-pick').on('click', function(e){
            e.preventDefault();
            var btn = $(this);
            var target = $(btn.data('target'));
            var frame = wp.media({
                title: btn.data('title') || 'Select Image',
                button: { text: 'Use This Image' },
                library: { type: 'image' },
                multiple: false
            });
            frame.on('select', function(){
                var att = frame.state().get('selection').first().toJSON();
                target.val(att.url);
            });
            frame.open();
        });
    });
    </script>
    <?php
}

function mc_pe_render_site_editor_page() {
    $pages = get_pages( array( 'sort_column' => 'menu_order,post_title' ) );
    ?>
    <div class="wrap">
        <h1>Site &amp; Pages Content Editor</h1>
        <p>Quickly jump to any page to edit its heading, subtitle, image, or CTA — or manage <a href="<?php echo esc_url( admin_url( 'admin.php?page=mc-header-footer' ) ); ?>">Header &amp; Footer</a>.</p>

        <div style="background:#fff;border:1px solid #d1d5db;border-radius:10px;padding:20px;max-width:920px;margin-top:16px;">
            <h2 style="margin-top:0;">All Website Pages (Quick Edit)</h2>
            <p>
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=mc-homepage-editor' ) ); ?>" class="button button-primary">Edit Homepage (14 Sections) &rarr;</a>
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=mc-header-footer' ) ); ?>" class="button" style="margin-left:8px;">Edit Header &amp; Footer &rarr;</a>
                <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=mc_course' ) ); ?>" class="button" style="margin-left:8px;">Edit Clinic Courses &amp; Chapters &rarr;</a>
            </p>
            <table class="widefat striped" style="margin-top:12px;">
                <thead>
                    <tr>
                        <th>Page Title</th>
                        <th>Slug</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $pages as $p ) : ?>
                        <tr>
                            <td><strong><?php echo esc_html( $p->post_title ); ?></strong></td>
                            <td><code>/<?php echo esc_html( $p->post_name ); ?>/</code></td>
                            <td>
                                <a class="button button-small button-primary" href="<?php echo esc_url( get_edit_post_link( $p->ID ) ); ?>">Edit Content &amp; Images</a>
                                <a class="button button-small" href="<?php echo esc_url( get_permalink( $p->ID ) ); ?>" target="_blank" rel="noopener">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php
}
