<?php
/**
 * WordPress Admin Settings Page for Smart Site Assistant.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SSA_Admin {

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_menu' ) );
        add_action( 'admin_init', array( $this, 'register_settings' ) );
    }

    public function add_menu() {
        add_options_page(
            'Smart Site Assistant',
            'Smart Assistant',
            'manage_options',
            'smart-site-assistant',
            array( $this, 'render_page' )
        );
    }

    public function register_settings() {
        register_setting(
            'ssa_settings_group',
            'ssa_options',
            array( $this, 'sanitize_options' )
        );
    }

    public function sanitize_options( $input ) {
        $defaults = ssa_get_default_options();
        $clean    = array();

        $clean['enabled']           = ! empty( $input['enabled'] ) ? 1 : 0;
        $clean['bot_name']          = isset( $input['bot_name'] ) ? sanitize_text_field( $input['bot_name'] ) : $defaults['bot_name'];
        $clean['accent_color']      = isset( $input['accent_color'] ) ? sanitize_hex_color( $input['accent_color'] ) : $defaults['accent_color'];
        if ( empty( $clean['accent_color'] ) ) {
            $clean['accent_color'] = $defaults['accent_color'];
        }
        $clean['welcome_title']     = isset( $input['welcome_title'] ) ? sanitize_text_field( $input['welcome_title'] ) : $defaults['welcome_title'];
        $clean['featured_title']    = isset( $input['featured_title'] ) ? sanitize_text_field( $input['featured_title'] ) : $defaults['featured_title'];
        $clean['featured_sub']      = isset( $input['featured_sub'] ) ? sanitize_text_field( $input['featured_sub'] ) : $defaults['featured_sub'];
        $clean['input_placeholder'] = isset( $input['input_placeholder'] ) ? sanitize_text_field( $input['input_placeholder'] ) : $defaults['input_placeholder'];
        $clean['disclaimer']        = isset( $input['disclaimer'] ) ? sanitize_text_field( $input['disclaimer'] ) : $defaults['disclaimer'];
        $clean['contact_url']           = isset( $input['contact_url'] ) ? esc_url_raw( $input['contact_url'] ) : $defaults['contact_url'];
        $clean['notify_email']          = isset( $input['notify_email'] ) ? sanitize_email( $input['notify_email'] ) : '';
        $clean['ask_lead_after_answer'] = ! empty( $input['ask_lead_after_answer'] ) ? 1 : 0;
        $clean['custom_qa']             = isset( $input['custom_qa'] ) ? sanitize_textarea_field( $input['custom_qa'] ) : '';

        $clean['post_types'] = array();
        if ( ! empty( $input['post_types'] ) && is_array( $input['post_types'] ) ) {
            foreach ( $input['post_types'] as $pt ) {
                $clean['post_types'][] = sanitize_key( $pt );
            }
        }
        if ( empty( $clean['post_types'] ) ) {
            $clean['post_types'] = array( 'page', 'post' );
        }

        return $clean;
    }

    public function render_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }
        $options    = ssa_get_options();
        $post_types = get_post_types( array( 'public' => true ), 'objects' );
        ?>
        <div class="wrap">
            <h1>Smart Site Assistant</h1>
            <p>Instant, zero-cost, zero-limit website assistant that answers visitors directly from your WordPress content.</p>

            <form method="post" action="options.php">
                <?php settings_fields( 'ssa_settings_group' ); ?>
                <table class="form-table" role="presentation">
                    <tr>
                        <th scope="row">Enable Chat Widget</th>
                        <td>
                            <label>
                                <input type="checkbox" name="ssa_options[enabled]" value="1" <?php checked( 1, $options['enabled'] ); ?> />
                                Show the floating assistant on the website
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="ssa_bot_name">Assistant Name</label></th>
                        <td>
                            <input type="text" id="ssa_bot_name" name="ssa_options[bot_name]" value="<?php echo esc_attr( $options['bot_name'] ); ?>" class="regular-text" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="ssa_accent_color">Accent Color</label></th>
                        <td>
                            <input type="color" id="ssa_accent_color" name="ssa_options[accent_color]" value="<?php echo esc_attr( $options['accent_color'] ); ?>" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="ssa_welcome_title">Welcome Heading</label></th>
                        <td>
                            <input type="text" id="ssa_welcome_title" name="ssa_options[welcome_title]" value="<?php echo esc_attr( $options['welcome_title'] ); ?>" class="large-text" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="ssa_featured_title">Featured Action Title</label></th>
                        <td>
                            <input type="text" id="ssa_featured_title" name="ssa_options[featured_title]" value="<?php echo esc_attr( $options['featured_title'] ); ?>" class="large-text" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="ssa_featured_sub">Featured Action Subtitle</label></th>
                        <td>
                            <input type="text" id="ssa_featured_sub" name="ssa_options[featured_sub]" value="<?php echo esc_attr( $options['featured_sub'] ); ?>" class="large-text" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="ssa_input_placeholder">Input Placeholder</label></th>
                        <td>
                            <input type="text" id="ssa_input_placeholder" name="ssa_options[input_placeholder]" value="<?php echo esc_attr( $options['input_placeholder'] ); ?>" class="regular-text" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="ssa_disclaimer">Footer Disclaimer</label></th>
                        <td>
                            <input type="text" id="ssa_disclaimer" name="ssa_options[disclaimer]" value="<?php echo esc_attr( $options['disclaimer'] ); ?>" class="large-text" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="ssa_contact_url">Fallback Contact URL</label></th>
                        <td>
                            <input type="url" id="ssa_contact_url" name="ssa_options[contact_url]" value="<?php echo esc_attr( $options['contact_url'] ); ?>" class="regular-text" />
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="ssa_notify_email">Lead Notification Email</label></th>
                        <td>
                            <input type="email" id="ssa_notify_email" name="ssa_options[notify_email]" value="<?php echo esc_attr( $options['notify_email'] ); ?>" class="regular-text" />
                            <p class="description">Receive an email when a visitor shares their name, email, or phone. Leave empty to only save in WordPress.</p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Proactive Lead Capture</th>
                        <td>
                            <label>
                                <input type="checkbox" name="ssa_options[ask_lead_after_answer]" value="1" <?php checked( 1, $options['ask_lead_after_answer'] ); ?> />
                                Offer quick contact form after every answer (otherwise shown on contact requests, registration/form pages, and fallbacks)
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Searchable Content Types</th>
                        <td>
                            <?php foreach ( $post_types as $pt ) : ?>
                                <?php if ( 'attachment' === $pt->name ) { continue; } ?>
                                <label style="display:inline-block;margin-right:16px;">
                                    <input type="checkbox" name="ssa_options[post_types][]" value="<?php echo esc_attr( $pt->name ); ?>"
                                        <?php checked( in_array( $pt->name, (array) $options['post_types'], true ) ); ?> />
                                    <?php echo esc_html( $pt->label ); ?>
                                </label>
                            <?php endforeach; ?>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="ssa_custom_qa">Custom Q&amp;A Pairs</label></th>
                        <td>
                            <textarea id="ssa_custom_qa" name="ssa_options[custom_qa]" rows="8" class="large-text code"><?php echo esc_textarea( $options['custom_qa'] ); ?></textarea>
                            <p class="description">One per line in the format: <code>Question | Human-style answer</code>. These are checked before searching site pages.</p>
                        </td>
                    </tr>
                </table>
                <?php submit_button( 'Save Assistant Settings' ); ?>
            </form>

            <hr style="margin: 30px 0;" />
            <h2>Captured Visitor Leads</h2>
            <?php
            $leads = get_posts(
                array(
                    'post_type'      => 'ssa_lead',
                    'post_status'    => 'publish',
                    'posts_per_page' => 50,
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                )
            );
            if ( empty( $leads ) ) :
                echo '<p>No visitor leads captured yet.</p>';
            else :
                ?>
                <table class="widefat striped" style="max-width: 960px;">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Interested Course</th>
                            <th>Question / Topic</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ( $leads as $lead ) : ?>
                            <tr>
                                <td><?php echo esc_html( get_the_date( 'Y-m-d H:i', $lead ) ); ?></td>
                                <td><?php echo esc_html( get_post_meta( $lead->ID, '_ssa_name', true ) ?: '—' ); ?></td>
                                <td><?php echo esc_html( get_post_meta( $lead->ID, '_ssa_email', true ) ?: '—' ); ?></td>
                                <td><?php echo esc_html( get_post_meta( $lead->ID, '_ssa_phone', true ) ?: '—' ); ?></td>
                                <td><?php echo esc_html( get_post_meta( $lead->ID, '_ssa_course', true ) ?: '—' ); ?></td>
                                <td><?php echo esc_html( get_post_meta( $lead->ID, '_ssa_question', true ) ?: '—' ); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
        <?php
    }
}
