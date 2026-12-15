<?php
/**
 * Maxis eLearning LMS Module (Zero Bloat, Theme-Matched Design)
 *
 * - Dedicated `mc_elearning` CPT ("eLearning Courses") — leaves offline `mc_course` untouched
 * - Inline Course Details (Duration, Study Method, Awarding Body, What You'll Learn, FAQs, Intro Video)
 * - Inline Chapters Repeater (PDF, Video, Image, Public Preview vs Free Registration Required)
 * - Email Verification, Profile Activate/Deactivate, Sequential Lesson Locking
 * - 100% Completion -> Claim Certificate Request -> Admin Email + Approve & Issue
 * - Dynamic eLearning Courses Grid + Single Course Detail + Chapter Player
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

if ( defined( 'MLMS_VERSION' ) ) {
    return;
}

define( 'MC_LMS_ACTIVE', true );

function mc_lms_get_default_options() {
    $site_name = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'Maxis Healthcare';
    return array(
        'org_name'        => $site_name,
        'signatory_name'  => 'Training Director',
        'signatory_title' => 'Lead Instructor',
        'cert_prefix'     => 'CERT-',
        'accent_color'    => '#0C8870',
        'disable_dl'      => 1,
        'lead_email'      => get_option( 'admin_email' ),
    );
}

function mc_lms_get_options() {
    $saved = get_option( 'mlms_options', array() );
    if ( ! is_array( $saved ) ) {
        $saved = array();
    }
    return wp_parse_args( $saved, mc_lms_get_default_options() );
}

/**
 * Register `mc_elearning` Custom Post Type ("eLearning Courses").
 */
function mc_lms_register_elearning_cpt() {
    register_post_type(
        'mc_elearning',
        array(
            'labels'       => array(
                'name'               => 'eLearning Courses',
                'singular_name'      => 'eLearning Course',
                'add_new_item'       => 'Add New eLearning Course',
                'edit_item'          => 'Edit eLearning Course',
                'all_items'          => 'All eLearning Courses',
                'menu_name'          => 'eLearning Courses',
            ),
            'public'       => true,
            'has_archive'  => true,
            'menu_icon'    => 'dashicons-welcome-learn-more',
            'menu_position'=> 27,
            'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
            'show_in_rest' => true,
            'rewrite'      => array( 'slug' => 'elearning', 'with_front' => false ),
        )
    );
}
add_action( 'init', 'mc_lms_register_elearning_cpt', 15 );

/**
 * Get structured course metadata for an eLearning (or Clinic) course.
 */
function mc_lms_get_course_meta( $course_id ) {
    $defaults = array(
        'badge'        => 'FREE ONLINE',
        'category'     => 'HEALTH & SOCIAL CARE',
        'level'        => 'Beginner · Certificate',
        'duration'     => 'Self-Paced',
        'study_method' => '100% Online / Flexible Study',
        'awarding'     => 'Maxis Healthcare CPD Certificate',
        'assessment'   => 'Online Reading & Chapter Completion',
        'tutor'        => 'Dedicated Healthcare Tutor Support',
        'price'        => '0',
        'old_price'    => '',
        'pay_url'      => '',
        'intro_video'  => '',
        'glance'       => "100% Online / Flexible Study — access on desktop, tablet & mobile\nAccredited & endorsed curriculum with practical healthcare focus\nInstant verifiable digital PDF certificate upon 100% completion\nDedicated tutor & admissions support via WhatsApp or phone",
        'learn'        => '',
        'requirements' => "No prior medical experience required\nInternet-connected device (desktop, tablet, or smartphone)",
        'faqs'         => '',
    );

    $meta = array();
    foreach ( $defaults as $k => $def ) {
        $val = get_post_meta( $course_id, '_mc_el_' . $k, true );
        $meta[ $k ] = ( '' !== (string) $val ) ? $val : $def;
    }

    // Fallback to mc_course fields if it's an offline Clinic Course.
    if ( 'mc_course' === get_post_type( $course_id ) ) {
        $p = get_post_meta( $course_id, '_mc_price', true );
        $d = get_post_meta( $course_id, '_mc_duration', true );
        $h = get_post_meta( $course_id, '_mc_highlights', true );
        if ( $p ) $meta['price'] = $p;
        if ( $d ) $meta['duration'] = $d;
        if ( $h && '' === get_post_meta( $course_id, '_mc_el_learn', true ) ) $meta['learn'] = $h;
    }

    return $meta;
}

/**
 * Get ordered chapters/lessons stored inside a course (`_mc_lms_chapters`).
 */
function mc_lms_get_course_chapters( $course_id ) {
    $raw = get_post_meta( $course_id, '_mc_lms_chapters', true );
    if ( ! is_array( $raw ) ) {
        return array();
    }

    $chapters = array();
    foreach ( $raw as $idx => $item ) {
        if ( empty( $item['title'] ) ) {
            continue;
        }
        $chapters[] = array(
            'id'        => ! empty( $item['id'] ) ? sanitize_key( $item['id'] ) : 'ch_' . ( $idx + 1 ),
            'title'     => sanitize_text_field( $item['title'] ),
            'access'    => ( isset( $item['access'] ) && 'public' === $item['access'] ) ? 'public' : 'free',
            'duration'  => ! empty( $item['duration'] ) ? sanitize_text_field( $item['duration'] ) : '15 min',
            'pdf_url'   => ! empty( $item['pdf_url'] ) ? esc_url_raw( $item['pdf_url'] ) : '',
            'video_url' => ! empty( $item['video_url'] ) ? esc_url_raw( $item['video_url'] ) : '',
            'image_url' => ! empty( $item['image_url'] ) ? esc_url_raw( $item['image_url'] ) : '',
            'notes'     => ! empty( $item['notes'] ) ? wp_kses_post( $item['notes'] ) : '',
        );
    }

    return $chapters;
}

function mc_lms_get_student_progress( $user_id, $course_id ) {
    $chapters  = mc_lms_get_course_chapters( $course_id );
    $total     = count( $chapters );
    $completed = get_user_meta( $user_id, '_mlms_completed_chapters', true );
    if ( ! is_array( $completed ) ) {
        $completed = array();
    }
    $course_done = isset( $completed[ $course_id ] ) && is_array( $completed[ $course_id ] ) ? $completed[ $course_id ] : array();

    $done_count = 0;
    foreach ( $chapters as $ch ) {
        if ( in_array( $ch['id'], $course_done, true ) ) {
            $done_count++;
        }
    }

    $percent = ( $total > 0 ) ? (int) round( ( $done_count / $total ) * 100 ) : 0;

    return array(
        'total'     => $total,
        'completed' => $done_count,
        'percent'   => $percent,
        'is_done'   => ( $total > 0 && $done_count >= $total ),
        'done_ids'  => $course_done,
    );
}

function mc_lms_get_or_issue_certificate( $user_id, $course_id, $force_digital = false ) {
    $certs = get_user_meta( $user_id, '_mlms_certificates', true );
    if ( ! is_array( $certs ) ) {
        $certs = array();
    }
    if ( ! $force_digital && ! empty( $certs[ $course_id ] ) ) {
        return $certs[ $course_id ];
    }

    $options = mc_lms_get_options();
    $code    = ! empty( $certs[ $course_id ]['code'] )
        ? $certs[ $course_id ]['code']
        : strtoupper( $options['cert_prefix'] . $course_id . '-' . $user_id . '-' . wp_generate_password( 5, false, false ) );
    $record  = array(
        'code'      => $code,
        'issued_at' => current_time( 'F j, Y' ),
        'type'      => 'digital',
    );
    $certs[ $course_id ] = $record;
    update_user_meta( $user_id, '_mlms_certificates', $certs );
    return $record;
}

function mc_lms_issue_custom_certificate( $user_id, $course_id, $attachment_id ) {
    $file_url = wp_get_attachment_url( $attachment_id );
    if ( ! $file_url ) {
        return false;
    }
    $certs = get_user_meta( $user_id, '_mlms_certificates', true );
    if ( ! is_array( $certs ) ) {
        $certs = array();
    }
    $options = mc_lms_get_options();
    $code    = ! empty( $certs[ $course_id ]['code'] )
        ? $certs[ $course_id ]['code']
        : strtoupper( $options['cert_prefix'] . $course_id . '-' . $user_id . '-' . wp_generate_password( 5, false, false ) );

    $record = array(
        'code'      => $code,
        'issued_at' => current_time( 'F j, Y' ),
        'type'      => 'custom',
        'file_id'   => (int) $attachment_id,
        'file_url'  => $file_url,
        'file_mime' => (string) get_post_mime_type( $attachment_id ),
    );
    $certs[ $course_id ] = $record;
    update_user_meta( $user_id, '_mlms_certificates', $certs );

    $reqs = get_user_meta( $user_id, '_mlms_cert_requests', true );
    if ( ! is_array( $reqs ) ) {
        $reqs = array();
    }
    $reqs[ $course_id ] = array(
        'status'       => 'approved',
        'requested_at' => isset( $reqs[ $course_id ]['requested_at'] ) ? $reqs[ $course_id ]['requested_at'] : current_time( 'Y-m-d H:i' ),
        'approved_at'  => current_time( 'Y-m-d H:i' ),
    );
    update_user_meta( $user_id, '_mlms_cert_requests', $reqs );

    $user = get_userdata( $user_id );
    if ( $user && is_email( $user->user_email ) ) {
        $course_title = get_the_title( $course_id );
        wp_mail(
            $user->user_email,
            '[' . $options['org_name'] . '] Your Certificate is Ready!',
            "Hi {$user->display_name},\n\nYour Certificate of Completion for \"{$course_title}\" has been uploaded and approved.\nCertificate ID: {$record['code']}\n\nSign in to the eLearning Portal to view or download your certificate.\n"
        );
    }

    return $record;
}

/* =========================================================================
 * ADMIN: Submenus under eLearning Courses + Course Details & Chapters Boxes
 * ========================================================================= */

function mc_lms_get_pending_cert_requests() {
    $users = get_users(
        array(
            'number'     => 250,
            'meta_query' => array(
                array( 'key' => '_mlms_cert_requests', 'compare' => 'EXISTS' ),
            ),
        )
    );
    $pending = array();
    foreach ( $users as $user ) {
        $reqs = get_user_meta( $user->ID, '_mlms_cert_requests', true );
        if ( ! is_array( $reqs ) ) {
            continue;
        }
        foreach ( $reqs as $cid => $req ) {
            if ( ! is_array( $req ) || ( $req['status'] ?? '' ) !== 'requested' ) {
                continue;
            }
            $course_title = get_the_title( (int) $cid );
            if ( ! $course_title ) {
                continue;
            }
            $pending[] = array(
                'user_id'      => $user->ID,
                'name'         => $user->display_name,
                'email'        => $user->user_email,
                'course_id'    => (int) $cid,
                'course_title' => $course_title,
                'requested_at' => $req['requested_at'] ?? '',
                'approve_url'  => wp_nonce_url(
                    admin_url( 'edit.php?post_type=mc_elearning&page=mc-lms-progress&mc_lms_approve_uid=' . $user->ID . '&mc_lms_cid=' . (int) $cid ),
                    'mc_lms_admin_act'
                ),
            );
        }
    }
    return $pending;
}

function mc_lms_register_dashboard_widget() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    $pending = mc_lms_get_pending_cert_requests();
    $badge   = count( $pending ) > 0 ? ' (' . count( $pending ) . ' Pending)' : '';
    wp_add_dashboard_widget(
        'mc_lms_cert_requests_widget',
        'eLearning Certificate Requests' . $badge,
        'mc_lms_render_dashboard_widget'
    );
}
add_action( 'wp_dashboard_setup', 'mc_lms_register_dashboard_widget' );

function mc_lms_render_dashboard_widget() {
    $pending  = mc_lms_get_pending_cert_requests();
    $page_url = admin_url( 'edit.php?post_type=mc_elearning&page=mc-lms-progress' );
    if ( empty( $pending ) ) {
        echo '<p style="margin:0 0 10px;color:#475569;">No pending certificate requests right now.</p>';
        echo '<a href="' . esc_url( $page_url ) . '" class="button button-secondary">View All Student Progress &rarr;</a>';
        return;
    }
    echo '<table class="widefat striped" style="margin-bottom:10px;"><thead><tr><th>Student</th><th>Course</th><th>Action</th></tr></thead><tbody>';
    foreach ( $pending as $item ) {
        echo '<tr>';
        echo '<td><strong>' . esc_html( $item['name'] ) . '</strong><br><small>' . esc_html( $item['email'] ) . '</small></td>';
        echo '<td>' . esc_html( $item['course_title'] ) . '<br><small style="color:#64748B;">' . esc_html( $item['requested_at'] ) . '</small></td>';
        echo '<td><a href="' . esc_url( $item['approve_url'] ) . '" class="button button-primary button-small">Approve</a></td>';
        echo '</tr>';
    }
    echo '</tbody></table>';
    echo '<a href="' . esc_url( $page_url ) . '" class="button button-secondary">Open Student Progress &rarr;</a>';
}

function mc_lms_admin_menus() {
    $pending_count = count( mc_lms_get_pending_cert_requests() );
    $progress_lbl  = $pending_count > 0
        ? 'Student Progress <span class="awaiting-mod count-' . (int) $pending_count . '"><span class="pending-count">' . (int) $pending_count . '</span></span>'
        : 'Student Progress';

    add_submenu_page(
        'edit.php?post_type=mc_elearning',
        'Student Progress & Certificate Requests',
        $progress_lbl,
        'manage_options',
        'mc-lms-progress',
        'mc_lms_render_progress_page'
    );

    add_submenu_page(
        'edit.php?post_type=mc_elearning',
        'LMS & Certificate Settings',
        'LMS Settings',
        'manage_options',
        'mc-lms-settings',
        'mc_lms_render_settings_page'
    );
}
add_action( 'admin_menu', 'mc_lms_admin_menus', 30 );

function mc_lms_register_settings() {
    register_setting( 'mlms_settings_group', 'mlms_options', 'mc_lms_sanitize_options' );
}
add_action( 'admin_init', 'mc_lms_register_settings' );

function mc_lms_sanitize_options( $input ) {
    $defaults = mc_lms_get_default_options();
    $clean    = array();

    $clean['org_name']        = isset( $input['org_name'] ) ? sanitize_text_field( $input['org_name'] ) : $defaults['org_name'];
    $clean['signatory_name']  = isset( $input['signatory_name'] ) ? sanitize_text_field( $input['signatory_name'] ) : $defaults['signatory_name'];
    $clean['signatory_title'] = isset( $input['signatory_title'] ) ? sanitize_text_field( $input['signatory_title'] ) : $defaults['signatory_title'];
    $clean['cert_prefix']     = isset( $input['cert_prefix'] ) ? sanitize_text_field( $input['cert_prefix'] ) : $defaults['cert_prefix'];
    $clean['accent_color']    = isset( $input['accent_color'] ) ? sanitize_hex_color( $input['accent_color'] ) : $defaults['accent_color'];
    if ( empty( $clean['accent_color'] ) ) {
        $clean['accent_color'] = $defaults['accent_color'];
    }
    $clean['disable_dl']      = ! empty( $input['disable_dl'] ) ? 1 : 0;
    $clean['lead_email']      = isset( $input['lead_email'] ) ? sanitize_email( $input['lead_email'] ) : '';

    return $clean;
}

function mc_lms_enqueue_admin_media( $hook ) {
    global $post_type;
    if ( ( 'post.php' === $hook || 'post-new.php' === $hook ) && in_array( $post_type, array( 'mc_elearning', 'mc_course' ), true ) ) {
        wp_enqueue_media();
    }
}
add_action( 'admin_enqueue_scripts', 'mc_lms_enqueue_admin_media' );

function mc_lms_add_meta_boxes() {
    add_meta_box(
        'mc_el_details_box',
        'eLearning Course Details (Overview, Info Grid & Pricing)',
        'mc_lms_render_elearning_details_box',
        'mc_elearning',
        'normal',
        'high'
    );

    add_meta_box(
        'mc_lms_chapters_box',
        'Course Chapters & Lessons (PDF, Video, Image & Public/Free)',
        'mc_lms_render_chapters_meta_box',
        array( 'mc_elearning', 'mc_course' ),
        'normal',
        'default'
    );

    add_meta_box(
        'mlms_course_lms_toggle',
        'Online Learning Portal',
        'mc_lms_render_course_lms_meta_box',
        'mc_course',
        'side',
        'default'
    );
}
add_action( 'add_meta_boxes', 'mc_lms_add_meta_boxes' );

