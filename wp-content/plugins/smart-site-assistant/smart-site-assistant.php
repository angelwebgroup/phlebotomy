<?php
/**
 * Plugin Name: Smart Site Assistant
 * Plugin URI:  https://example.com/smart-site-assistant
 * Description: Instant, zero-cost, zero-limit AI-style website assistant that answers visitor questions directly from your WordPress content with a modern, human-like chat interface.
 * Version:     1.2.2
 * Author:      Custom Build
 * License:     GPL-2.0+
 * Text Domain: smart-site-assistant
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'SSA_VERSION', '1.2.2' );
define( 'SSA_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SSA_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once SSA_PLUGIN_DIR . 'includes/class-ssa-engine.php';
require_once SSA_PLUGIN_DIR . 'includes/class-ssa-admin.php';

/**
 * Default plugin options.
 */
function ssa_get_default_options() {
    $site_name = get_bloginfo( 'name' ) ? get_bloginfo( 'name' ) : 'our website';
    return array(
        'enabled'          => 1,
        'bot_name'         => 'Maxis Agent',
        'accent_color'     => '#0C8870',
        'welcome_title'    => 'Ask AI — How can I help you today?',
        'featured_title'   => 'Help me find what I need',
        'featured_sub'     => "Tell me what you're trying to do and I'll point you in the right direction.",
        'input_placeholder'=> 'Ask AI anything about ' . $site_name . '...',
        'disclaimer'       => 'Instant answers from ' . $site_name . ' content.',
        'contact_url'            => home_url( '/contact/' ),
        'notify_email'           => get_option( 'admin_email' ),
        'ask_lead_after_answer'  => 0,
        'post_types'             => array( 'page', 'post', 'mc_course', 'mc_elearning' ),
        'custom_qa'        => "What are your hours? | You can reach us through our website anytime, or visit our Contact page for full support hours.\nHow can I contact you? | You can reach our team directly via the Contact page on this website.",
    );
}

/**
 * Get merged plugin options.
 */
function ssa_get_options() {
    $saved = get_option( 'ssa_options', array() );
    if ( ! is_array( $saved ) ) {
        $saved = array();
    }
    return wp_parse_args( $saved, ssa_get_default_options() );
}

/**
 * Clear cached content index whenever posts or settings change.
 */
function ssa_clear_index_cache() {
    delete_transient( 'ssa_content_index_v1' );
}

/**
 * Register internal lead storage post type on init.
 */
function ssa_register_post_types() {
    register_post_type(
        'ssa_lead',
        array(
            'label'       => 'Assistant Leads',
            'public'      => false,
            'show_ui'     => false,
            'rewrite'     => false,
            'query_var'   => false,
            'supports'    => array( 'title' ),
        )
    );
}
add_action( 'init', 'ssa_register_post_types' );

/**
 * Initialize plugin hooks.
 */
function ssa_init() {
    if ( is_admin() ) {
        new SSA_Admin();
    }

    add_action( 'rest_api_init', 'ssa_register_rest_routes' );
    add_action( 'wp_ajax_ssa_chat', 'ssa_ajax_chat_handler' );
    add_action( 'wp_ajax_nopriv_ssa_chat', 'ssa_ajax_chat_handler' );
    add_action( 'save_post', 'ssa_clear_index_cache' );
    add_action( 'update_option_ssa_options', 'ssa_clear_index_cache' );

    $options = ssa_get_options();
    if ( ! empty( $options['enabled'] ) && ! is_admin() ) {
        add_action( 'wp_enqueue_scripts', 'ssa_enqueue_assets' );
        add_action( 'wp_footer', 'ssa_render_widget_container' );
    }
}
add_action( 'plugins_loaded', 'ssa_init' );

/**
 * Register REST API endpoint for instant chat.
 */
function ssa_register_rest_routes() {
    register_rest_route(
        'ssa/v1',
        '/chat',
        array(
            'methods'             => 'POST',
            'callback'            => 'ssa_rest_chat_handler',
            'permission_callback' => '__return_true',
        )
    );
}

/**
 * REST handler.
 */
function ssa_rest_chat_handler( WP_REST_Request $request ) {
    $params  = $request->get_json_params();
    $message = isset( $params['message'] ) ? sanitize_text_field( wp_unslash( $params['message'] ) ) : '';
    $action  = isset( $params['action'] ) ? sanitize_text_field( wp_unslash( $params['action'] ) ) : '';
    $context = isset( $params['context'] ) && is_array( $params['context'] ) ? $params['context'] : array();

    $engine   = new SSA_Engine();
    $response = $engine->answer( $message, $action, $context );

    return rest_ensure_response( $response );
}

/**
 * AJAX fallback handler (works even if REST permalinks are disabled).
 */
function ssa_ajax_chat_handler() {
    $raw     = file_get_contents( 'php://input' );
    $params  = json_decode( $raw, true );
    if ( ! is_array( $params ) ) {
        $params = $_POST;
    }

    $message = isset( $params['message'] ) ? sanitize_text_field( wp_unslash( $params['message'] ) ) : '';
    $action  = isset( $params['action'] ) ? sanitize_text_field( wp_unslash( $params['action'] ) ) : '';
    $context = isset( $params['context'] ) && is_array( $params['context'] ) ? $params['context'] : array();

    $engine   = new SSA_Engine();
    $response = $engine->answer( $message, $action, $context );

    wp_send_json_success( $response );
}

/**
 * Enqueue widget CSS & JS.
 */
function ssa_enqueue_assets() {
    $options = ssa_get_options();

    wp_enqueue_style(
        'ssa-widget-css',
        SSA_PLUGIN_URL . 'assets/css/widget.css',
        array(),
        SSA_VERSION
    );

    // Inject custom accent color cleanly.
    $accent = sanitize_hex_color( $options['accent_color'] );
    if ( ! $accent ) {
        $accent = '#0C8870';
    }
    $inline_css = ':root { --ssa-accent: ' . $accent . '; }';
    wp_add_inline_style( 'ssa-widget-css', $inline_css );

    wp_enqueue_script(
        'ssa-widget-js',
        SSA_PLUGIN_URL . 'assets/js/widget.js',
        array(),
        SSA_VERSION,
        true
    );

    $engine       = new SSA_Engine();
    $quick_topics = $engine->get_quick_topics( 3 );
    $contact_url  = ! empty( $options['contact_url'] ) ? $options['contact_url'] : home_url( '/contact/' );

    wp_localize_script(
        'ssa-widget-js',
        'SSA_CONFIG',
        array(
            'restUrl'           => esc_url_raw( rest_url( 'ssa/v1/chat' ) ),
            'ajaxUrl'           => esc_url_raw( admin_url( 'admin-ajax.php?action=ssa_chat' ) ),
            'nonce'             => wp_create_nonce( 'wp_rest' ),
            'botName'           => $options['bot_name'],
            'welcomeTitle'      => $options['welcome_title'],
            'featuredTitle'     => $options['featured_title'],
            'featuredSub'       => $options['featured_sub'],
            'inputPlaceholder'  => $options['input_placeholder'],
            'disclaimer'        => $options['disclaimer'],
            'contactUrl'        => esc_url_raw( $contact_url ),
            'bookUrl'           => esc_url_raw( home_url( '/book-your-clinic-slot/' ) ),
            'quickTopics'       => $quick_topics,
        )
    );
}

/**
 * Render root mount element in footer.
 */
function ssa_render_widget_container() {
    echo '<div id="ssa-chat-root" aria-live="polite"></div>';
}
