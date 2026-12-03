<?php
/** Discussion storage, forms and public rendering. @package DigiterCommunitySuiteLite */
defined( 'ABSPATH' ) || exit;

final class DGCS_Lite {

	const TOPIC = 'dgcs_lite_topic';
	const REPLY = 'dgcs_lite_reply';
	const SHOP  = 'https://digiter.org/shop/?product=digiter-community';

	public static function boot() {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_shortcode( 'digiter_community_lite', array( __CLASS__, 'render' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'styles' ) );
		add_action( 'template_redirect', array( __CLASS__, 'cache_headers' ) );
		add_action( 'admin_post_dgcs_lite_post', array( __CLASS__, 'handle_post' ) );
		add_action( 'admin_post_nopriv_dgcs_lite_post', array( __CLASS__, 'handle_post' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( DGCS_LITE_FILE ), array( __CLASS__, 'links' ) );
	}

	public static function register() {
		foreach ( array( self::TOPIC => __( 'Topics', 'digiter-community-suite-lite' ), self::REPLY => __( 'Replies', 'digiter-community-suite-lite' ) ) as $type => $label ) {
			register_post_type(
				$type,
				array(
					'labels' => array( 'name' => $label, 'singular_name' => self::TOPIC === $type ? __( 'Topic', 'digiter-community-suite-lite' ) : __( 'Reply', 'digiter-community-suite-lite' ) ),
					'public' => false, 'publicly_queryable' => false, 'exclude_from_search' => true,
					'show_ui' => true, 'show_in_menu' => false, 'show_in_rest' => false,
					'rewrite' => false, 'query_var' => false, 'can_export' => true, 'delete_with_user' => false,
					'supports' => array( 'title', 'editor', 'author', 'revisions' ),
					'map_meta_cap' => false,
					'capabilities' => array_fill_keys(
						array( 'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts', 'publish_posts', 'read_private_posts', 'delete_posts', 'delete_private_posts', 'delete_published_posts', 'delete_others_posts', 'edit_private_posts', 'edit_published_posts', 'create_posts' ),
						'manage_options'
					),
				)
			);
		}
	}

	public static function settings() {
		return wp_parse_args( get_option( 'dgcs_lite_settings', array() ), array( 'title' => __( 'Community', 'digiter-community-suite-lite' ), 'intro' => __( 'Ask a question, share an idea, start a conversation.', 'digiter-community-suite-lite' ), 'moderate' => 1, 'page' => 0 ) );
	}

	public static function styles() {
		wp_register_style( 'dgcs-lite', plugins_url( 'assets/community.css', DGCS_LITE_FILE ), array(), '1.0.0' );
		if ( is_singular() && has_shortcode( get_post_field( 'post_content', get_queried_object_id() ), 'digiter_community_lite' ) ) {
			wp_enqueue_style( 'dgcs-lite' );
		}
	}

	public static function cache_headers() {
		if ( is_user_logged_in() && is_singular() && has_shortcode( get_post_field( 'post_content', get_queried_object_id() ), 'digiter_community_lite' ) ) {
			nocache_headers();
		}
	}

	public static function links( $links ) {
		$links[] = '<a href="' . esc_url( admin_url( 'admin.php?page=digiter-community-suite-lite' ) ) . '">' . esc_html__( 'Set up community', 'digiter-community-suite-lite' ) . '</a>';
		$links[] = '<a href="' . esc_url( self::SHOP ) . '">' . esc_html__( 'Full version / Shop', 'digiter-community-suite-lite' ) . '</a>';
		return $links;
	}

	/** Read-only query controls never change stored data. */
	public static function query( $key ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Public search, pagination and topic selection only.
		return isset( $_GET[ $key ] ) && is_string( $_GET[ $key ] ) ? sanitize_text_field( wp_unslash( $_GET[ $key ] ) ) : '';
	}

	public static function page_url( $id ) {
		$page = get_post( $id );
		return $page && 'page' === $page->post_type && 'publish' === $page->post_status && ! $page->post_password && has_shortcode( $page->post_content, 'digiter_community_lite' ) ? get_permalink( $page ) : '';
	}

	public static function author( $post ) {
		$user = get_userdata( $post->post_author );
		return $user ? $user->display_name : __( 'Former member', 'digiter-community-suite-lite' );
	}

	/** Return only published, password-free community content. */
	public static function visible_topic( $id ) {
		$post = get_post( $id );
		return $post && self::TOPIC === $post->post_type && 'publish' === $post->post_status && ! $post->post_password ? $post : null;
	}

	public static function posts( $type, $parent = 0, $page = 1, $search = '' ) {
		$args = array( 'post_type' => $type, 'post_status' => 'publish', 'has_password' => false, 'posts_per_page' => 12, 'paged' => max( 1, $page ), 'orderby' => array( 'date' => self::REPLY === $type ? 'ASC' : 'DESC', 'ID' => self::REPLY === $type ? 'ASC' : 'DESC' ), 's' => $search );
		if ( self::REPLY === $type ) {
			if ( ! self::visible_topic( $parent ) ) {
				$args['post__in'] = array( 0 );
			}
			$args['post_parent'] = $parent;
		}
		return new WP_Query( $args );
	}

	/** Store content only for a signed-in member; caller verifies the request nonce. */
	public static function submit( $kind, $title, $body, $topic_id = 0 ) {
		if ( ! is_user_logged_in() || ! current_user_can( 'read' ) ) {
			return new WP_Error( 'dgcs_permission', __( 'Sign in with a member account to participate.', 'digiter-community-suite-lite' ), 403 );
		}
		if ( ! in_array( $kind, array( 'topic', 'reply' ), true ) ) {
			return new WP_Error( 'dgcs_kind', __( 'Unknown action.', 'digiter-community-suite-lite' ), 400 );
		}
		$title = sanitize_text_field( $title );
		$body  = sanitize_textarea_field( $body );
		if ( '' === trim( $body ) || mb_strlen( $body ) > 20000 || ( 'topic' === $kind && ( '' === trim( $title ) || mb_strlen( $title ) > 160 ) ) ) {
			return new WP_Error( 'dgcs_content', __( 'Enter a title of up to 160 characters and a message of up to 20,000 characters.', 'digiter-community-suite-lite' ), 400 );
		}
		if ( 'reply' === $kind ) {
			$topic = self::visible_topic( $topic_id );
			if ( ! $topic || get_post_meta( $topic_id, '_dgcs_lite_closed', true ) ) {
				return new WP_Error( 'dgcs_closed', __( 'This discussion is unavailable or closed to replies.', 'digiter-community-suite-lite' ), 403 );
			}
			$title = __( 'Community reply', 'digiter-community-suite-lite' );
		}
		$user_id = get_current_user_id();
		$interval = max( 0, (int) apply_filters( 'dgcs_lite_post_interval', 10 ) );
		if ( $interval && get_transient( 'dgcs_lite_flood_' . $user_id ) ) {
			return new WP_Error( 'dgcs_flood', __( 'Please wait a few seconds before posting again.', 'digiter-community-suite-lite' ), 429 );
		}
		$settings = self::settings();
		$id = wp_insert_post(
			wp_slash( array( 'post_type' => 'topic' === $kind ? self::TOPIC : self::REPLY, 'post_status' => ! empty( $settings['moderate'] ) && ! current_user_can( 'manage_options' ) ? 'pending' : 'publish', 'post_author' => $user_id, 'post_parent' => 'reply' === $kind ? $topic_id : 0, 'post_title' => $title, 'post_content' => $body, 'comment_status' => 'closed', 'ping_status' => 'closed' ) ),
			true
		);
		if ( ! is_wp_error( $id ) && $interval ) {
			set_transient( 'dgcs_lite_flood_' . $user_id, 1, $interval );
		}
		return $id;
	}

	public static function handle_post() {
		if ( ! is_user_logged_in() || ! current_user_can( 'read' ) ) {
			wp_die( esc_html__( 'Sign in to participate.', 'digiter-community-suite-lite' ), '', array( 'response' => 403 ) );
		}
		check_admin_referer( 'dgcs_lite_post' );
		$kind  = isset( $_POST['dgcs_kind'] ) && is_string( $_POST['dgcs_kind'] ) ? sanitize_key( $_POST['dgcs_kind'] ) : '';
		$title = isset( $_POST['dgcs_title'] ) && is_string( $_POST['dgcs_title'] ) ? sanitize_text_field( wp_unslash( $_POST['dgcs_title'] ) ) : '';
		$body  = isset( $_POST['dgcs_body'] ) && is_string( $_POST['dgcs_body'] ) ? sanitize_textarea_field( wp_unslash( $_POST['dgcs_body'] ) ) : '';
		$topic = isset( $_POST['dgcs_topic'] ) ? absint( $_POST['dgcs_topic'] ) : 0;
		$page  = isset( $_POST['dgcs_page'] ) ? absint( $_POST['dgcs_page'] ) : 0;
		$url   = self::page_url( $page );
		if ( ! $url ) {
			wp_die( esc_html__( 'The community page is unavailable.', 'digiter-community-suite-lite' ), '', array( 'response' => 400 ) );
		}
		$result = self::submit( $kind, $title, $body, $topic );
		if ( is_wp_error( $result ) ) {
			wp_die( esc_html( $result->get_error_message() ), '', array( 'response' => (int) $result->get_error_data() ?: 400, 'back_link' => true ) );
		}
		$status = get_post_status( $result );
		if ( 'topic' === $kind && 'publish' === $status ) {
			$topic = $result;
		}
		wp_safe_redirect( add_query_arg( array( 'dgcs_topic' => $topic, 'dgcs_notice' => 'publish' === $status ? 'published' : 'pending' ), $url ) . '#dgcs-board', 303 );
		exit;
	}

	public static function form( $kind, $page, $topic = 0 ) {
		if ( ! is_user_logged_in() || ! current_user_can( 'read' ) ) {
			echo '<p><a class="dgcs-button" href="' . esc_url( wp_login_url( get_permalink( $page ) ) ) . '">' . esc_html__( 'Sign in to join the conversation', 'digiter-community-suite-lite' ) . '</a></p>';
			return;
		}
		include dirname( __DIR__ ) . '/views/form.php';
	}

	public static function pagination( $query, $url, $page, $key ) {
		if ( $query->max_num_pages > 1 ) {
			echo '<nav class="dgcs-pagination" aria-label="' . esc_attr__( 'Discussion pages', 'digiter-community-suite-lite' ) . '">';
			if ( $page > 1 ) {
				echo '<a href="' . esc_url( add_query_arg( $key, $page - 1, $url ) ) . '#dgcs-board">' . esc_html__( 'Previous', 'digiter-community-suite-lite' ) . '</a>';
			}
			/* translators: 1: Current page number, 2: Total pages. */
			echo '<span>' . esc_html( sprintf( __( 'Page %1$d of %2$d', 'digiter-community-suite-lite' ), $page, $query->max_num_pages ) ) . '</span>';
			if ( $page < $query->max_num_pages ) {
				echo '<a href="' . esc_url( add_query_arg( $key, $page + 1, $url ) ) . '#dgcs-board">' . esc_html__( 'Next', 'digiter-community-suite-lite' ) . '</a>';
			}
			echo '</nav>';
		}
	}

	public static function render() {
		$page = get_queried_object_id();
		$url = self::page_url( $page );
		if ( ! $url ) {
			return '<p>' . esc_html__( 'Place this shortcode on a published, public WordPress page to open the community.', 'digiter-community-suite-lite' ) . '</p>';
		}
		wp_enqueue_style( 'dgcs-lite' );
		$settings = self::settings();
		$topic_id = absint( self::query( 'dgcs_topic' ) );
		$topic = $topic_id ? self::visible_topic( $topic_id ) : null;
		$search = mb_substr( self::query( 'dgcs_search' ), 0, 160 );
		$paged = max( 1, min( 100000, absint( self::query( $topic_id ? 'dgcs_replies' : 'dgcs_page' ) ) ) );
		ob_start();
		include dirname( __DIR__ ) . '/views/board.php';
		return ob_get_clean();
	}
}