function mc_lms_render_course_lms_meta_box( $post ) {
    $is_free  = get_post_meta( $post->ID, '_mlms_is_free_course', true );
    $chapters = mc_lms_get_course_chapters( $post->ID );
    ?>
    <label style="display:flex;align-items:flex-start;gap:8px;cursor:pointer;">
        <input type="checkbox" name="mlms_is_free_course" value="1" <?php checked( '1', $is_free ); ?> />
        <span><strong>Also show in eLearning Portal</strong><br><small>Optional — or create dedicated courses under <strong>eLearning Courses</strong>.</small></span>
    </label>
    <p style="margin-top:10px;color:#555;font-size:12px;">Chapters added: <strong><?php echo esc_html( count( $chapters ) ); ?></strong></p>
    <?php
}

function mc_lms_render_elearning_details_box( $post ) {
    wp_nonce_field( 'mlms_save_course_lms', 'mlms_course_lms_nonce' );
    $m = mc_lms_get_course_meta( $post->ID );
    ?>
    <table class="form-table">
        <tr>
            <th><label for="mc_el_badge">Top Badge</label></th>
            <td><input type="text" id="mc_el_badge" name="mc_el[badge]" value="<?php echo esc_attr( $m['badge'] ); ?>" class="regular-text" placeholder="e.g. FREE ONLINE or BESTSELLER" /></td>
        </tr>
        <tr>
            <th><label for="mc_el_category">Category Label</label></th>
            <td><input type="text" id="mc_el_category" name="mc_el[category]" value="<?php echo esc_attr( $m['category'] ); ?>" class="regular-text" placeholder="e.g. HEALTH &amp; SOCIAL CARE" /></td>
        </tr>
        <tr>
            <th><label for="mc_el_duration">Duration</label></th>
            <td><input type="text" id="mc_el_duration" name="mc_el[duration]" value="<?php echo esc_attr( $m['duration'] ); ?>" class="regular-text" placeholder="e.g. 15 hr or Self-Paced" /></td>
        </tr>
        <tr>
            <th><label for="mc_el_study">Study Method</label></th>
            <td><input type="text" id="mc_el_study" name="mc_el[study_method]" value="<?php echo esc_attr( $m['study_method'] ); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="mc_el_awarding">Awarding Body</label></th>
            <td><input type="text" id="mc_el_awarding" name="mc_el[awarding]" value="<?php echo esc_attr( $m['awarding'] ); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="mc_el_assessment">Assessment</label></th>
            <td><input type="text" id="mc_el_assessment" name="mc_el[assessment]" value="<?php echo esc_attr( $m['assessment'] ); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="mc_el_tutor">Tutor Support</label></th>
            <td><input type="text" id="mc_el_tutor" name="mc_el[tutor]" value="<?php echo esc_attr( $m['tutor'] ); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="mc_el_level">Level &amp; Award</label></th>
            <td><input type="text" id="mc_el_level" name="mc_el[level]" value="<?php echo esc_attr( $m['level'] ); ?>" class="regular-text" /></td>
        </tr>
        <tr>
            <th><label for="mc_el_price">Price (£) / 0 for Free</label></th>
            <td>
                <input type="text" id="mc_el_price" name="mc_el[price]" value="<?php echo esc_attr( $m['price'] ); ?>" style="width:120px;" />
                &nbsp; Old Price (£): <input type="text" name="mc_el[old_price]" value="<?php echo esc_attr( $m['old_price'] ); ?>" style="width:120px;" placeholder="Optional" />
            </td>
        </tr>
        <tr>
            <th><label for="mc_el_pay_url">Payment / PayPal Link (If Paid)</label></th>
            <td>
                <input type="url" id="mc_el_pay_url" name="mc_el[pay_url]" value="<?php echo esc_attr( $m['pay_url'] ); ?>" class="large-text" placeholder="Leave blank for Free courses (no seat booking)" />
            </td>
        </tr>
        <tr>
            <th><label for="mc_el_video">Intro Video URL (YouTube / MP4)</label></th>
            <td><input type="url" id="mc_el_video" name="mc_el[intro_video]" value="<?php echo esc_attr( $m['intro_video'] ); ?>" class="large-text" placeholder="https://www.youtube.com/watch?v=..." /></td>
        </tr>
        <tr>
            <th><label for="mc_el_glance">Course At A Glance (1 per line)</label></th>
            <td><textarea id="mc_el_glance" name="mc_el[glance]" rows="3" class="large-text"><?php echo esc_textarea( $m['glance'] ); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="mc_el_learn">What You'll Learn (1 per line)</label></th>
            <td><textarea id="mc_el_learn" name="mc_el[learn]" rows="4" class="large-text" placeholder="One learning outcome per line..."><?php echo esc_textarea( $m['learn'] ); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="mc_el_req">Requirements &amp; Prerequisites (1 per line)</label></th>
            <td><textarea id="mc_el_req" name="mc_el[requirements]" rows="3" class="large-text"><?php echo esc_textarea( $m['requirements'] ); ?></textarea></td>
        </tr>
        <tr>
            <th><label for="mc_el_faqs">Course FAQs (Question | Answer per line)</label></th>
            <td><textarea id="mc_el_faqs" name="mc_el[faqs]" rows="3" class="large-text" placeholder="Do I get a certificate? | Yes, upon 100% completion and admin approval."><?php echo esc_textarea( $m['faqs'] ); ?></textarea></td>
        </tr>
    </table>
    <?php
}

function mc_lms_render_chapters_meta_box( $post ) {
    if ( 'mc_course' === $post->post_type ) {
        wp_nonce_field( 'mlms_save_course_lms', 'mlms_course_lms_nonce' );
    }
    $chapters = mc_lms_get_course_chapters( $post->ID );
    ?>
    <p class="description" style="margin-bottom:12px;">
        Add chapters directly inside this course. Choose <strong>Public (Open Preview)</strong> so visitors can read immediately, or <strong>Free (Requires Registration)</strong> to unlock sequentially after email verification.
    </p>

    <div id="mc-lms-chapters-list" style="display:flex;flex-direction:column;gap:12px;">
        <?php
        if ( ! empty( $chapters ) ) :
            foreach ( $chapters as $idx => $ch ) :
                mc_lms_render_chapter_row( $idx, $ch );
            endforeach;
        endif;
        ?>
    </div>

    <p style="margin-top:14px;">
        <button type="button" class="button button-primary" id="mc-lms-add-chapter">+ Add Chapter / Lesson</button>
    </p>

    <template id="mc-lms-chapter-template">
        <?php
        mc_lms_render_chapter_row(
            '__INDEX__',
            array(
                'id'        => '__CHID__',
                'title'     => '',
                'access'    => 'free',
                'duration'  => '15 min',
                'pdf_url'   => '',
                'video_url' => '',
                'image_url' => '',
                'notes'     => '',
            )
        );
        ?>
    </template>

    <script>
    jQuery(function($){
        var list = $('#mc-lms-chapters-list');
        var nextIndex = list.children('.mc-lms-chapter-row').length;

        function bindRowEvents(row) {
            row.find('.mc-lms-remove-ch').on('click', function(){
                if (confirm('Remove this chapter?')) row.remove();
            });
            row.find('.mc-lms-move-up').on('click', function(){
                var prev = row.prev('.mc-lms-chapter-row');
                if (prev.length) row.insertBefore(prev);
            });
            row.find('.mc-lms-move-down').on('click', function(){
                var next = row.next('.mc-lms-chapter-row');
                if (next.length) row.insertAfter(next);
            });
            function attachMedia(btnCls, inputCls, title, libType) {
                row.find(btnCls).on('click', function(e){
                    e.preventDefault();
                    var input = row.find(inputCls);
                    var frame = wp.media({
                        title: title,
                        button: { text: 'Use Selected File' },
                        library: { type: libType },
                        multiple: false
                    });
                    frame.on('select', function(){
                        var att = frame.state().get('selection').first().toJSON();
                        input.val(att.url);
                    });
                    frame.open();
                });
            }
            attachMedia('.mc-lms-upload-pdf', '.mc-lms-pdf-input', 'Select or Upload Chapter PDF', 'application/pdf');
            attachMedia('.mc-lms-upload-video', '.mc-lms-video-input', 'Select or Upload Chapter Video', 'video');
            attachMedia('.mc-lms-upload-image', '.mc-lms-image-input', 'Select or Upload Chapter Image', 'image');
        }

        list.children('.mc-lms-chapter-row').each(function(){ bindRowEvents($(this)); });

        $('#mc-lms-add-chapter').on('click', function(){
            var tpl = $('#mc-lms-chapter-template').html();
            var uniqueId = 'ch_' + Date.now() + '_' + nextIndex;
            tpl = tpl.replace(/__INDEX__/g, nextIndex).replace(/__CHID__/g, uniqueId);
            var row = $(tpl);
            list.append(row);
            bindRowEvents(row);
            nextIndex++;
        });
    });
    </script>
    <?php
}

function mc_lms_render_chapter_row( $idx, $ch ) {
    ?>
    <div class="mc-lms-chapter-row" style="background:#f9fafb;border:1px solid #d1d5db;border-radius:8px;padding:14px;">
        <input type="hidden" name="mc_lms_chapters[<?php echo esc_attr( $idx ); ?>][id]" value="<?php echo esc_attr( $ch['id'] ); ?>" />
        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:10px;flex-wrap:wrap;">
            <strong>Chapter / Lesson</strong>
            <div style="display:flex;gap:6px;">
                <button type="button" class="button button-small mc-lms-move-up" title="Move Up">↑</button>
                <button type="button" class="button button-small mc-lms-move-down" title="Move Down">↓</button>
                <button type="button" class="button button-small mc-lms-remove-ch" style="color:#b91c1c;">Remove</button>
            </div>
        </div>
        <div style="display:grid;grid-template-columns:2fr 1fr 0.7fr;gap:12px;margin-bottom:10px;">
            <div>
                <label style="display:block;font-weight:600;margin-bottom:4px;">Chapter Title *</label>
                <input type="text" name="mc_lms_chapters[<?php echo esc_attr( $idx ); ?>][title]" value="<?php echo esc_attr( $ch['title'] ); ?>" class="widefat" placeholder="e.g. Module 1: Foundations of Phlebotomy" />
            </div>
            <div>
                <label style="display:block;font-weight:600;margin-bottom:4px;">Access Mode</label>
                <select name="mc_lms_chapters[<?php echo esc_attr( $idx ); ?>][access]" class="widefat">
                    <option value="free" <?php selected( 'free', $ch['access'] ); ?>>Free (Requires Registration)</option>
                    <option value="public" <?php selected( 'public', $ch['access'] ); ?>>Public (Open Preview)</option>
                </select>
            </div>
            <div>
                <label style="display:block;font-weight:600;margin-bottom:4px;">Duration</label>
                <input type="text" name="mc_lms_chapters[<?php echo esc_attr( $idx ); ?>][duration]" value="<?php echo esc_attr( $ch['duration'] ); ?>" class="widefat" placeholder="15 min" />
            </div>
        </div>
        <div style="margin-bottom:10px;">
            <label style="display:block;font-weight:600;margin-bottom:4px;">PDF File URL (Optional)</label>
            <div style="display:flex;gap:8px;">
                <input type="url" name="mc_lms_chapters[<?php echo esc_attr( $idx ); ?>][pdf_url]" value="<?php echo esc_attr( $ch['pdf_url'] ); ?>" class="widefat mc-lms-pdf-input" placeholder="https://.../chapter.pdf" />
                <button type="button" class="button button-secondary mc-lms-upload-pdf">Upload / Select PDF</button>
            </div>
        </div>
        <div style="margin-bottom:10px;">
            <label style="display:block;font-weight:600;margin-bottom:4px;">Video URL (YouTube, Vimeo, or MP4 — Optional)</label>
            <div style="display:flex;gap:8px;">
                <input type="url" name="mc_lms_chapters[<?php echo esc_attr( $idx ); ?>][video_url]" value="<?php echo esc_attr( $ch['video_url'] ); ?>" class="widefat mc-lms-video-input" placeholder="https://youtube.com/... or MP4 URL" />
                <button type="button" class="button button-secondary mc-lms-upload-video">Upload / Select Video</button>
            </div>
        </div>
        <div style="margin-bottom:10px;">
            <label style="display:block;font-weight:600;margin-bottom:4px;">Chapter Image (Optional)</label>
            <div style="display:flex;gap:8px;">
                <input type="url" name="mc_lms_chapters[<?php echo esc_attr( $idx ); ?>][image_url]" value="<?php echo esc_attr( $ch['image_url'] ); ?>" class="widefat mc-lms-image-input" placeholder="https://.../image.jpg" />
                <button type="button" class="button button-secondary mc-lms-upload-image">Upload / Select Image</button>
            </div>
        </div>
        <div>
            <label style="display:block;font-weight:600;margin-bottom:4px;">Chapter Notes (Optional)</label>
            <textarea name="mc_lms_chapters[<?php echo esc_attr( $idx ); ?>][notes]" rows="2" class="widefat" placeholder="Brief summary or instructions for students..."><?php echo esc_textarea( $ch['notes'] ); ?></textarea>
        </div>
    </div>
    <?php
}

function mc_lms_save_course_lms_meta( $post_id ) {
    if ( ! isset( $_POST['mlms_course_lms_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mlms_course_lms_nonce'] ) ), 'mlms_save_course_lms' ) ) {
        return;
    }
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( 'mc_course' === get_post_type( $post_id ) ) {
        $is_free = ! empty( $_POST['mlms_is_free_course'] ) ? '1' : '0';
        update_post_meta( $post_id, '_mlms_is_free_course', $is_free );
    }

    if ( ! empty( $_POST['mc_el'] ) && is_array( $_POST['mc_el'] ) ) {
        $raw_el = wp_unslash( $_POST['mc_el'] );
        $text_keys = array( 'badge', 'category', 'level', 'duration', 'study_method', 'awarding', 'assessment', 'tutor', 'price', 'old_price' );
        foreach ( $text_keys as $k ) {
            if ( isset( $raw_el[ $k ] ) ) {
                update_post_meta( $post_id, '_mc_el_' . $k, sanitize_text_field( $raw_el[ $k ] ) );
            }
        }
        if ( isset( $raw_el['intro_video'] ) ) {
            update_post_meta( $post_id, '_mc_el_intro_video', esc_url_raw( $raw_el['intro_video'] ) );
        }
        if ( isset( $raw_el['pay_url'] ) ) {
            update_post_meta( $post_id, '_mc_el_pay_url', esc_url_raw( $raw_el['pay_url'] ) );
        }
        $area_keys = array( 'glance', 'learn', 'requirements', 'faqs' );
        foreach ( $area_keys as $k ) {
            if ( isset( $raw_el[ $k ] ) ) {
                update_post_meta( $post_id, '_mc_el_' . $k, sanitize_textarea_field( $raw_el[ $k ] ) );
            }
        }
    }

    $clean_chapters = array();
    if ( ! empty( $_POST['mc_lms_chapters'] ) && is_array( $_POST['mc_lms_chapters'] ) ) {
        foreach ( $_POST['mc_lms_chapters'] as $idx => $raw ) {
            $title = isset( $raw['title'] ) ? sanitize_text_field( wp_unslash( $raw['title'] ) ) : '';
            if ( '' === $title ) {
                continue;
            }
            $clean_chapters[] = array(
                'id'        => ! empty( $raw['id'] ) ? sanitize_key( wp_unslash( $raw['id'] ) ) : 'ch_' . ( $idx + 1 ),
                'title'     => $title,
                'access'    => ( isset( $raw['access'] ) && 'public' === $raw['access'] ) ? 'public' : 'free',
                'duration'  => isset( $raw['duration'] ) ? sanitize_text_field( wp_unslash( $raw['duration'] ) ) : '15 min',
                'pdf_url'   => isset( $raw['pdf_url'] ) ? esc_url_raw( wp_unslash( $raw['pdf_url'] ) ) : '',
                'video_url' => isset( $raw['video_url'] ) ? esc_url_raw( wp_unslash( $raw['video_url'] ) ) : '',
                'image_url' => isset( $raw['image_url'] ) ? esc_url_raw( wp_unslash( $raw['image_url'] ) ) : '',
                'notes'     => isset( $raw['notes'] ) ? wp_kses_post( wp_unslash( $raw['notes'] ) ) : '',
            );
        }
    }
    update_post_meta( $post_id, '_mc_lms_chapters', $clean_chapters );
}
add_action( 'save_post_mc_elearning', 'mc_lms_save_course_lms_meta' );
add_action( 'save_post_mc_course', 'mc_lms_save_course_lms_meta' );

/**
 * Show Course Type (Free/Paid), Chapters & Enrolled Count in WP Admin -> eLearning Courses.
 */
function mc_lms_elearning_columns( $columns ) {
    $new = array();
    foreach ( $columns as $k => $v ) {
        $new[ $k ] = $v;
        if ( 'title' === $k ) {
            $new['mc_el_type']     = 'Type / Price';
            $new['mc_el_chapters'] = 'Chapters';
            $new['mc_el_students'] = 'Enrolled';
        }
    }
    return $new;
}
add_filter( 'manage_mc_elearning_posts_columns', 'mc_lms_elearning_columns' );

