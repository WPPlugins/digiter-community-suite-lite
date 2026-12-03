<?php
/** WordPress administration and setup. @package DigiterCommunitySuiteLite */
defined( 'ABSPATH' ) || exit;

final class DGCS_Lite_Admin {
	public static function boot() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'styles' ) );
		add_action( 'admin_post_dgcs_lite_setup', array( __CLASS__, 'setup' ) );
		add_action( 'add_meta_boxes', array( __CLASS__, 'boxes' ) );
		add_action( 'save_post_' . DGCS_Lite::TOPIC, array( __CLASS__, 'save_closed' ) );
		add_filter( 'manage_' . DGCS_Lite::REPLY . '_posts_columns', array( __CLASS__, 'columns' ) );
		add_action( 'manage_' . DGCS_Lite::REPLY . '_posts_custom_column', array( __CLASS__, 'column' ), 10, 2 );
		add_filter( 'parent_file', array( __CLASS__, 'parent_menu' ) );
	}

	public static function menu() {
		add_menu_page( __( 'Digiter Community Suite Lite', 'digiter-community-suite-lite' ), __( 'Community Lite', 'digiter-community-suite-lite' ), 'manage_options', 'digiter-community-suite-lite', array( __CLASS__, 'dashboard' ), 'dashicons-format-chat', 58 );
		add_submenu_page( 'digiter-community-suite-lite', __( 'Dashboard', 'digiter-community-suite-lite' ), __( 'Dashboard', 'digiter-community-suite-lite' ), 'manage_options', 'digiter-community-suite-lite', array( __CLASS__, 'dashboard' ) );
		add_submenu_page( 'digiter-community-suite-lite', __( 'Topics', 'digiter-community-suite-lite' ), __( 'Topics', 'digiter-community-suite-lite' ), 'manage_options', 'edit.php?post_type=dgcs_lite_topic' );
		add_submenu_page( 'digiter-community-suite-lite', __( 'Replies', 'digiter-community-suite-lite' ), __( 'Replies', 'digiter-community-suite-lite' ), 'manage_options', 'edit.php?post_type=dgcs_lite_reply' );
	}

	public static function parent_menu( $parent ) {
		$screen = get_current_screen();
		return $screen && in_array( $screen->post_type, array( DGCS_Lite::TOPIC, DGCS_Lite::REPLY ), true ) ? 'digiter-community-suite-lite' : $parent;
	}

	public static function styles( $hook ) {
		if ( 'toplevel_page_digiter-community-suite-lite' === $hook ) {
			wp_enqueue_style( 'dgcs-lite', plugins_url( 'assets/community.css', DGCS_LITE_FILE ), array(), '1.0.0' );
		}
	}

	public static function setup() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Administrator access required.', 'digiter-community-suite-lite' ), '', array( 'response' => 403 ) );
		}
		check_admin_referer( 'dgcs_lite_setup' );
		$settings = DGCS_Lite::settings();
		$action = isset( $_POST['dgcs_setup'] ) && is_string( $_POST['dgcs_setup'] ) ? sanitize_key( $_POST['dgcs_setup'] ) : '';
		if ( 'page' === $action ) {
			if ( ! DGCS_Lite::page_url( $settings['page'] ) ) {
				$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $settings['title'], 'post_content' => '<!-- wp:group {"align":"wide","layout":{"type":"default"}} --><div class="wp-block-group alignwide"><!-- wp:shortcode -->[digiter_community_lite]<!-- /wp:shortcode --></div><!-- /wp:group -->', 'comment_status' => 'closed', 'ping_status' => 'closed' ), true );
				if ( is_wp_error( $id ) ) {
					wp_die( esc_html( $id->get_error_message() ) );
				}
				$settings['page'] = $id;
			}
		} elseif ( 'settings' === $action ) {
			$settings['title'] = isset( $_POST['dgcs_title'] ) && is_string( $_POST['dgcs_title'] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST['dgcs_title'] ) ), 0, 100 ) : '';
			$settings['intro'] = isset( $_POST['dgcs_intro'] ) && is_string( $_POST['dgcs_intro'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['dgcs_intro'] ) ), 0, 400 ) : '';
			$settings['moderate'] = empty( $_POST['dgcs_moderate'] ) ? 0 : 1;
			if ( '' === $settings['title'] ) {
				$settings['title'] = __( 'Community', 'digiter-community-suite-lite' );
			}
		} else {
			wp_die( esc_html__( 'Unknown setup action.', 'digiter-community-suite-lite' ), '', array( 'response' => 400 ) );
		}
		update_option( 'dgcs_lite_settings', $settings, false );
		wp_safe_redirect( admin_url( 'admin.php?page=digiter-community-suite-lite&dgcs_notice=saved' ), 303 );
		exit;
	}

	public static function boxes() {
		add_meta_box( 'dgcs-lite-discussion', __( 'Discussion status', 'digiter-community-suite-lite' ), array( __CLASS__, 'closed_box' ), DGCS_Lite::TOPIC, 'side' );
	}

	public static function closed_box( $post ) {
		wp_nonce_field( 'dgcs_lite_closed_' . $post->ID, 'dgcs_lite_closed_nonce' );
		echo '<label><input type="checkbox" name="dgcs_lite_closed" value="1" ' . checked( (bool) get_post_meta( $post->ID, '_dgcs_lite_closed', true ), true, false ) . '> ' . esc_html__( 'Close this topic to new replies', 'digiter-community-suite-lite' ) . '</label>';
		echo '<p>' . esc_html__( 'Published topics remain readable. Reopen by clearing this checkbox.', 'digiter-community-suite-lite' ) . '</p>';
	}

	public static function save_closed( $id ) {
		if ( ! current_user_can( 'manage_options' ) || wp_is_post_revision( $id ) || wp_is_post_autosave( $id ) ) {
			return;
		}
		if ( ! isset( $_POST['dgcs_lite_closed_nonce'] ) || ! is_string( $_POST['dgcs_lite_closed_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['dgcs_lite_closed_nonce'] ) ), 'dgcs_lite_closed_' . $id ) ) {
			return;
		}
		update_post_meta( $id, '_dgcs_lite_closed', empty( $_POST['dgcs_lite_closed'] ) ? 0 : 1 );
	}

	public static function columns( $columns ) {
		$columns['dgcs_topic'] = __( 'Parent topic', 'digiter-community-suite-lite' );
		return $columns;
	}

	public static function column( $column, $id ) {
		if ( 'dgcs_topic' === $column ) {
			$parent = get_post( wp_get_post_parent_id( $id ) );
			if ( $parent && DGCS_Lite::TOPIC === $parent->post_type ) {
				echo '<a href="' . esc_url( get_edit_post_link( $parent->ID ) ) . '">' . esc_html( $parent->post_title ) . '</a>';
			}
		}
	}

	public static function dashboard() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$settings = DGCS_Lite::settings();
		$topics = wp_count_posts( DGCS_Lite::TOPIC );
		$replies = wp_count_posts( DGCS_Lite::REPLY );
		include dirname( __DIR__ ) . '/views/dashboard.php';
	}
}