function mc_lms_elearning_column_content( $column, $post_id ) {
    if ( 'mc_el_type' === $column ) {
        $m = mc_lms_get_course_meta( $post_id );
        if ( '' === $m['price'] || '0' === $m['price'] ) {
            echo '<span style="color:#059669;font-weight:700;">Free (Email Verified)</span>';
        } else {
            echo '<strong style="color:#0F172A;">Paid (£' . esc_html( number_format( (float) $m['price'], 2 ) ) . ')</strong>';
        }
    } elseif ( 'mc_el_chapters' === $column ) {
        echo '<strong>' . esc_html( count( mc_lms_get_course_chapters( $post_id ) ) ) . '</strong>';
    } elseif ( 'mc_el_students' === $column ) {
        $users = get_users( array( 'meta_key' => '_mlms_enrolled_courses', 'fields' => 'ID' ) );
        $cnt   = 0;
        foreach ( $users as $uid ) {
            $enr = get_user_meta( $uid, '_mlms_enrolled_courses', true );
            if ( is_array( $enr ) && in_array( (int) $post_id, $enr, true ) ) {
                $cnt++;
            }
        }
        echo '<strong>' . esc_html( $cnt ) . '</strong>';
    }
}
add_action( 'manage_mc_elearning_posts_custom_column', 'mc_lms_elearning_column_content', 10, 2 );

function mc_lms_handle_admin_actions() {
    if ( ! is_admin() || empty( $_GET['page'] ) || 'mc-lms-progress' !== $_GET['page'] ) {
        return;
    }
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }

    if ( ! empty( $_GET['mc_lms_toggle_uid'] ) && ! empty( $_GET['_wpnonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'mc_lms_admin_act' ) ) {
        $uid = (int) $_GET['mc_lms_toggle_uid'];
        $cur = get_user_meta( $uid, '_mlms_active', true );
        update_user_meta( $uid, '_mlms_active', ( '0' === $cur ) ? '1' : '0' );
        wp_safe_redirect( admin_url( 'edit.php?post_type=mc_elearning&page=mc-lms-progress&mc_msg=toggled' ) );
        exit;
    }

    if ( ! empty( $_GET['mc_lms_verify_uid'] ) && ! empty( $_GET['_wpnonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'mc_lms_admin_act' ) ) {
        $uid = (int) $_GET['mc_lms_verify_uid'];
        update_user_meta( $uid, '_mlms_verified', '1' );
        delete_user_meta( $uid, '_mlms_verify_token' );
        wp_safe_redirect( admin_url( 'edit.php?post_type=mc_elearning&page=mc-lms-progress&mc_msg=verified' ) );
        exit;
    }

    if ( ! empty( $_POST['mc_lms_action'] ) && 'assign_custom_cert' === $_POST['mc_lms_action'] && ! empty( $_POST['_wpnonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'mc_lms_admin_act' ) ) {
        $uid = ! empty( $_POST['mc_lms_uid'] ) ? (int) $_POST['mc_lms_uid'] : 0;
        $cid = ! empty( $_POST['mc_lms_cid'] ) ? (int) $_POST['mc_lms_cid'] : 0;
        if ( $uid && $cid ) {
            $att_id = ! empty( $_POST['mc_cert_media_id'] ) ? (int) $_POST['mc_cert_media_id'] : 0;
            if ( ! empty( $_FILES['mc_cert_file']['name'] ) ) {
                require_once ABSPATH . 'wp-admin/includes/file.php';
                require_once ABSPATH . 'wp-admin/includes/media.php';
                require_once ABSPATH . 'wp-admin/includes/image.php';
                $uploaded_id = media_handle_upload( 'mc_cert_file', 0 );
                if ( ! is_wp_error( $uploaded_id ) ) {
                    $att_id = (int) $uploaded_id;
                }
            }
            if ( $att_id > 0 && mc_lms_issue_custom_certificate( $uid, $cid, $att_id ) ) {
                wp_safe_redirect( admin_url( 'edit.php?post_type=mc_elearning&page=mc-lms-progress&mc_msg=approved_custom' ) );
                exit;
            }
        }
        wp_safe_redirect( admin_url( 'edit.php?post_type=mc_elearning&page=mc-lms-progress&mc_msg=upload_err' ) );
        exit;
    }

    if ( ! empty( $_GET['mc_lms_approve_uid'] ) && ! empty( $_GET['mc_lms_cid'] ) && ! empty( $_GET['_wpnonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'mc_lms_admin_act' ) ) {
        $uid           = (int) $_GET['mc_lms_approve_uid'];
        $cid           = (int) $_GET['mc_lms_cid'];
        $force_digital = ! empty( $_GET['mc_lms_digital'] );
        $cert          = mc_lms_get_or_issue_certificate( $uid, $cid, $force_digital );

        $reqs = get_user_meta( $uid, '_mlms_cert_requests', true );
        if ( ! is_array( $reqs ) ) $reqs = array();
        $reqs[ $cid ] = array(
            'status'       => 'approved',
            'requested_at' => isset( $reqs[ $cid ]['requested_at'] ) ? $reqs[ $cid ]['requested_at'] : current_time( 'Y-m-d H:i' ),
            'approved_at'  => current_time( 'Y-m-d H:i' ),
        );
        update_user_meta( $uid, '_mlms_cert_requests', $reqs );

        $user    = get_userdata( $uid );
        $options = mc_lms_get_options();
        if ( $user && is_email( $user->user_email ) ) {
            $course_title = get_the_title( $cid );
            wp_mail(
                $user->user_email,
                '[' . $options['org_name'] . '] Your Certificate is Approved!',
                "Hi {$user->display_name},\n\nYour Certificate of Completion for \"{$course_title}\" has been approved.\nCertificate ID: {$cert['code']}\n\nSign in to the eLearning Portal to view, print, or save it as PDF.\n"
            );
        }

        wp_safe_redirect( admin_url( 'edit.php?post_type=mc_elearning&page=mc-lms-progress&mc_msg=approved' ) );
        exit;
    }

    if ( ! empty( $_GET['mc_lms_create_test'] ) && ! empty( $_GET['_wpnonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'mc_lms_admin_act' ) ) {
        $existing = get_page_by_path( 'elearning-course-test' );
        if ( ! $existing ) {
            wp_insert_post(
                array(
                    'post_type'    => 'page',
                    'post_status'  => 'publish',
                    'post_title'   => 'eLearning Course Test',
                    'post_name'    => 'elearning-course-test',
                    'post_content' => '[maxis_lms_portal]',
                )
            );
        }
        wp_safe_redirect( admin_url( 'edit.php?post_type=mc_elearning&page=mc-lms-progress&mc_msg=test_created' ) );
        exit;
    }
}
add_action( 'admin_init', 'mc_lms_handle_admin_actions' );

function mc_lms_handle_csv_export() {
    if ( ! is_admin() || empty( $_GET['page'] ) || 'mc-lms-progress' !== $_GET['page'] || empty( $_GET['mc_lms_export'] ) || 'csv' !== $_GET['mc_lms_export'] ) {
        return;
    }
    if ( ! current_user_can( 'manage_options' ) || ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'mc_lms_export_csv' ) ) {
        wp_die( 'Unauthorized' );
    }

    $courses    = get_posts( array( 'post_type' => array( 'mc_elearning', 'mc_course' ), 'post_status' => 'publish', 'posts_per_page' => -1 ) );
    $course_map = array();
    foreach ( $courses as $c ) {
        $course_map[ $c->ID ] = $c->post_title;
    }

    $users = get_users(
        array(
            'number'     => 500,
            'orderby'    => 'registered',
            'order'      => 'DESC',
            'meta_query' => array(
                'relation' => 'OR',
                array( 'key' => '_mlms_phone', 'compare' => 'EXISTS' ),
                array( 'key' => '_mlms_enrolled_courses', 'compare' => 'EXISTS' ),
            ),
        )
    );

    header( 'Content-Type: text/csv; charset=utf-8' );
    header( 'Content-Disposition: attachment; filename=elearning-student-leads-' . gmdate( 'Y-m-d' ) . '.csv' );
    $out = fopen( 'php://output', 'w' );
    fputcsv( $out, array( 'Registered Date', 'Student Name', 'Email', 'Phone', 'Verified', 'Status', 'Course', 'Progress', 'Certificate ID' ) );

    foreach ( $users as $user ) {
        $phone    = get_user_meta( $user->ID, '_mlms_phone', true );
        $ver      = ( '0' !== get_user_meta( $user->ID, '_mlms_verified', true ) ) ? 'Verified' : 'Pending';
        $act      = ( '0' !== get_user_meta( $user->ID, '_mlms_active', true ) ) ? 'Active' : 'Deactivated';
        $enrolled = get_user_meta( $user->ID, '_mlms_enrolled_courses', true );
        $certs    = get_user_meta( $user->ID, '_mlms_certificates', true );
        if ( ! is_array( $enrolled ) || empty( $enrolled ) ) {
            fputcsv( $out, array( $user->user_registered, $user->display_name, $user->user_email, $phone, $ver, $act, 'Registered (Not enrolled)', '0%', '' ) );
            continue;
        }
        foreach ( $enrolled as $cid ) {
            $cname = isset( $course_map[ $cid ] ) ? $course_map[ $cid ] : 'Course #' . $cid;
            $prog  = mc_lms_get_student_progress( $user->ID, $cid );
            $cert  = ( is_array( $certs ) && isset( $certs[ $cid ] ) ) ? $certs[ $cid ]['code'] : '';
            fputcsv( $out, array( $user->user_registered, $user->display_name, $user->user_email, $phone, $ver, $act, $cname, $prog['percent'] . '%', $cert ) );
        }
    }
    fclose( $out );
    exit;
}
add_action( 'admin_init', 'mc_lms_handle_csv_export' );

function mc_lms_render_admin_cert_controls( $uid, $cid, $cert = null, $req = null, $is_done = false ) {
    $approve_url = wp_nonce_url(
        admin_url( 'edit.php?post_type=mc_elearning&page=mc-lms-progress&mc_lms_approve_uid=' . (int) $uid . '&mc_lms_cid=' . (int) $cid . '&mc_lms_digital=1' ),
        'mc_lms_admin_act'
    );

    if ( $cert ) {
        $is_custom = ! empty( $cert['type'] ) && 'custom' === $cert['type'] && ! empty( $cert['file_url'] );
        echo '<span style="color:#0F766E;font-weight:600;">' . esc_html( $cert['code'] ) . '</span> ';
        if ( $is_custom ) {
            echo '<span style="background:#EEF2FF;color:#3730A3;padding:2px 6px;border-radius:4px;font-size:11px;font-weight:600;">Custom File</span>';
            echo '<br><a href="' . esc_url( $cert['file_url'] ) . '" target="_blank" rel="noopener" style="font-size:12px;">View Uploaded File &rarr;</a>';
        } else {
            echo '<span style="background:#ECFDF5;color:#065F46;padding:2px 6px;border-radius:4px;font-size:11px;font-weight:600;">System Digital</span>';
        }
        echo '<br><small>Issued ' . esc_html( $cert['issued_at'] ) . '</small>';
        echo '<details style="margin-top:6px;"><summary style="cursor:pointer;font-size:11.5px;color:#0C8870;font-weight:600;">Change / Upload PDF or Image</summary>';
    } elseif ( $req && 'requested' === ( $req['status'] ?? '' ) ) {
        echo '<span style="color:#B45309;font-weight:600;">⏳ Requested (' . esc_html( $req['requested_at'] ) . ')</span><br>';
        echo '<div style="margin-top:6px;display:flex;flex-direction:column;gap:6px;">';
        echo '<a href="' . esc_url( $approve_url ) . '" class="button button-primary button-small" style="text-align:center;">✓ Assign System Digital Certificate</a>';
    } elseif ( $is_done ) {
        echo '<em>100% — Awaiting claim</em><br>';
        echo '<div style="margin-top:6px;display:flex;flex-direction:column;gap:6px;">';
        echo '<a href="' . esc_url( $approve_url ) . '" class="button button-small" style="text-align:center;">Assign System Digital Certificate</a>';
    } else {
        echo '—';
        return;
    }
    ?>
    <form method="post" enctype="multipart/form-data" style="margin-top:4px;padding:8px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:6px;">
        <?php wp_nonce_field( 'mc_lms_admin_act' ); ?>
        <input type="hidden" name="mc_lms_action" value="assign_custom_cert" />
        <input type="hidden" name="mc_lms_uid" value="<?php echo esc_attr( (int) $uid ); ?>" />
        <input type="hidden" name="mc_lms_cid" value="<?php echo esc_attr( (int) $cid ); ?>" />
        <input type="hidden" name="mc_cert_media_id" class="mc-cert-media-id" value="" />
        <div style="font-size:11px;font-weight:600;color:#334155;margin-bottom:4px;">Or Upload Custom PDF / Image:</div>
        <input type="file" name="mc_cert_file" accept=".pdf,image/*" style="font-size:11px;max-width:210px;margin-bottom:5px;display:block;" />
        <div style="display:flex;gap:4px;flex-wrap:wrap;">
            <button type="submit" class="button button-secondary button-small">Upload &amp; Issue</button>
            <button type="button" class="button button-small mc-pick-cert-media">Media Library</button>
            <?php if ( $cert && ! empty( $cert['type'] ) && 'custom' === $cert['type'] ) : ?>
                <a href="<?php echo esc_url( $approve_url ); ?>" class="button button-small">Use System Digital</a>
            <?php endif; ?>
        </div>
    </form>
    <?php
    if ( $cert ) {
        echo '</details>';
    } else {
        echo '</div>';
    }
}

function mc_lms_render_progress_page() {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    wp_enqueue_media();
    $courses    = get_posts( array( 'post_type' => array( 'mc_elearning', 'mc_course' ), 'post_status' => 'publish', 'posts_per_page' => -1 ) );
    $course_map = array();
    foreach ( $courses as $c ) {
        $course_map[ $c->ID ] = $c->post_title;
    }

    $users = get_users(
        array(
            'number'     => 250,
            'orderby'    => 'registered',
            'order'      => 'DESC',
            'meta_query' => array(
                'relation' => 'OR',
                array( 'key' => '_mlms_phone', 'compare' => 'EXISTS' ),
                array( 'key' => '_mlms_enrolled_courses', 'compare' => 'EXISTS' ),
            ),
        )
    );
    $export_url      = wp_nonce_url( admin_url( 'edit.php?post_type=mc_elearning&page=mc-lms-progress&mc_lms_export=csv' ), 'mc_lms_export_csv' );
    $create_test_url = wp_nonce_url( admin_url( 'edit.php?post_type=mc_elearning&page=mc-lms-progress&mc_lms_create_test=1' ), 'mc_lms_admin_act' );
    $test_page       = get_page_by_path( 'elearning-course-test' );
    ?>
    <div class="wrap">
        <h1 style="display:flex;align-items:center;justify-content:space-between;max-width:1150px;gap:12px;flex-wrap:wrap;">
            <span>Student Leads, Profiles, Progress &amp; Certificate Requests</span>
            <span style="display:flex;gap:8px;">
                <?php if ( $test_page ) : ?>
                    <a href="<?php echo esc_url( get_permalink( $test_page->ID ) ); ?>" target="_blank" rel="noopener" class="button button-secondary">Open eLearning Test Page &rarr;</a>
                <?php else : ?>
                    <a href="<?php echo esc_url( $create_test_url ); ?>" class="button button-secondary">+ Create eLearning Test Page</a>
                <?php endif; ?>
                <a href="<?php echo esc_url( $export_url ); ?>" class="button button-primary">Download Leads (CSV)</a>
            </span>
        </h1>
        <?php if ( ! empty( $_GET['mc_msg'] ) ) : ?>
            <div class="notice notice-success is-dismissible"><p>
                <?php
                $m = sanitize_key( wp_unslash( $_GET['mc_msg'] ) );
                if ( 'toggled' === $m ) echo 'Student profile status updated.';
                elseif ( 'verified' === $m ) echo 'Student email marked as verified.';
                elseif ( 'approved' === $m ) echo 'System Digital Certificate approved, issued, and student notified by email!';
                elseif ( 'approved_custom' === $m ) echo 'Custom PDF/Image Certificate uploaded, assigned, and student notified by email!';
                elseif ( 'upload_err' === $m ) echo 'Please select a PDF or image file to upload.';
                elseif ( 'test_created' === $m ) echo 'eLearning Course Test page created at <code>/elearning-course-test/</code>!';
                ?>
            </p></div>
        <?php endif; ?>
        <?php
        $pending_reqs = mc_lms_get_pending_cert_requests();
        if ( ! empty( $pending_reqs ) ) :
            ?>
            <div style="background:#FFFBEB;border:1px solid #FCD34D;border-left:4px solid #D97706;border-radius:8px;padding:12px 16px;max-width:1150px;margin:14px 0;color:#92400E;">
                <strong>⏳ <?php echo esc_html( count( $pending_reqs ) ); ?> Pending Certificate Request(s):</strong>
                Assign a System Digital Certificate or upload a custom PDF/Image in the highlighted row(s) below.
            </div>
        <?php endif; ?>
        <?php if ( empty( $users ) ) : ?>
            <p>No students have registered yet.</p>
        <?php else : ?>
            <table class="widefat striped" style="max-width: 1150px; margin-top: 16px;">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Student Name</th>
                        <th>Email &amp; Verification</th>
                        <th>Phone</th>
                        <th>Profile Status</th>
                        <th>Course &amp; Progress</th>
                        <th>Certificate &amp; Requests</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ( $users as $user ) :
                        $phone      = get_user_meta( $user->ID, '_mlms_phone', true );
                        $verified   = get_user_meta( $user->ID, '_mlms_verified', true );
                        $active     = get_user_meta( $user->ID, '_mlms_active', true );
                        $is_active  = ( '0' !== $active );
                        $is_verif   = ( '0' !== $verified );
                        $enrolled   = get_user_meta( $user->ID, '_mlms_enrolled_courses', true );
                        $certs      = get_user_meta( $user->ID, '_mlms_certificates', true );
                        $reqs       = get_user_meta( $user->ID, '_mlms_cert_requests', true );
                        if ( ! is_array( $certs ) ) $certs = array();
                        if ( ! is_array( $reqs ) ) $reqs = array();

                        $toggle_url = wp_nonce_url( admin_url( 'edit.php?post_type=mc_elearning&page=mc-lms-progress&mc_lms_toggle_uid=' . $user->ID ), 'mc_lms_admin_act' );
                        $verify_url = wp_nonce_url( admin_url( 'edit.php?post_type=mc_elearning&page=mc-lms-progress&mc_lms_verify_uid=' . $user->ID ), 'mc_lms_admin_act' );

                        if ( ! is_array( $enrolled ) || empty( $enrolled ) ) :
                            ?>
                            <tr>
                                <td><?php echo esc_html( date_i18n( 'Y-m-d H:i', strtotime( $user->user_registered ) ) ); ?></td>
                                <td><strong><?php echo esc_html( $user->display_name ); ?></strong></td>
                                <td>
                                    <?php echo esc_html( $user->user_email ); ?><br>
                                    <?php if ( $is_verif ) : ?>
                                        <span style="color:#059669;font-size:12px;">✓ Verified</span>
                                    <?php else : ?>
                                        <span style="color:#D97706;font-size:12px;">⏳ Pending Email</span>
                                        <a href="<?php echo esc_url( $verify_url ); ?>" style="font-size:11px;margin-left:4px;">Verify</a>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo esc_html( $phone ?: '—' ); ?></td>
                                <td>
                                    <span style="color:<?php echo $is_active ? '#059669' : '#B91C1C'; ?>;font-weight:600;"><?php echo $is_active ? 'Active' : 'Deactivated'; ?></span><br>
                                    <a href="<?php echo esc_url( $toggle_url ); ?>" class="button button-small" style="margin-top:4px;"><?php echo $is_active ? 'Deactivate' : 'Activate'; ?></a>
                                </td>
                                <td><em>Registered (Not enrolled)</em><br><small>0%</small></td>
                                <td>—</td>
                            </tr>
                            <?php
                            continue;
                        endif;
                        foreach ( $enrolled as $cid ) :
                            if ( ! isset( $course_map[ $cid ] ) ) continue;
                            $prog        = mc_lms_get_student_progress( $user->ID, $cid );
                            $cert        = isset( $certs[ $cid ] ) ? $certs[ $cid ] : null;
                            $req         = isset( $reqs[ $cid ] ) ? $reqs[ $cid ] : null;
                            $is_pending  = ( ! $cert && $req && 'requested' === ( $req['status'] ?? '' ) );
                            ?>
                            <tr<?php echo $is_pending ? ' style="background:#FFFBEB;"' : ''; ?>>
                                <td><?php echo esc_html( date_i18n( 'Y-m-d H:i', strtotime( $user->user_registered ) ) ); ?></td>
                                <td><strong><?php echo esc_html( $user->display_name ); ?></strong></td>
                                <td>
                                    <?php echo esc_html( $user->user_email ); ?><br>
                                    <?php if ( $is_verif ) : ?>
                                        <span style="color:#059669;font-size:12px;">✓ Verified</span>
                                    <?php else : ?>
                                        <span style="color:#D97706;font-size:12px;">⏳ Pending Email</span>
                                        <a href="<?php echo esc_url( $verify_url ); ?>" style="font-size:11px;margin-left:4px;">Verify</a>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo esc_html( $phone ?: '—' ); ?></td>
                                <td>
                                    <span style="color:<?php echo $is_active ? '#059669' : '#B91C1C'; ?>;font-weight:600;"><?php echo $is_active ? 'Active' : 'Deactivated'; ?></span><br>
                                    <a href="<?php echo esc_url( $toggle_url ); ?>" class="button button-small" style="margin-top:4px;"><?php echo $is_active ? 'Deactivate' : 'Activate'; ?></a>
                                </td>
                                <td>
                                    <strong><?php echo esc_html( $course_map[ $cid ] ); ?></strong><br>
                                    <small><?php echo esc_html( $prog['completed'] . ' / ' . $prog['total'] . ' (' . $prog['percent'] . '%)' ); ?></small>
                                </td>
                                <td>
                                    <?php mc_lms_render_admin_cert_controls( $user->ID, $cid, $cert, $req, $prog['is_done'] ); ?>
                                </td>
                            </tr>
                            <?php
                        endforeach;
                    endforeach;
                    ?>
                </tbody>
            </table>
        <?php endif; ?>
        <script>
        jQuery(function($){
            $(document).on('click', '.mc-pick-cert-media', function(e){
                e.preventDefault();
                var $form = $(this).closest('form');
                var frame = wp.media({
                    title: 'Select Student Certificate (PDF or Image)',
                    button: { text: 'Use & Issue Certificate' },
                    multiple: false
                });
                frame.on('select', function(){
                    var att = frame.state().get('selection').first().toJSON();
                    $form.find('.mc-cert-media-id').val(att.id);
                    $form.trigger('submit');
                });
                frame.open();
            });
        });
        </script>
    </div>
    <?php
}

function mc_lms_render_settings_page() {
    $options = mc_lms_get_options();
    ?>
    <div class="wrap">
        <h1>eLearning LMS &amp; Certificate Settings</h1>
        <div class="notice notice-info" style="padding:12px 16px;margin:14px 0;">
            <strong>Shortcodes:</strong>
            <code>[maxis_lms_portal]</code> (Courses Grid + Course Detail + Player) &nbsp;|&nbsp;
            <code>[maxis_lms_register]</code> (Student Login &amp; Registration)
        </div>
        <form method="post" action="options.php">
            <?php settings_fields( 'mlms_settings_group' ); ?>
            <table class="form-table">
                <tr>
                    <th><label for="mlms_org_name">Organization / Academy Name</label></th>
                    <td><input type="text" id="mlms_org_name" name="mlms_options[org_name]" value="<?php echo esc_attr( $options['org_name'] ); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th><label for="mlms_signatory_name">Certificate Signatory Name</label></th>
                    <td><input type="text" id="mlms_signatory_name" name="mlms_options[signatory_name]" value="<?php echo esc_attr( $options['signatory_name'] ); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th><label for="mlms_signatory_title">Signatory Title</label></th>
                    <td><input type="text" id="mlms_signatory_title" name="mlms_options[signatory_title]" value="<?php echo esc_attr( $options['signatory_title'] ); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th><label for="mlms_cert_prefix">Certificate ID Prefix</label></th>
                    <td><input type="text" id="mlms_cert_prefix" name="mlms_options[cert_prefix]" value="<?php echo esc_attr( $options['cert_prefix'] ); ?>" class="regular-text" /></td>
                </tr>
                <tr>
                    <th><label for="mlms_accent_color">Portal Accent Color</label></th>
                    <td><input type="color" id="mlms_accent_color" name="mlms_options[accent_color]" value="<?php echo esc_attr( $options['accent_color'] ); ?>" /></td>
                </tr>
                <tr>
                    <th>PDF Reader Toolbar</th>
                    <td>
                        <label>
                            <input type="checkbox" name="mlms_options[disable_dl]" value="1" <?php checked( 1, $options['disable_dl'] ); ?> />
                            Hide PDF download/print toolbar in browser viewer (read-only mode)
                        </label>
                    </td>
                </tr>
                <tr>
                    <th><label for="mlms_lead_email">Lead &amp; Certificate Notification Email</label></th>
                    <td>
                        <input type="email" id="mlms_lead_email" name="mlms_options[lead_email]" value="<?php echo esc_attr( $options['lead_email'] ); ?>" class="regular-text" />
                        <p class="description">Receives new student registration leads and certificate claim requests.</p>
                    </td>
                </tr>
            </table>
            <?php submit_button( 'Save LMS Settings' ); ?>
        </form>
    </div>
    <?php
}

/* =========================================================================
 * FRONTEND: Courses Grid, Rich Single Course Detail, Player & Certificates
 * ========================================================================= */

class MC_LMS_Frontend {

    private $flash_error = '';
    private $flash_success = '';

    public function __construct() {
        add_action( 'template_redirect', array( $this, 'handle_actions' ) );
        add_action( 'wp_ajax_mc_lms_complete_chapter', array( $this, 'ajax_complete_chapter' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );
        add_shortcode( 'maxis_lms_portal', array( $this, 'render_portal_shortcode' ) );
        add_shortcode( 'maxis_lms_register', array( $this, 'render_register_shortcode' ) );
    }

    /**
     * Real-time AJAX chapter completion so progress bar updates instantly without reload.
     */
    public function ajax_complete_chapter() {
        if ( ! is_user_logged_in() ) {
            wp_send_json_error( array( 'message' => 'Please sign in first.' ), 401 );
        }
        check_ajax_referer( 'mlms_portal_action', 'mlms_nonce' );

        $user_id    = get_current_user_id();
        $course_id  = isset( $_POST['course_id'] ) ? (int) $_POST['course_id'] : 0;
        $chapter_id = isset( $_POST['chapter_id'] ) ? sanitize_key( wp_unslash( $_POST['chapter_id'] ) ) : '';

        if ( ! $course_id || ! $chapter_id ) {
            wp_send_json_error( array( 'message' => 'Invalid course or chapter.' ), 400 );
        }

        $completed = get_user_meta( $user_id, '_mlms_completed_chapters', true );
        if ( ! is_array( $completed ) ) {
            $completed = array();
        }
        if ( ! isset( $completed[ $course_id ] ) || ! is_array( $completed[ $course_id ] ) ) {
            $completed[ $course_id ] = array();
        }
        if ( ! in_array( $chapter_id, $completed[ $course_id ], true ) ) {
            $completed[ $course_id ][] = $chapter_id;
            update_user_meta( $user_id, '_mlms_completed_chapters', $completed );
        }

        $progress = mc_lms_get_student_progress( $user_id, $course_id );
        wp_send_json_success(
            array(
                'completed' => $progress['completed'],
                'total'     => $progress['total'],
                'percent'   => $progress['percent'],
                'is_done'   => $progress['is_done'],
            )
        );
    }

    public function enqueue_assets() {
        $options = mc_lms_get_options();
        wp_enqueue_style( 'mc-lms-css', MC_URI . '/assets/css/lms.css', array(), MC_VERSION );
        $accent = sanitize_hex_color( $options['accent_color'] );
        if ( ! $accent ) {
            $accent = '#0C8870';
        }
        wp_add_inline_style( 'mc-lms-css', ':root { --mlms-accent: ' . $accent . '; }' );
    }

    public function handle_actions() {
        if ( ! empty( $_GET['mlms_verify'] ) && ! empty( $_GET['uid'] ) ) {
            $uid   = (int) $_GET['uid'];
            $token = sanitize_text_field( wp_unslash( $_GET['mlms_verify'] ) );
            $saved = get_user_meta( $uid, '_mlms_verify_token', true );

            if ( $saved && hash_equals( (string) $saved, $token ) ) {
                update_user_meta( $uid, '_mlms_verified', '1' );
                delete_user_meta( $uid, '_mlms_verify_token' );
                if ( '0' !== get_user_meta( $uid, '_mlms_active', true ) ) {
                    wp_set_current_user( $uid );
                    wp_set_auth_cookie( $uid, true );
                }
                $this->flash_success = 'Email verified successfully! Your student account is now active.';
            } else {
                $this->flash_error = 'Invalid or expired verification link.';
            }
        }

        if ( empty( $_POST['mlms_action'] ) ) {
            return;
        }

        $action = sanitize_key( wp_unslash( $_POST['mlms_action'] ) );
        if ( ! isset( $_POST['mlms_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mlms_nonce'] ) ), 'mlms_portal_action' ) ) {
            $this->flash_error = 'Security check failed. Please refresh the page and try again.';
            return;
        }

        if ( 'register' === $action ) {
            $name     = isset( $_POST['full_name'] ) ? sanitize_text_field( wp_unslash( $_POST['full_name'] ) ) : '';
            $email    = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
            $phone    = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
            $password = isset( $_POST['password'] ) ? (string) $_POST['password'] : '';

            if ( '' === $name || ! is_email( $email ) || '' === $phone || strlen( $password ) < 6 ) {
                $this->flash_error = 'Please enter your full name, valid email, phone number, and password (min 6 characters).';
                return;
            }
            if ( email_exists( $email ) ) {
                $this->flash_error = 'An account with this email already exists. Please sign in instead.';
                return;
            }

            $username = sanitize_user( current( explode( '@', $email ) ), true );
            if ( username_exists( $username ) || '' === $username ) {
                $username = $username . '_' . wp_rand( 100, 9999 );
            }

            $user_id = wp_create_user( $username, $password, $email );
            if ( is_wp_error( $user_id ) ) {
                $this->flash_error = $user_id->get_error_message();
                return;
            }

            $token = wp_generate_password( 24, false, false );
            wp_update_user( array( 'ID' => $user_id, 'display_name' => $name, 'first_name' => current( explode( ' ', $name ) ) ) );
            update_user_meta( $user_id, '_mlms_phone', $phone );
            update_user_meta( $user_id, '_mlms_active', '1' );
            update_user_meta( $user_id, '_mlms_verified', '0' );
            update_user_meta( $user_id, '_mlms_verify_token', $token );

            if ( ! empty( $_POST['course_id'] ) ) {
                $this->enroll_user( $user_id, (int) $_POST['course_id'] );
            }

            $options    = mc_lms_get_options();
            $verify_url = add_query_arg( array( 'mlms_verify' => $token, 'uid' => $user_id ), get_permalink() ?: home_url( '/student-login/' ) );

            wp_mail(
                $email,
                '[' . $options['org_name'] . '] Verify Your Email to Start Learning',
                "Hi {$name},\n\nPlease click the link below to verify your email address and activate your student account:\n\n{$verify_url}\n"
            );

            if ( ! empty( $options['lead_email'] ) ) {
                $course_title = ! empty( $_POST['course_id'] ) ? get_the_title( (int) $_POST['course_id'] ) : 'eLearning Portal';
                wp_mail(
                    sanitize_email( $options['lead_email'] ),
                    '[' . $options['org_name'] . '] New Student Registration (Lead): ' . $name,
                    "New student registered:\n\nName: {$name}\nEmail: {$email}\nPhone: {$phone}\nCourse: {$course_title}\nStatus: Pending Email Verification\n"
                );
            }

            $this->flash_success = "Registration successful! We sent a verification link to {$email}. Please verify your email before signing in.";
            return;
        }

        if ( 'login' === $action ) {
            $email    = isset( $_POST['email'] ) ? sanitize_text_field( wp_unslash( $_POST['email'] ) ) : '';
            $password = isset( $_POST['password'] ) ? (string) $_POST['password'] : '';

            $user_obj = is_email( $email ) ? get_user_by( 'email', $email ) : get_user_by( 'login', $email );
            if ( $user_obj ) {
                if ( '0' === get_user_meta( $user_obj->ID, '_mlms_active', true ) ) {
                    $this->flash_error = 'Your student profile has been deactivated by the administrator. Please contact support.';
                    return;
                }
                if ( '0' === get_user_meta( $user_obj->ID, '_mlms_verified', true ) ) {
                    $this->flash_error = 'Please verify your email address first before signing in. Check your inbox for the verification link.';
                    return;
                }
            }

            $user = wp_signon( array( 'user_login' => $email, 'user_password' => $password, 'remember' => true ), is_ssl() );
            if ( is_wp_error( $user ) ) {
                $this->flash_error = 'Invalid email or password. Please try again.';
                return;
            }

            wp_safe_redirect( esc_url_raw( remove_query_arg( array( 'mlms_err', 'mlms_verify', 'uid' ) ) ) );
            exit;
        }

        if ( ! is_user_logged_in() ) {
            $this->flash_error = 'Please register or sign in first.';
            return;
        }

        $user_id = get_current_user_id();
        if ( '0' === get_user_meta( $user_id, '_mlms_active', true ) ) {
            $this->flash_error = 'Your profile is currently deactivated. Please contact support.';
            return;
        }

        if ( 'enroll' === $action && ! empty( $_POST['course_id'] ) ) {
            $course_id = (int) $_POST['course_id'];
            $this->enroll_user( $user_id, $course_id );
            wp_safe_redirect( add_query_arg( array( 'mlms_course' => $course_id, 'mlms_learn' => '1' ), remove_query_arg( array( 'mlms_ch', 'mlms_cert' ) ) ) );
            exit;
        }

        if ( 'update_profile' === $action ) {
            $name  = isset( $_POST['full_name'] ) ? sanitize_text_field( wp_unslash( $_POST['full_name'] ) ) : '';
            $email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
            $phone = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';

            if ( '' === $name || ! is_email( $email ) ) {
                $this->flash_error = 'Please enter a valid full name and email address.';
                return;
            }

            $existing_id = email_exists( $email );
            if ( $existing_id && (int) $existing_id !== (int) $user_id ) {
                $this->flash_error = 'That email address is already used by another account.';
                return;
            }

            wp_update_user(
                array(
                    'ID'           => $user_id,
                    'display_name' => $name,
                    'first_name'   => current( explode( ' ', $name ) ),
                    'user_email'   => $email,
                )
            );
            update_user_meta( $user_id, '_mlms_phone', $phone );

            if ( ! empty( $_FILES['profile_photo']['name'] ) ) {
                $file = $_FILES['profile_photo'];
                if ( $file['size'] > 2 * 1024 * 1024 ) {
                    $this->flash_error = 'Profile photo must be under 2MB.';
                    return;
                }
                require_once ABSPATH . 'wp-admin/includes/image.php';
                require_once ABSPATH . 'wp-admin/includes/file.php';
                require_once ABSPATH . 'wp-admin/includes/media.php';
                $att_id = media_handle_upload( 'profile_photo', 0 );
                if ( is_wp_error( $att_id ) ) {
                    $this->flash_error = $att_id->get_error_message();
                    return;
                }
                update_user_meta( $user_id, '_mlms_avatar_id', (int) $att_id );
            }

            $this->flash_success = 'Profile updated successfully!';
            return;
        }

        if ( 'change_password' === $action ) {
            $cur  = isset( $_POST['current_password'] ) ? (string) $_POST['current_password'] : '';
            $new1 = isset( $_POST['new_password'] ) ? (string) $_POST['new_password'] : '';
            $new2 = isset( $_POST['confirm_password'] ) ? (string) $_POST['confirm_password'] : '';

            $user = get_userdata( $user_id );
            if ( ! $user || ! wp_check_password( $cur, $user->user_pass, $user_id ) ) {
                $this->flash_error = 'Your current password is incorrect.';
                return;
            }
            if ( strlen( $new1 ) < 6 || $new1 !== $new2 ) {
                $this->flash_error = 'New passwords must match and be at least 6 characters.';
                return;
            }

            wp_set_password( $new1, $user_id );
            wp_set_current_user( $user_id );
            wp_set_auth_cookie( $user_id, true );
            $this->flash_success = 'Password updated successfully!';
            return;
        }

        if ( 'request_certificate' === $action && ! empty( $_POST['course_id'] ) ) {
            $course_id = (int) $_POST['course_id'];
            $progress  = mc_lms_get_student_progress( $user_id, $course_id );
            if ( ! $progress['is_done'] ) {
                $this->flash_error = 'Please complete 100% of the chapters before requesting your certificate.';
                return;
            }

            $reqs = get_user_meta( $user_id, '_mlms_cert_requests', true );
            if ( ! is_array( $reqs ) ) $reqs = array();
            $reqs[ $course_id ] = array( 'status' => 'requested', 'requested_at' => current_time( 'Y-m-d H:i' ) );
            update_user_meta( $user_id, '_mlms_cert_requests', $reqs );

            $user         = wp_get_current_user();
            $options      = mc_lms_get_options();
            $course_title = get_the_title( $course_id );
            $admin_url    = admin_url( 'edit.php?post_type=mc_elearning&page=mc-lms-progress' );
            $recipients   = array_unique(
                array_filter(
                    array(
                        sanitize_email( $options['lead_email'] ?? '' ),
                        sanitize_email( get_option( 'admin_email' ) ),
                    ),
                    'is_email'
                )
            );
            if ( ! empty( $recipients ) ) {
                wp_mail(
                    $recipients,
                    '[' . $options['org_name'] . '] Certificate Request: ' . $user->display_name,
                    "A student has completed 100% of an eLearning course and requested a certificate:\n\n"
                    . "Student: {$user->display_name}\n"
                    . "Email: {$user->user_email}\n"
                    . "Course: {$course_title}\n"
                    . "Requested At: " . current_time( 'Y-m-d H:i' ) . "\n\n"
                    . "Review & approve in WordPress Admin:\n{$admin_url}\n"
                );
            }

            $this->flash_success = 'Certificate request sent! Our admin team has been notified and will approve your certificate shortly.';
            return;
        }

        if ( 'complete_chapter' === $action && ! empty( $_POST['chapter_id'] ) && ! empty( $_POST['course_id'] ) ) {
            $chapter_id = sanitize_key( wp_unslash( $_POST['chapter_id'] ) );
            $course_id  = (int) $_POST['course_id'];

            $completed = get_user_meta( $user_id, '_mlms_completed_chapters', true );
            if ( ! is_array( $completed ) ) $completed = array();
            if ( ! isset( $completed[ $course_id ] ) || ! is_array( $completed[ $course_id ] ) ) $completed[ $course_id ] = array();
            if ( ! in_array( $chapter_id, $completed[ $course_id ], true ) ) {
                $completed[ $course_id ][] = $chapter_id;
                update_user_meta( $user_id, '_mlms_completed_chapters', $completed );
            }

            $progress = mc_lms_get_student_progress( $user_id, $course_id );
            if ( $progress['is_done'] ) {
                wp_safe_redirect( add_query_arg( array( 'mlms_course' => $course_id, 'mlms_learn' => '1', 'mlms_ch' => $chapter_id ) ) );
                exit;
            }

            $chapters  = mc_lms_get_course_chapters( $course_id );
            $next_id   = $chapter_id;
            $found_cur = false;
            foreach ( $chapters as $ch ) {
                if ( $found_cur ) { $next_id = $ch['id']; break; }
                if ( $ch['id'] === $chapter_id ) $found_cur = true;
            }

            wp_safe_redirect( add_query_arg( array( 'mlms_course' => $course_id, 'mlms_learn' => '1', 'mlms_ch' => $next_id ) ) );
            exit;
        }
    }

    private function enroll_user( $user_id, $course_id ) {
        $enrolled = get_user_meta( $user_id, '_mlms_enrolled_courses', true );
        if ( ! is_array( $enrolled ) ) $enrolled = array();
        if ( ! in_array( $course_id, $enrolled, true ) ) {
            $enrolled[] = $course_id;
            update_user_meta( $user_id, '_mlms_enrolled_courses', $enrolled );
        }
    }

    private function get_lms_courses() {
        $el = get_posts(
            array(
                'post_type'      => 'mc_elearning',
                'post_status'    => 'publish',
                'posts_per_page' => -1,
                'orderby'        => 'menu_order date',
                'order'          => 'DESC',
            )
        );
        $mc = get_posts(
            array(
                'post_type'      => 'mc_course',
                'post_status'    => 'publish',
                'posts_per_page' => -1,
                'meta_key'       => '_mlms_is_free_course',
                'meta_value'     => '1',
            )
        );
        return array_merge( $el, $mc );
    }

    public function render_register_shortcode() {
        if ( is_user_logged_in() ) {
            return $this->render_portal_shortcode();
        }
        ob_start();
        echo '<div class="mlms-wrap">';
        if ( $this->flash_error ) echo '<div class="mlms-alert-error">' . esc_html( $this->flash_error ) . '</div>';
        if ( $this->flash_success ) echo '<div class="mlms-alert-success">' . esc_html( $this->flash_success ) . '</div>';
        $this->render_auth_forms( 0 );
        echo '</div>';
        return ob_get_clean();
    }

    public function render_portal_shortcode() {
        ob_start();
        echo '<div class="mlms-wrap">';

        if ( $this->flash_error ) echo '<div class="mlms-alert-error">' . esc_html( $this->flash_error ) . '</div>';
        if ( $this->flash_success ) echo '<div class="mlms-alert-success">' . esc_html( $this->flash_success ) . '</div>';

        if ( is_user_logged_in() && '0' === get_user_meta( get_current_user_id(), '_mlms_active', true ) ) {
            echo '<div class="mlms-alert-error">Your student profile has been deactivated by the administrator. Please contact support.</div>';
            echo '<a class="mlms-btn-outline" href="' . esc_url( wp_logout_url( get_permalink() ) ) . '">Sign Out</a>';
            echo '</div>';
            return ob_get_clean();
        }

        if ( ! empty( $_GET['mlms_cert'] ) && is_user_logged_in() ) {
            $this->render_certificate_view( (int) $_GET['mlms_cert'] );
        } elseif ( is_user_logged_in() && ! empty( $_GET['mlms_tab'] ) && in_array( $_GET['mlms_tab'], array( 'certificates', 'profile', 'history', 'password' ), true ) ) {
            $tab = sanitize_key( wp_unslash( $_GET['mlms_tab'] ) );
            if ( 'certificates' === $tab ) {
                $this->render_certificates_tab();
            } elseif ( 'profile' === $tab ) {
                $this->render_profile_tab();
            } elseif ( 'history' === $tab ) {
                $this->render_history_tab();
            } else {
                $this->render_password_tab();
            }
        } elseif ( ! empty( $_GET['mlms_course'] ) && ( ! empty( $_GET['mlms_learn'] ) || ! empty( $_GET['mlms_ch'] ) ) ) {
            $this->render_course_player( (int) $_GET['mlms_course'] );
        } elseif ( ! empty( $_GET['mlms_course'] ) ) {
            $this->render_course_detail( (int) $_GET['mlms_course'] );
        } else {
            $this->render_course_catalog();
        }

        echo '</div>';
        return ob_get_clean();
    }

    /**
     * Student Account Header Bar (Matches Screenshot 3 Dropdown).
     */
    private function render_account_bar() {
        if ( ! is_user_logged_in() ) {
            return;
        }
        $user       = wp_get_current_user();
        $avatar_id  = (int) get_user_meta( $user->ID, '_mlms_avatar_id', true );
        $avatar_url = $avatar_id ? wp_get_attachment_image_url( $avatar_id, 'thumbnail' ) : '';
        $portal_url = remove_query_arg( array( 'mlms_course', 'mlms_learn', 'mlms_ch', 'mlms_cert', 'mlms_tab' ) );
        $active_tab = ! empty( $_GET['mlms_tab'] ) ? sanitize_key( wp_unslash( $_GET['mlms_tab'] ) ) : 'courses';
        ?>
        <div class="mlms-account-bar">
            <div class="mlms-account-info">
                <?php if ( $avatar_url ) : ?>
                    <img src="<?php echo esc_url( $avatar_url ); ?>" alt="<?php echo esc_attr( $user->display_name ); ?>" class="mlms-avatar-img" />
                <?php else : ?>
                    <span class="mlms-avatar-circle"><?php echo esc_html( strtoupper( substr( $user->display_name, 0, 1 ) ) ); ?></span>
                <?php endif; ?>
                <div>
                    <strong><?php echo esc_html( $user->display_name ); ?></strong>
                    <span><?php echo esc_html( $user->user_email ); ?></span>
                </div>
            </div>
            <div class="mlms-account-links">
                <a href="<?php echo esc_url( $portal_url ); ?>" class="<?php echo 'courses' === $active_tab ? 'is-active' : ''; ?>">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                    <span>My Courses</span>
                </a>
                <a href="<?php echo esc_url( add_query_arg( 'mlms_tab', 'certificates', $portal_url ) ); ?>" class="<?php echo 'certificates' === $active_tab ? 'is-active' : ''; ?>">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                    <span>Certificates</span>
                </a>
                <a href="<?php echo esc_url( add_query_arg( 'mlms_tab', 'profile', $portal_url ) ); ?>" class="<?php echo 'profile' === $active_tab ? 'is-active' : ''; ?>">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <span>Update Profile</span>
                </a>
                <a href="<?php echo esc_url( add_query_arg( 'mlms_tab', 'history', $portal_url ) ); ?>" class="<?php echo 'history' === $active_tab ? 'is-active' : ''; ?>">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                    <span>Purchase History</span>
                </a>
                <a href="<?php echo esc_url( add_query_arg( 'mlms_tab', 'password', $portal_url ) ); ?>" class="<?php echo 'password' === $active_tab ? 'is-active' : ''; ?>">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                    <span>Change Password</span>
                </a>
                <a href="<?php echo esc_url( wp_logout_url( get_permalink() ) ); ?>" class="mlms-logout-link">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    <span>Log Out</span>
                </a>
            </div>
        </div>
        <?php
    }

    private function render_certificates_tab() {
        $this->render_account_bar();
        $user_id    = get_current_user_id();
        $certs      = get_user_meta( $user_id, '_mlms_certificates', true );
        $reqs       = get_user_meta( $user_id, '_mlms_cert_requests', true );
        $enrolled   = get_user_meta( $user_id, '_mlms_enrolled_courses', true );
        $portal_url = remove_query_arg( array( 'mlms_course', 'mlms_learn', 'mlms_ch', 'mlms_cert', 'mlms_tab' ) );
        if ( ! is_array( $certs ) ) $certs = array();
        if ( ! is_array( $reqs ) ) $reqs = array();
        if ( ! is_array( $enrolled ) ) $enrolled = array();
        ?>
        <div class="mlms-detail-card mlms-account-panel">
            <h3>My Certificates</h3>
            <?php if ( empty( $certs ) && empty( $reqs ) ) : ?>
                <p class="mlms-muted">You haven't earned any certificates yet. Complete 100% of a course's chapters and click <strong>Claim Your Certificate</strong>.</p>
                <a href="<?php echo esc_url( $portal_url ); ?>" class="mlms-btn-primary">Browse My Courses &rarr;</a>
            <?php else : ?>
                <div style="overflow-x:auto;">
                    <table class="mlms-history-table">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Certificate ID</th>
                                <th>Issued Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $course_ids = array_unique( array_merge( array_keys( $certs ), array_keys( $reqs ) ) );
                            foreach ( $course_ids as $cid ) :
                                $c = get_post( (int) $cid );
                                if ( ! $c ) {
                                    continue;
                                }
                                $cert      = isset( $certs[ $cid ] ) ? $certs[ $cid ] : null;
                                $req       = isset( $reqs[ $cid ] ) ? $reqs[ $cid ] : null;
                                $is_custom = $cert && ! empty( $cert['type'] ) && 'custom' === $cert['type'] && ! empty( $cert['file_url'] );
                                ?>
                                <tr>
                                    <td><strong><?php echo esc_html( $c->post_title ); ?></strong></td>
                                    <td><?php echo $cert ? '<code>' . esc_html( $cert['code'] ) . '</code>' : '—'; ?></td>
                                    <td><?php echo $cert ? esc_html( $cert['issued_at'] ) : '—'; ?></td>
                                    <td>
                                        <?php if ( $cert ) : ?>
                                            <span class="mlms-badge" style="margin:0;background:#ECFDF5;color:#065F46;"><?php echo $is_custom ? 'Custom Certificate' : 'Verified Digital'; ?></span>
                                        <?php elseif ( $req && 'requested' === ( $req['status'] ?? '' ) ) : ?>
                                            <span class="mlms-badge" style="margin:0;background:#FEF3C7;color:#92400E;">⏳ Pending Admin Approval</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ( $cert ) : ?>
                                            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                                                <a class="mlms-btn-primary" href="<?php echo esc_url( add_query_arg( 'mlms_cert', (int) $cid, $portal_url ) ); ?>">View / Print</a>
                                                <?php if ( $is_custom ) : ?>
                                                    <a class="mlms-btn-outline" href="<?php echo esc_url( $cert['file_url'] ); ?>" download target="_blank" rel="noopener">Download</a>
                                                <?php endif; ?>
                                            </div>
                                        <?php else : ?>
                                            <a class="mlms-btn-outline" href="<?php echo esc_url( add_query_arg( array( 'mlms_course' => (int) $cid, 'mlms_learn' => '1' ), $portal_url ) ); ?>">Open Course</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }

    private function render_profile_tab() {
        $this->render_account_bar();
        $user       = wp_get_current_user();
        $phone      = get_user_meta( $user->ID, '_mlms_phone', true );
        $avatar_id  = (int) get_user_meta( $user->ID, '_mlms_avatar_id', true );
        $avatar_url = $avatar_id ? wp_get_attachment_image_url( $avatar_id, 'thumbnail' ) : '';
        ?>
        <div class="mlms-detail-card mlms-account-panel">
            <h3>Update Profile &amp; Photo</h3>
            <form method="post" enctype="multipart/form-data" class="mlms-form" style="max-width:520px;">
                <?php wp_nonce_field( 'mlms_portal_action', 'mlms_nonce' ); ?>
                <input type="hidden" name="mlms_action" value="update_profile" />

                <div style="display:flex;align-items:center;gap:16px;margin-bottom:12px;">
                    <?php if ( $avatar_url ) : ?>
                        <img src="<?php echo esc_url( $avatar_url ); ?>" alt="" class="mlms-avatar-img" style="width:64px;height:64px;" />
                    <?php else : ?>
                        <span class="mlms-avatar-circle" style="width:64px;height:64px;font-size:24px;"><?php echo esc_html( strtoupper( substr( $user->display_name, 0, 1 ) ) ); ?></span>
                    <?php endif; ?>
                    <div>
                        <label style="display:block;margin-bottom:4px;">Profile Photo (JPG, PNG, WEBP — max 2MB)</label>
                        <input type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp" />
                    </div>
                </div>

                <label>Full Name (for Certificate) *</label>
                <input type="text" name="full_name" required value="<?php echo esc_attr( $user->display_name ); ?>" />

                <label>Email Address *</label>
                <input type="email" name="email" required value="<?php echo esc_attr( $user->user_email ); ?>" />

                <label>Phone Number</label>
                <input type="tel" name="phone" value="<?php echo esc_attr( $phone ); ?>" placeholder="+44 7..." />

                <button type="submit" class="mlms-btn-primary" style="margin-top:8px;">Save Profile Changes</button>
            </form>
        </div>
        <?php
    }

    private function render_history_tab() {
        $this->render_account_bar();
        $user_id  = get_current_user_id();
        $enrolled = get_user_meta( $user_id, '_mlms_enrolled_courses', true );
        if ( ! is_array( $enrolled ) ) {
            $enrolled = array();
        }
        $certs = get_user_meta( $user_id, '_mlms_certificates', true );
        if ( ! is_array( $certs ) ) {
            $certs = array();
        }
        $portal_url = remove_query_arg( array( 'mlms_course', 'mlms_learn', 'mlms_ch', 'mlms_cert', 'mlms_tab' ) );
        ?>
        <div class="mlms-detail-card mlms-account-panel">
            <h3>Purchase &amp; Enrollment History</h3>
            <?php if ( empty( $enrolled ) ) : ?>
                <p class="mlms-muted">You haven't enrolled in any courses yet. <a href="<?php echo esc_url( $portal_url ); ?>">Browse eLearning Courses &rarr;</a></p>
            <?php else : ?>
                <div style="overflow-x:auto;">
                    <table class="mlms-history-table">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Fee / Plan</th>
                                <th>Progress</th>
                                <th>Certificate</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ( $enrolled as $cid ) : ?>
                                <?php
                                $c = get_post( $cid );
                                if ( ! $c ) {
                                    continue;
                                }
                                $meta      = mc_lms_get_course_meta( $cid );
                                $prog      = mc_lms_get_student_progress( $user_id, $cid );
                                $price_lbl = ( '' === $meta['price'] || '0' === $meta['price'] ) ? 'Free' : '£' . number_format( (float) $meta['price'], 2 );
                                $cert      = isset( $certs[ $cid ] ) ? $certs[ $cid ] : null;
                                ?>
                                <tr>
                                    <td><strong><?php echo esc_html( $c->post_title ); ?></strong></td>
                                    <td><span class="mlms-badge" style="margin:0;"><?php echo esc_html( $price_lbl ); ?></span></td>
                                    <td><?php echo esc_html( $prog['completed'] . ' / ' . $prog['total'] . ' (' . $prog['percent'] . '%)' ); ?></td>
                                    <td>
                                        <?php if ( $cert ) : ?>
                                            <a href="<?php echo esc_url( add_query_arg( 'mlms_cert', $cid, $portal_url ) ); ?>" style="color:var(--mlms-accent);font-weight:600;">Download (<?php echo esc_html( $cert['code'] ); ?>)</a>
                                        <?php elseif ( $prog['is_done'] ) : ?>
                                            <span>Ready to claim</span>
                                        <?php else : ?>
                                            <span class="mlms-muted">In Progress</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a class="mlms-btn-outline" href="<?php echo esc_url( add_query_arg( array( 'mlms_course' => $cid, 'mlms_learn' => '1' ), $portal_url ) ); ?>">Open Course</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }

    private function render_password_tab() {
        $this->render_account_bar();
        ?>
        <div class="mlms-detail-card mlms-account-panel">
            <h3>Change Password</h3>
            <form method="post" class="mlms-form" style="max-width:460px;">
                <?php wp_nonce_field( 'mlms_portal_action', 'mlms_nonce' ); ?>
                <input type="hidden" name="mlms_action" value="change_password" />

                <label>Current Password *</label>
                <input type="password" name="current_password" required placeholder="••••••" />

                <label>New Password (min 6 chars) *</label>
                <input type="password" name="new_password" required minlength="6" placeholder="••••••" />

                <label>Confirm New Password *</label>
                <input type="password" name="confirm_password" required minlength="6" placeholder="••••••" />

                <button type="submit" class="mlms-btn-primary" style="margin-top:8px;">Update Password</button>
            </form>
        </div>
        <?php
    }

    private function render_auth_forms( $default_course_id = 0 ) {
        ?>
        <div class="mlms-auth-card">
            <div class="mlms-tabs">
                <button type="button" class="mlms-tab active" data-tab="register">Student Register</button>
                <button type="button" class="mlms-tab" data-tab="login">Sign In</button>
            </div>

            <form method="post" class="mlms-form mlms-tab-panel active" data-panel="register">
                <?php wp_nonce_field( 'mlms_portal_action', 'mlms_nonce' ); ?>
                <input type="hidden" name="mlms_action" value="register" />
                <?php if ( $default_course_id ) : ?>
                    <input type="hidden" name="course_id" value="<?php echo esc_attr( $default_course_id ); ?>" />
                <?php endif; ?>
                <label>Full Name (for Certificate) *</label>
                <input type="text" name="full_name" required placeholder="Enter your full name" />

                <label>Email Address (Verification Required) *</label>
                <input type="email" name="email" required placeholder="you@example.com" />

                <label>Phone Number *</label>
                <input type="tel" name="phone" required placeholder="+44 7..." />

                <label>Create Password (min 6 chars) *</label>
                <input type="password" name="password" required minlength="6" placeholder="••••••" />

                <button type="submit" class="mlms-btn-primary">Register &amp; Verify Email</button>
            </form>

            <form method="post" class="mlms-form mlms-tab-panel" data-panel="login">
                <?php wp_nonce_field( 'mlms_portal_action', 'mlms_nonce' ); ?>
                <input type="hidden" name="mlms_action" value="login" />
                <label>Email Address *</label>
                <input type="text" name="email" required placeholder="you@example.com" />

                <label>Password *</label>
                <input type="password" name="password" required placeholder="••••••" />

                <button type="submit" class="mlms-btn-primary">Sign In</button>
                <p style="margin:6px 0 0;text-align:center;font-size:13px;">
                    <a href="<?php echo esc_url( wp_lostpassword_url( get_permalink() ) ); ?>" style="color:var(--mlms-accent);">Forgot Password?</a>
                </p>
            </form>
        </div>
        <script>
        (function(){
            document.querySelectorAll('.mlms-auth-card').forEach(function(card){
                card.querySelectorAll('.mlms-tab').forEach(function(tab){
                    tab.addEventListener('click', function(){
                        var target = tab.getAttribute('data-tab');
                        card.querySelectorAll('.mlms-tab').forEach(function(t){ t.classList.remove('active'); });
                        card.querySelectorAll('.mlms-tab-panel').forEach(function(p){ p.classList.remove('active'); });
                        tab.classList.add('active');
                        card.querySelector('.mlms-tab-panel[data-panel="' + target + '"]').classList.add('active');
                    });
                });
            });
        })();
        </script>
        <?php
    }

    /**
     * eLearning Courses Grid (Matches Screenshot 2 in Maxis Theme Colors).
     */
    private function render_course_catalog() {
        $logged_in = is_user_logged_in();
        $user_id   = $logged_in ? get_current_user_id() : 0;
        $enrolled  = $logged_in ? get_user_meta( $user_id, '_mlms_enrolled_courses', true ) : array();
        if ( ! is_array( $enrolled ) ) $enrolled = array();
        $courses   = $this->get_lms_courses();

        $this->render_account_bar();
        ?>
        <div class="mlms-grid-head">
            <div>
                <span class="mlms-eyebrow">ONLINE LEARNING PORTAL</span>
                <h2 class="mlms-section-title">Explore Online eLearning Courses</h2>
                <p class="mlms-muted">Register with email verification to unlock interactive lessons, track progress, and earn your Certificate of Completion.</p>
            </div>
            <?php if ( ! $logged_in ) : ?>
                <button type="button" class="mlms-btn-primary" id="mlms-open-auth-modal">Student Login / Register</button>
            <?php endif; ?>
        </div>

        <?php if ( empty( $courses ) ) : ?>
            <div class="mlms-empty-box">No eLearning courses published yet. Add one under <strong>WP Admin → eLearning Courses</strong>.</div>
        <?php else : ?>
            <div class="mlms-edu-grid">
                <?php
                $gradients = array(
                    'linear-gradient(135deg, #0F172A 0%, #064E40 100%)',
                    'linear-gradient(135deg, #064E40 0%, #0C8870 100%)',
                    'linear-gradient(135deg, #0F172A 0%, #1E3A8A 100%)',
                    'linear-gradient(135deg, #134E4A 0%, #0F766E 100%)',
                );
                foreach ( $courses as $idx => $c ) :
                    $meta       = mc_lms_get_course_meta( $c->ID );
                    $chapters   = mc_lms_get_course_chapters( $c->ID );
                    $detail_url = add_query_arg( 'mlms_course', $c->ID, get_permalink() );
                    $grad       = $gradients[ $idx % count( $gradients ) ];
                    $thumb      = get_the_post_thumbnail_url( $c->ID, 'medium_large' );
                    $price_lbl  = ( '' === $meta['price'] || '0' === $meta['price'] ) ? 'Free' : '£' . number_format( (float) $meta['price'], 2 );
                    $is_enr     = $logged_in && in_array( $c->ID, $enrolled, true );
                    $prog       = $is_enr ? mc_lms_get_student_progress( $user_id, $c->ID ) : null;
                    ?>
                    <div class="mlms-edu-card">
                        <a href="<?php echo esc_url( $detail_url ); ?>" class="mlms-edu-banner" style="<?php echo $thumb ? 'background-image:url(' . esc_url( $thumb ) . ');background-size:cover;background-position:center;' : 'background:' . esc_attr( $grad ) . ';'; ?>">
                            <span class="mlms-edu-badge"><?php echo esc_html( $meta['badge'] ); ?></span>
                            <?php if ( ! $thumb ) : ?>
                                <h4><?php echo esc_html( wp_trim_words( $c->post_title, 9 ) ); ?></h4>
                                <span class="mlms-edu-subpill"><?php echo esc_html( $meta['level'] ); ?></span>
                            <?php endif; ?>
                        </a>
                        <div class="mlms-edu-body">
                            <div class="mlms-edu-meta">
                                <span class="mlms-cat-pill"><?php echo esc_html( $meta['category'] ); ?></span>
                                <span>⏱ <?php echo esc_html( $meta['duration'] ); ?></span>
                            </div>
                            <h3><a href="<?php echo esc_url( $detail_url ); ?>"><?php echo esc_html( $c->post_title ); ?></a></h3>
                            <div class="mlms-edu-author">Maxis Healthcare · <?php echo esc_html( count( $chapters ) ); ?> lessons</div>

                            <?php if ( $is_enr && $prog ) : ?>
                                <div class="mlms-progress-wrap">
                                    <div class="mlms-progress-bar"><span style="width:<?php echo esc_attr( $prog['percent'] ); ?>%;"></span></div>
                                    <small><?php echo esc_html( $prog['percent'] . '% complete' ); ?></small>
                                </div>
                            <?php endif; ?>

                            <div class="mlms-edu-footer">
                                <div class="mlms-edu-price">
                                    <strong><?php echo esc_html( $price_lbl ); ?></strong>
                                    <?php if ( ! empty( $meta['old_price'] ) ) : ?>
                                        <del>£<?php echo esc_html( $meta['old_price'] ); ?></del>
                                    <?php endif; ?>
                                </div>
                                <a href="<?php echo esc_url( $detail_url ); ?>" class="mlms-edu-btn">
                                    <?php echo $is_enr ? 'Continue →' : 'View Course →'; ?>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ( ! $logged_in ) : ?>
            <div id="mlms-auth-modal" class="mlms-auth-modal" <?php echo $this->flash_error ? '' : 'hidden'; ?> role="dialog" aria-modal="true" aria-label="Student Login &amp; Registration">
                <div class="mlms-auth-modal-box">
                    <button type="button" class="mlms-auth-modal-close" id="mlms-close-auth-modal" aria-label="Close">&times;</button>
                    <?php $this->render_auth_forms( ! empty( $courses ) ? $courses[0]->ID : 0 ); ?>
                </div>
            </div>
            <script>
            (function(){
                var modal = document.getElementById('mlms-auth-modal');
                var openBtn = document.getElementById('mlms-open-auth-modal');
                var closeBtn = document.getElementById('mlms-close-auth-modal');
                if (!modal) return;
                function openM() { modal.hidden = false; document.body.style.overflow = 'hidden'; }
                function closeM() { modal.hidden = true; document.body.style.overflow = ''; }
                if (openBtn) openBtn.addEventListener('click', openM);
                if (closeBtn) closeBtn.addEventListener('click', closeM);
                modal.addEventListener('click', function(e){ if (e.target === modal) closeM(); });
                document.addEventListener('keydown', function(e){ if (e.key === 'Escape' && !modal.hidden) closeM(); });
            })();
            </script>
        <?php endif; ?>
        <?php
    }

    /**
     * Rich Single Course Detail Page (Matches Screenshots 1 & 4 in Maxis Theme Colors).
     */
    private function render_course_detail( $course_id ) {
        $course = get_post( $course_id );
        if ( ! $course || ! in_array( $course->post_type, array( 'mc_elearning', 'mc_course' ), true ) ) {
            echo '<p>Course not found.</p>';
            return;
        }

        $this->render_account_bar();

        $meta       = mc_lms_get_course_meta( $course_id );
        $chapters   = mc_lms_get_course_chapters( $course_id );
        $logged_in  = is_user_logged_in();
        $user_id    = $logged_in ? get_current_user_id() : 0;
        $enrolled   = $logged_in ? get_user_meta( $user_id, '_mlms_enrolled_courses', true ) : array();
        $is_enr     = is_array( $enrolled ) && in_array( $course_id, $enrolled, true );
        $price_lbl  = ( '' === $meta['price'] || '0' === $meta['price'] ) ? 'Free' : '£' . number_format( (float) $meta['price'], 2 );
        $learn_url  = add_query_arg( array( 'mlms_course' => $course_id, 'mlms_learn' => '1' ), get_permalink() );
        $back_url   = remove_query_arg( array( 'mlms_course', 'mlms_learn', 'mlms_ch', 'mlms_cert' ) );
        $s          = function_exists( 'mc_get_settings' ) ? mc_get_settings() : array( 'phone_primary' => '0203 004 9772', 'whatsapp_number' => '447540801772', 'whatsapp_message' => 'Hi Maxis Healthcare!' );
        $wa_num     = preg_replace( '/\D+/', '', (string) ( $s['whatsapp_number'] ?? '' ) );
        $wa_url     = 'https://wa.me/' . $wa_num . '?text=' . rawurlencode( (string) ( $s['whatsapp_message'] ?? '' ) );
        $phone_href = preg_replace( '/\s+/', '', (string) ( $s['phone_primary'] ?? '' ) );
        ?>
        <?php
        $course_media_html = '';
        if ( $meta['intro_video'] ) {
            $embed             = wp_oembed_get( $meta['intro_video'] );
            $course_media_html = $embed ? $embed : '<video controls playsinline src="' . esc_url( $meta['intro_video'] ) . '"></video>';
        }
        ob_start();
        if ( $logged_in ) :
            if ( $is_enr ) : ?>
                <a href="<?php echo esc_url( $learn_url ); ?>" class="mlms-btn-primary mlms-btn-block">Continue Learning &rarr;</a>
            <?php elseif ( (float) $meta['price'] > 0 && ! empty( $meta['pay_url'] ) ) : ?>
                <a href="<?php echo esc_url( $meta['pay_url'] ); ?>" target="_blank" rel="noopener" class="mlms-btn-primary mlms-btn-block">Buy / Enroll Now (<?php echo esc_html( $price_lbl ); ?>) &rarr;</a>
            <?php else : ?>
                <form method="post">
                    <?php wp_nonce_field( 'mlms_portal_action', 'mlms_nonce' ); ?>
                    <input type="hidden" name="mlms_action" value="enroll" />
                    <input type="hidden" name="course_id" value="<?php echo esc_attr( $course_id ); ?>" />
                    <button type="submit" class="mlms-btn-primary mlms-btn-block">Enroll Free &amp; Start Learning &rarr;</button>
                </form>
            <?php endif;
        else :
            if ( (float) $meta['price'] > 0 && ! empty( $meta['pay_url'] ) ) : ?>
                <a href="<?php echo esc_url( $meta['pay_url'] ); ?>" target="_blank" rel="noopener" class="mlms-btn-primary mlms-btn-block">Buy / Enroll Now (<?php echo esc_html( $price_lbl ); ?>) &rarr;</a>
                <a href="<?php echo esc_url( $learn_url ); ?>" class="mlms-btn-outline mlms-btn-block" style="margin-top:8px;">Preview Free Chapters / Login</a>
            <?php else : ?>
                <a href="<?php echo esc_url( $learn_url ); ?>" class="mlms-btn-primary mlms-btn-block">Sign Up Free &amp; Start Learning &rarr;</a>
            <?php endif;
        endif;
        $course_cta_html = ob_get_clean();
        ?>

        <?php if ( $course_media_html || has_post_thumbnail( $course_id ) ) : ?>
            <div class="mlms-mobile-course-top">
                <?php if ( $course_media_html ) : ?>
                    <div class="mlms-mobile-video">
                        <?php echo $course_media_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </div>
                <?php elseif ( has_post_thumbnail( $course_id ) ) : ?>
                    <div class="mlms-mobile-thumb"><?php echo get_the_post_thumbnail( $course_id, 'large' ); ?></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <div class="mlms-detail-hero">
            <div class="mlms-detail-hero-inner">
                <div class="mlms-breadcrumb"><a href="<?php echo esc_url( $back_url ); ?>">eLearning Courses</a> / <span><?php echo esc_html( $course->post_title ); ?></span></div>
                <div class="mlms-hero-badges">
                    <span><?php echo esc_html( $meta['badge'] ); ?></span>
                    <span><?php echo esc_html( $meta['category'] ); ?></span>
                    <span>CERTIFICATE INCLUDED</span>
                </div>
                <h1><?php echo esc_html( $course->post_title ); ?></h1>
                <?php if ( $course->post_excerpt ) : ?>
                    <p class="mlms-hero-sub"><?php echo esc_html( $course->post_excerpt ); ?></p>
                <?php endif; ?>
                <div class="mlms-hero-rating">
                    <span class="mlms-rating-num">4.9</span>
                    <span class="mlms-rating-stars" aria-hidden="true">★★★★★</span>
                    <span>(320+ learners)</span>
                </div>
                <div class="mlms-hero-meta">
                    <span>Created by <strong>Maxis Healthcare</strong></span>
                    <span>· <?php echo esc_html( count( $chapters ) ); ?> Lessons</span>
                    <span>· <?php echo esc_html( $meta['duration'] ); ?></span>
                    <span>· English</span>
                </div>
                <div class="mlms-hero-actions">
                    <?php echo $course_cta_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    <a href="#mlms-course-tabs" class="mlms-hero-btn-ghost" onclick="var t=document.querySelector('.mlms-dtab[data-dtab=&quot;curriculum&quot;]');if(t){t.click();}">View Curriculum &darr;</a>
                </div>
            </div>
        </div>

        <div class="mlms-mobile-cta-box">
            <div class="mlms-sidebar-price">
                <strong><?php echo esc_html( $price_lbl ); ?></strong>
                <?php if ( ! empty( $meta['old_price'] ) ) : ?>
                    <del>£<?php echo esc_html( $meta['old_price'] ); ?></del>
                <?php endif; ?>
            </div>
            <?php echo $course_cta_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </div>

        <div class="mlms-detail-grid">
            <div class="mlms-detail-main">
                <div id="mlms-course-tabs" class="mlms-detail-tabs">
                    <button type="button" class="mlms-dtab active" data-dtab="overview">Overview</button>
                    <button type="button" class="mlms-dtab" data-dtab="curriculum">Curriculum (<?php echo esc_html( count( $chapters ) ); ?>)</button>
                    <?php if ( ! empty( $meta['faqs'] ) ) : ?>
                        <button type="button" class="mlms-dtab" data-dtab="faq">FAQ</button>
                    <?php endif; ?>
                </div>

                <div class="mlms-dpanel active" data-dpanel="overview">
                    <div class="mlms-info-grid-6">
                        <div class="mlms-info-tile"><small>DURATION</small><strong><?php echo esc_html( $meta['duration'] ); ?></strong></div>
                        <div class="mlms-info-tile"><small>STUDY METHOD</small><strong><?php echo esc_html( $meta['study_method'] ); ?></strong></div>
                        <div class="mlms-info-tile"><small>AWARDING BODY</small><strong><?php echo esc_html( $meta['awarding'] ); ?></strong></div>
                        <div class="mlms-info-tile"><small>ASSESSMENT</small><strong><?php echo esc_html( $meta['assessment'] ); ?></strong></div>
                        <div class="mlms-info-tile"><small>TUTOR SUPPORT</small><strong><?php echo esc_html( $meta['tutor'] ); ?></strong></div>
                        <div class="mlms-info-tile"><small>LEVEL &amp; AWARD</small><strong><?php echo esc_html( $meta['level'] ); ?></strong></div>
                    </div>

                    <?php
                    $glance_items = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $meta['glance'] ) ) );
                    if ( ! empty( $glance_items ) ) :
                        ?>
                        <div class="mlms-detail-card">
                            <h3>Course At A Glance</h3>
                            <ul class="mlms-check-grid">
                                <?php foreach ( $glance_items as $gi ) : ?>
                                    <li>✓ <?php echo esc_html( $gi ); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php
                    $learn_items = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $meta['learn'] ) ) );
                    if ( ! empty( $learn_items ) ) :
                        ?>
                        <div class="mlms-detail-card">
                            <h3>What You'll Learn</h3>
                            <ul class="mlms-check-grid is-green">
                                <?php foreach ( $learn_items as $li ) : ?>
                                    <li>✓ <?php echo esc_html( $li ); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php
                    $req_items = array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', $meta['requirements'] ) ) );
                    if ( ! empty( $req_items ) ) :
                        ?>
                        <div class="mlms-detail-card">
                            <h3>Requirements &amp; Prerequisites</h3>
                            <ul class="mlms-bullet-list">
                                <?php foreach ( $req_items as $ri ) : ?>
                                    <li><?php echo esc_html( $ri ); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php if ( ! empty( $course->post_content ) ) : ?>
                        <div class="mlms-detail-card">
                            <h3>Course Description</h3>
                            <div><?php echo wp_kses_post( wpautop( $course->post_content ) ); ?></div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mlms-dpanel" data-dpanel="curriculum">
                    <div class="mlms-detail-card">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;">
                            <h3 style="margin:0;">Course Curriculum</h3>
                            <span class="mlms-muted" style="margin:0;"><?php echo esc_html( count( $chapters ) . ' Lessons · ' . $meta['duration'] ); ?></span>
                        </div>
                        <?php if ( empty( $chapters ) ) : ?>
                            <p class="mlms-muted">No chapters added yet.</p>
                        <?php else : ?>
                            <div class="mlms-curriculum-list">
                                <?php foreach ( $chapters as $idx => $ch ) : ?>
                                    <?php
                                    $type_lbl = $ch['video_url'] ? 'Video' : ( $ch['pdf_url'] ? 'PDF' : 'Text' );
                                    $ch_url   = add_query_arg( array( 'mlms_course' => $course_id, 'mlms_learn' => '1', 'mlms_ch' => $ch['id'] ), get_permalink() );
                                    ?>
                                    <a href="<?php echo esc_url( $ch_url ); ?>" class="mlms-curr-row">
                                        <span class="mlms-curr-left">
                                            <span class="mlms-curr-num"><?php echo ( 'public' === $ch['access'] ) ? '▶' : '🔒'; ?></span>
                                            <span><?php echo esc_html( $ch['title'] ); ?></span>
                                        </span>
                                        <span class="mlms-curr-right">
                                            <?php if ( 'public' === $ch['access'] ) : ?>
                                                <span class="mlms-preview-pill">Free Preview</span>
                                            <?php endif; ?>
                                            <span><?php echo esc_html( $ch['duration'] ); ?></span>
                                            <span class="mlms-type-pill"><?php echo esc_html( $type_lbl ); ?></span>
                                        </span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ( ! empty( $meta['faqs'] ) ) : ?>
                    <div class="mlms-dpanel" data-dpanel="faq">
                        <div class="mlms-detail-card">
                            <h3>Frequently Asked Questions</h3>
                            <?php
                            foreach ( preg_split( '/\r\n|\r|\n/', trim( $meta['faqs'] ) ) as $line ) :
                                if ( false === strpos( $line, '|' ) ) continue;
                                list( $fq, $fa ) = array_map( 'trim', explode( '|', $line, 2 ) );
                                ?>
                                <div class="mlms-faq-item">
                                    <strong><?php echo esc_html( $fq ); ?></strong>
                                    <p class="mlms-muted" style="margin:4px 0 0;"><?php echo esc_html( $fa ); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <aside class="mlms-detail-sidebar">
                <div class="mlms-sticky-card">
                    <?php if ( $course_media_html ) : ?>
                        <div class="mlms-sidebar-video">
                            <?php echo $course_media_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                        </div>
                    <?php elseif ( has_post_thumbnail( $course_id ) ) : ?>
                        <div class="mlms-sidebar-thumb"><?php echo get_the_post_thumbnail( $course_id, 'medium_large' ); ?></div>
                    <?php endif; ?>

                    <div class="mlms-sidebar-price">
                        <strong><?php echo esc_html( $price_lbl ); ?></strong>
                        <?php if ( ! empty( $meta['old_price'] ) ) : ?>
                            <del>£<?php echo esc_html( $meta['old_price'] ); ?></del>
                            <?php if ( (float) $meta['old_price'] > (float) $meta['price'] ) : ?>
                                <span class="mlms-save-pill"><?php echo ( (float) $meta['price'] <= 0 ) ? '100% FREE' : 'SAVE £' . esc_html( number_format( (float) $meta['old_price'] - (float) $meta['price'], 0 ) ); ?></span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>

                    <div class="mlms-sidebar-cta">
                        <?php echo $course_cta_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                    </div>

                    <ul class="mlms-includes-list">
                        <li>⏱ <?php echo esc_html( $meta['duration'] ); ?> of structured content</li>
                        <li>📖 <?php echo esc_html( count( $chapters ) ); ?> sequential chapters</li>
                        <li>📱 Access on mobile, tablet &amp; desktop</li>
                        <li>🎓 Certificate of Completion (at 100%)</li>
                    </ul>
                </div>

                <div class="mlms-support-card">
                    <h4>Speak With Maxis Directorate</h4>
                    <p class="mlms-muted" style="font-size:13px;">Questions about courses, login, or certificates? Call or WhatsApp us.</p>
                    <?php if ( $wa_num ) : ?>
                        <a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener" class="mlms-btn-wa">Chat on WhatsApp</a>
                    <?php endif; ?>
                    <?php if ( $phone_href ) : ?>
                        <a href="tel:<?php echo esc_attr( $phone_href ); ?>" class="mlms-btn-dark">📞 <?php echo esc_html( $s['phone_primary'] ); ?></a>
                    <?php endif; ?>
                </div>
            </aside>
        </div>

        <script>
        (function(){
            document.querySelectorAll('.mlms-dtab').forEach(function(btn){
                btn.addEventListener('click', function(){
                    var t = btn.getAttribute('data-dtab');
                    document.querySelectorAll('.mlms-dtab').forEach(function(b){ b.classList.remove('active'); });
                    document.querySelectorAll('.mlms-dpanel').forEach(function(p){ p.classList.remove('active'); });
                    btn.classList.add('active');
                    document.querySelector('.mlms-dpanel[data-dpanel="' + t + '"]').classList.add('active');
                });
            });
        })();
        </script>
        <?php
    }

    private function render_course_player( $course_id ) {
        $course = get_post( $course_id );
        if ( ! $course || ! in_array( $course->post_type, array( 'mc_elearning', 'mc_course' ), true ) ) {
            echo '<p>Course not found.</p>';
            return;
        }

        $logged_in = is_user_logged_in();
        $user_id   = $logged_in ? get_current_user_id() : 0;
        if ( $logged_in ) {
            $this->enroll_user( $user_id, $course_id );
        }

        $chapters     = mc_lms_get_course_chapters( $course_id );
        $prog         = $logged_in ? mc_lms_get_student_progress( $user_id, $course_id ) : array( 'total' => count( $chapters ), 'completed' => 0, 'percent' => 0, 'is_done' => false, 'done_ids' => array() );
        $options      = mc_lms_get_options();
        $active_ch_id = ! empty( $_GET['mlms_ch'] ) ? sanitize_key( wp_unslash( $_GET['mlms_ch'] ) ) : ( ! empty( $chapters ) ? $chapters[0]['id'] : '' );
        $active_ch    = null;
        $active_index = 0;
        foreach ( $chapters as $idx => $ch ) {
            if ( $ch['id'] === $active_ch_id ) { $active_ch = $ch; $active_index = $idx; break; }
        }
        if ( ! $active_ch && ! empty( $chapters ) ) { $active_ch = $chapters[0]; $active_index = 0; }
        $prev_ch = ( $active_index > 0 ) ? $chapters[ $active_index - 1 ] : null;
        $next_ch = ( $active_index + 1 < count( $chapters ) ) ? $chapters[ $active_index + 1 ] : null;

        $certs    = $logged_in ? get_user_meta( $user_id, '_mlms_certificates', true ) : array();
        $reqs     = $logged_in ? get_user_meta( $user_id, '_mlms_cert_requests', true ) : array();
        $has_cert = is_array( $certs ) && ! empty( $certs[ $course_id ] );
        $has_req  = is_array( $reqs ) && ! empty( $reqs[ $course_id ] ) && 'requested' === $reqs[ $course_id ]['status'];

        $this->render_account_bar();
        ?>
        <div class="mlms-player-top">
            <div>
                <a class="mlms-back-link" href="<?php echo esc_url( add_query_arg( 'mlms_course', $course_id, remove_query_arg( array( 'mlms_learn', 'mlms_ch', 'mlms_cert' ) ) ) ); ?>">← Back to Course Overview</a>
                <h2><?php echo esc_html( $course->post_title ); ?></h2>
            </div>
            <div class="mlms-player-progress">
                <?php if ( $logged_in ) : ?>
                    <div class="mlms-progress-bar"><span style="width:<?php echo esc_attr( $prog['percent'] ); ?>%;"></span></div>
                    <small><?php echo esc_html( $prog['completed'] . ' of ' . $prog['total'] . ' chapters completed (' . $prog['percent'] . '%)' ); ?></small>
                    <?php if ( $has_cert ) : ?>
                        <a class="mlms-btn-gold" href="<?php echo esc_url( add_query_arg( 'mlms_cert', $course_id, get_permalink() ) ); ?>">🎓 View / Print Certificate</a>
                    <?php elseif ( $has_req ) : ?>
                        <span class="mlms-done-pill" style="background:#FEF3C7;color:#92400E;">⏳ Certificate Request Sent</span>
                    <?php elseif ( $prog['is_done'] ) : ?>
                        <form method="post" style="margin:0;">
                            <?php wp_nonce_field( 'mlms_portal_action', 'mlms_nonce' ); ?>
                            <input type="hidden" name="mlms_action" value="request_certificate" />
                            <input type="hidden" name="course_id" value="<?php echo esc_attr( $course_id ); ?>" />
                            <button type="submit" class="mlms-btn-gold">🎓 Claim Your Certificate</button>
                        </form>
                    <?php endif; ?>
                <?php else : ?>
                    <small>Register with email verification to track progress &amp; earn a certificate.</small>
                <?php endif; ?>
            </div>
        </div>

        <div class="mlms-player-grid">
            <aside class="mlms-sidebar">
                <h4>Course Chapters</h4>
                <?php if ( empty( $chapters ) ) : ?>
                    <p class="mlms-muted">No chapters added yet.</p>
                <?php else : ?>
                    <ul class="mlms-lesson-list">
                        <?php foreach ( $chapters as $idx => $ch ) : ?>
                            <?php
                            $is_done       = $logged_in && in_array( $ch['id'], $prog['done_ids'], true );
                            $is_active     = $active_ch && $active_ch['id'] === $ch['id'];
                            $prev_done     = ( 0 === $idx ) || ( $logged_in && in_array( $chapters[ $idx - 1 ]['id'], $prog['done_ids'], true ) );
                            $is_seq_locked = ( 'public' !== $ch['access'] ) && ( ! $logged_in || ! $prev_done );
                            $url           = add_query_arg( array( 'mlms_course' => $course_id, 'mlms_learn' => '1', 'mlms_ch' => $ch['id'] ), get_permalink() );
                            ?>
                            <li class="<?php echo $is_active ? 'active' : ''; ?>">
                                <a href="<?php echo esc_url( $url ); ?>">
                                    <span class="mlms-check <?php echo $is_done ? 'done' : ''; ?>"><?php echo $is_done ? '✓' : ( $is_seq_locked ? '🔒' : ( $idx + 1 ) ); ?></span>
                                    <span>
                                        <?php echo esc_html( $ch['title'] ); ?>
                                        <?php if ( 'public' === $ch['access'] ) : ?>
                                            <small style="display:block;color:#059669;font-size:11px;">Public Preview</small>
                                        <?php endif; ?>
                                    </span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </aside>

            <main class="mlms-lesson-main">
                <?php if ( $active_ch ) : ?>
                    <?php
                    $prev_done = ( 0 === $active_index ) || ( $logged_in && in_array( $chapters[ $active_index - 1 ]['id'], $prog['done_ids'], true ) );
                    $can_view  = ( 'public' === $active_ch['access'] ) || ( $logged_in && $prev_done );
                    if ( ! $logged_in && 'public' !== $active_ch['access'] ) :
                        ?>
                        <div class="mlms-lesson-header"><h3>🔒 <?php echo esc_html( $active_ch['title'] ); ?></h3></div>
                        <p class="mlms-muted">Register with email verification or sign in below to unlock chapters, track progress, and request your Certificate.</p>
                        <?php $this->render_auth_forms( $course_id ); ?>
                    <?php elseif ( $logged_in && ! $can_view ) : ?>
                        <div class="mlms-lesson-header"><h3>🔒 <?php echo esc_html( $active_ch['title'] ); ?></h3></div>
                        <p class="mlms-muted">Please complete the previous chapter (<strong><?php echo esc_html( $chapters[ $active_index - 1 ]['title'] ); ?></strong>) first to unlock this chapter.</p>
                        <a class="mlms-btn-primary" href="<?php echo esc_url( add_query_arg( array( 'mlms_course' => $course_id, 'mlms_learn' => '1', 'mlms_ch' => $chapters[ $active_index - 1 ]['id'] ), get_permalink() ) ); ?>">← Go to Previous Chapter</a>
                    <?php else : ?>
                        <?php
                        $video_url  = $active_ch['video_url'];
                        $image_url  = $active_ch['image_url'];
                        $pdf_url    = $active_ch['pdf_url'];
                        $ch_done    = $logged_in && in_array( $active_ch['id'], $prog['done_ids'], true );
                        $viewer_url = ( $pdf_url && ! empty( $options['disable_dl'] ) ) ? $pdf_url . '#toolbar=0&navpanes=0' : $pdf_url;
                        ?>
                        <div class="mlms-lesson-header">
                            <h3><?php echo esc_html( $active_ch['title'] ); ?></h3>
                            <?php if ( $ch_done ) : ?>
                                <span class="mlms-done-pill">✓ Completed</span>
                            <?php elseif ( 'public' === $active_ch['access'] && ! $logged_in ) : ?>
                                <span class="mlms-done-pill">Public Preview</span>
                            <?php endif; ?>
                        </div>

                        <?php if ( $video_url ) : ?>
                            <div class="mlms-video-box">
                                <?php
                                $embed = wp_oembed_get( $video_url );
                                echo $embed ? $embed : '<video controls controlsList="nodownload" src="' . esc_url( $video_url ) . '"></video>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                                ?>
                            </div>
                        <?php endif; ?>

                        <?php if ( $image_url ) : ?>
                            <div class="mlms-chapter-image"><img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $active_ch['title'] ); ?>" /></div>
                        <?php endif; ?>

                        <?php if ( $pdf_url ) : ?>
                            <div class="mlms-pdf-box"><iframe src="<?php echo esc_url( $viewer_url ); ?>" title="<?php echo esc_attr( $active_ch['title'] ); ?>"></iframe></div>
                        <?php endif; ?>

                        <?php if ( ! empty( $active_ch['notes'] ) ) : ?>
                            <div class="mlms-lesson-notes"><?php echo wp_kses_post( wpautop( $active_ch['notes'] ) ); ?></div>
                        <?php endif; ?>

                        <div class="mlms-lesson-footer" style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
                            <div>
                                <?php if ( $logged_in && ! $ch_done ) : ?>
                                    <form method="post" id="mlms-complete-form" data-ajax-url="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
                                        <?php wp_nonce_field( 'mlms_portal_action', 'mlms_nonce' ); ?>
                                        <input type="hidden" name="mlms_action" value="complete_chapter" />
                                        <input type="hidden" name="course_id" value="<?php echo esc_attr( $course_id ); ?>" />
                                        <input type="hidden" name="chapter_id" value="<?php echo esc_attr( $active_ch['id'] ); ?>" />
                                        <button type="submit" class="mlms-btn-primary" id="mlms-complete-btn">Mark Chapter Complete &amp; Continue →</button>
                                    </form>
                                    <script>
                                    (function(){
                                        var form = document.getElementById('mlms-complete-form');
                                        if (!form) return;
                                        var bar = document.querySelector('.mlms-player-progress .mlms-progress-bar span');
                                        var txt = document.querySelector('.mlms-player-progress small');
                                        var btn = document.getElementById('mlms-complete-btn');
                                        var nextLink = document.querySelector('.mlms-lesson-footer a.mlms-btn-outline[href*="mlms_ch="]');

                                        function triggerComplete(autoAdvance) {
                                            if (btn) { btn.disabled = true; btn.textContent = 'Saving Progress...'; }
                                            var fd = new FormData(form);
                                            fd.set('action', 'mc_lms_complete_chapter');
                                            fetch(form.getAttribute('data-ajax-url'), { method: 'POST', body: fd })
                                                .then(function(r){ return r.json(); })
                                                .then(function(res){
                                                    if (res && res.success && res.data) {
                                                        var d = res.data;
                                                        if (bar) bar.style.width = d.percent + '%';
                                                        if (txt) txt.textContent = d.completed + ' of ' + d.total + ' chapters completed (' + d.percent + '%)';
                                                        var activeCheck = document.querySelector('.mlms-lesson-list li.active .mlms-check');
                                                        if (activeCheck) { activeCheck.classList.add('done'); activeCheck.textContent = '✓'; }
                                                        if (autoAdvance) {
                                                            if (nextLink && !d.is_done) {
                                                                setTimeout(function(){ window.location.href = nextLink.href; }, 450);
                                                            } else {
                                                                setTimeout(function(){ window.location.reload(); }, 450);
                                                            }
                                                        } else if (btn) {
                                                            btn.textContent = '✓ Completed (' + d.percent + '%)';
                                                        }
                                                    } else {
                                                        form.submit();
                                                    }
                                                })
                                                .catch(function(){ form.submit(); });
                                        }

                                        form.addEventListener('submit', function(e){
                                            e.preventDefault();
                                            triggerComplete(true);
                                        });

                                        var vid = document.querySelector('.mlms-video-box video');
                                        if (vid) {
                                            vid.addEventListener('ended', function(){ triggerComplete(false); });
                                        }
                                    })();
                                    </script>
                                <?php elseif ( ! $logged_in ) : ?>
                                    <p class="mlms-muted" style="margin:0;">Register free to unlock remaining chapters &amp; claim your certificate.</p>
                                <?php elseif ( $has_cert ) : ?>
                                    <a class="mlms-btn-gold" href="<?php echo esc_url( add_query_arg( 'mlms_cert', $course_id, get_permalink() ) ); ?>">🎓 View / Print Certificate</a>
                                <?php elseif ( $has_req ) : ?>
                                    <span class="mlms-muted">⏳ Certificate requested — waiting for admin approval.</span>
                                <?php elseif ( $prog['is_done'] ) : ?>
                                    <form method="post" style="margin:0;">
                                        <?php wp_nonce_field( 'mlms_portal_action', 'mlms_nonce' ); ?>
                                        <input type="hidden" name="mlms_action" value="request_certificate" />
                                        <input type="hidden" name="course_id" value="<?php echo esc_attr( $course_id ); ?>" />
                                        <button type="submit" class="mlms-btn-gold">🎓 Claim Your Certificate</button>
                                    </form>
                                <?php else : ?>
                                    <span class="mlms-muted">✓ Chapter completed.</span>
                                <?php endif; ?>
                            </div>
                            <div style="display:flex;gap:8px;">
                                <?php if ( $prev_ch ) : ?>
                                    <a class="mlms-btn-outline" href="<?php echo esc_url( add_query_arg( array( 'mlms_course' => $course_id, 'mlms_learn' => '1', 'mlms_ch' => $prev_ch['id'] ), get_permalink() ) ); ?>">← Previous</a>
                                <?php endif; ?>
                                <?php if ( $next_ch ) : ?>
                                    <a class="mlms-btn-outline" href="<?php echo esc_url( add_query_arg( array( 'mlms_course' => $course_id, 'mlms_learn' => '1', 'mlms_ch' => $next_ch['id'] ), get_permalink() ) ); ?>">Next →</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </main>
        </div>
        <?php
    }

    public function render_single_elearning( $course_id ) {
        ob_start();
        echo '<div class="mlms-wrap">';
        if ( $this->flash_error ) echo '<div class="mlms-alert-error">' . esc_html( $this->flash_error ) . '</div>';
        if ( $this->flash_success ) echo '<div class="mlms-alert-success">' . esc_html( $this->flash_success ) . '</div>';
        if ( ! empty( $_GET['mlms_cert'] ) && is_user_logged_in() ) {
            $this->render_certificate_view( (int) $_GET['mlms_cert'] );
        } elseif ( is_user_logged_in() && ! empty( $_GET['mlms_tab'] ) && in_array( $_GET['mlms_tab'], array( 'certificates', 'profile', 'history', 'password' ), true ) ) {
            $tab = sanitize_key( wp_unslash( $_GET['mlms_tab'] ) );
            if ( 'certificates' === $tab ) {
                $this->render_certificates_tab();
            } elseif ( 'profile' === $tab ) {
                $this->render_profile_tab();
            } elseif ( 'history' === $tab ) {
                $this->render_history_tab();
            } else {
                $this->render_password_tab();
            }
        } elseif ( ! empty( $_GET['mlms_learn'] ) || ! empty( $_GET['mlms_ch'] ) ) {
            $this->render_course_player( $course_id );
        } else {
            $this->render_course_detail( $course_id );
        }
        echo '</div>';
        return ob_get_clean();
    }

    private function render_certificate_view( $course_id ) {
        $course = get_post( $course_id );
        if ( ! $course || ! in_array( $course->post_type, array( 'mc_elearning', 'mc_course' ), true ) ) {
            echo '<p>Course not found.</p>';
            return;
        }

        $user    = wp_get_current_user();
        $prog    = mc_lms_get_student_progress( $user->ID, $course_id );
        $options = mc_lms_get_options();
        $certs   = get_user_meta( $user->ID, '_mlms_certificates', true );

        if ( ! $prog['is_done'] || ! is_array( $certs ) || empty( $certs[ $course_id ] ) ) {
            echo '<div class="mlms-alert-error">Your certificate has not been approved yet. Complete 100% of chapters and click <strong>Claim Your Certificate</strong>.</div>';
            echo '<a class="mlms-btn-primary" href="' . esc_url( add_query_arg( array( 'mlms_course' => $course_id, 'mlms_learn' => '1' ), remove_query_arg( 'mlms_cert' ) ) ) . '">Return to Course</a>';
            return;
        }

        $cert      = $certs[ $course_id ];
        $is_custom = ! empty( $cert['type'] ) && 'custom' === $cert['type'] && ! empty( $cert['file_url'] );

        if ( $is_custom ) :
            $is_pdf = false !== strpos( strtolower( (string) ( $cert['file_mime'] ?? '' ) . $cert['file_url'] ), 'pdf' );
            ?>
            <div class="mlms-cert-actions mlms-no-print">
                <a class="mlms-btn-outline" href="<?php echo esc_url( add_query_arg( array( 'mlms_course' => $course_id, 'mlms_learn' => '1' ), remove_query_arg( 'mlms_cert' ) ) ); ?>">← Back to Course</a>
                <a class="mlms-btn-primary" href="<?php echo esc_url( $cert['file_url'] ); ?>" download target="_blank" rel="noopener">⬇ Download Certificate</a>
                <?php if ( $is_pdf ) : ?>
                    <button type="button" class="mlms-btn-outline" onclick="var f=document.getElementById('mlms-cert-pdf-frame');try{f.contentWindow.focus();f.contentWindow.print();}catch(e){window.open('<?php echo esc_url( $cert['file_url'] ); ?>','_blank');}">🖨️ Print Certificate</button>
                <?php else : ?>
                    <button type="button" class="mlms-btn-outline" onclick="window.print()">🖨️ Print Certificate</button>
                <?php endif; ?>
            </div>
            <div class="mlms-detail-card" style="text-align:center;">
                <p class="mlms-muted mlms-no-print" style="margin:0 0 12px;">Certificate ID: <strong><?php echo esc_html( $cert['code'] ); ?></strong> · Issued <?php echo esc_html( $cert['issued_at'] ); ?></p>
                <div id="mlms-certificate-print">
                    <?php if ( $is_pdf ) : ?>
                        <iframe id="mlms-cert-pdf-frame" src="<?php echo esc_url( $cert['file_url'] ); ?>" style="width:100%;height:760px;border:1px solid #E2E8F0;border-radius:12px;" title="Student Certificate PDF"></iframe>
                    <?php else : ?>
                        <img src="<?php echo esc_url( $cert['file_url'] ); ?>" alt="<?php echo esc_attr( $course->post_title . ' Certificate' ); ?>" style="max-width:100%;height:auto;border-radius:12px;box-shadow:0 10px 30px rgba(15,23,42,0.12);" />
                    <?php endif; ?>
                </div>
            </div>
            <?php
            return;
        endif;
        ?>
        <div class="mlms-cert-actions mlms-no-print">
            <a class="mlms-btn-outline" href="<?php echo esc_url( add_query_arg( array( 'mlms_course' => $course_id, 'mlms_learn' => '1' ), remove_query_arg( 'mlms_cert' ) ) ); ?>">← Back to Course</a>
            <button type="button" class="mlms-btn-primary" onclick="window.print()">🖨️ Print / Save Certificate as PDF</button>
        </div>

        <div class="mlms-certificate" id="mlms-certificate-print">
            <div class="mlms-cert-inner">
                <div class="mlms-cert-org"><?php echo esc_html( $options['org_name'] ); ?></div>
                <div class="mlms-cert-heading">Certificate of Completion</div>
                <div class="mlms-cert-sub">This is to proudly certify that</div>
                <div class="mlms-cert-student"><?php echo esc_html( $user->display_name ); ?></div>
                <div class="mlms-cert-sub">has successfully completed all required training modules for</div>
                <div class="mlms-cert-course"><?php echo esc_html( $course->post_title ); ?></div>

                <div class="mlms-cert-footer">
                    <div class="mlms-cert-col">
                        <div class="mlms-cert-line"><?php echo esc_html( $cert['issued_at'] ); ?></div>
                        <small>Date of Completion</small>
                    </div>
                    <div class="mlms-cert-seal">★ VERIFIED ★</div>
                    <div class="mlms-cert-col">
                        <div class="mlms-cert-line"><?php echo esc_html( $options['signatory_name'] ); ?></div>
                        <small><?php echo esc_html( $options['signatory_title'] ); ?></small>
                    </div>
                </div>
                <div class="mlms-cert-id">Certificate ID: <?php echo esc_html( $cert['code'] ); ?></div>
            </div>
        </div>
        <?php
    }
}
$GLOBALS['mc_lms_frontend'] = new MC_LMS_Frontend();
