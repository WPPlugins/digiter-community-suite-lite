<?php
/** Integration with WordPress privacy tools. @package DigiterCommunitySuiteLite */
defined( 'ABSPATH' ) || exit;

final class DGCS_Lite_Privacy {
	public static function boot() {
		add_filter( 'wp_privacy_personal_data_exporters', array( __CLASS__, 'exporters' ) );
		add_filter( 'wp_privacy_personal_data_erasers', array( __CLASS__, 'erasers' ) );
	}
	public static function exporters( $items ) {
		$items['dgcs-lite'] = array( 'exporter_friendly_name' => __( 'Community discussions', 'digiter-community-suite-lite' ), 'callback' => array( __CLASS__, 'export' ) );
		return $items;
	}
	public static function erasers( $items ) {
		$items['dgcs-lite'] = array( 'eraser_friendly_name' => __( 'Community discussions', 'digiter-community-suite-lite' ), 'callback' => array( __CLASS__, 'erase' ) );
		return $items;
	}
	private static function items( $email, $page ) {
		$user = get_user_by( 'email', $email );
		return $user ? get_posts( array( 'post_type' => array( DGCS_Lite::TOPIC, DGCS_Lite::REPLY ), 'author' => $user->ID, 'post_status' => array( 'publish', 'pending', 'draft', 'private', 'future', 'trash' ), 'numberposts' => 50, 'offset' => ( max( 1, $page ) - 1 ) * 50, 'orderby' => 'ID', 'order' => 'ASC' ) ) : array();
	}
	public static function export( $email, $page = 1 ) {
		$posts = self::items( $email, $page );
		$data = array();
		foreach ( $posts as $post ) {
			$data[] = array( 'group_id' => 'dgcs-lite', 'group_label' => __( 'Community discussions', 'digiter-community-suite-lite' ), 'item_id' => 'dgcs-lite-' . $post->ID, 'data' => array(
				array( 'name' => __( 'Title', 'digiter-community-suite-lite' ), 'value' => $post->post_title ),
				array( 'name' => __( 'Message', 'digiter-community-suite-lite' ), 'value' => $post->post_content ),
				array( 'name' => __( 'Date', 'digiter-community-suite-lite' ), 'value' => $post->post_date_gmt ),
				array( 'name' => __( 'Status', 'digiter-community-suite-lite' ), 'value' => $post->post_status ),
			) );
		}
		return array( 'data' => $data, 'done' => count( $posts ) < 50 );
	}
	public static function erase( $email, $page = 1 ) {
		// Always select the first batch because successful redaction removes its author association.
		$posts = self::items( $email, 1 );
		$removed = false;
		$retained = false;
		foreach ( $posts as $post ) {
			$result = wp_update_post( wp_slash( array( 'ID' => $post->ID, 'post_author' => 0, 'post_title' => __( 'Removed contribution', 'digiter-community-suite-lite' ), 'post_name' => 'removed-contribution-' . $post->ID, 'post_content' => __( 'This contribution was removed at its author’s request.', 'digiter-community-suite-lite' ), 'post_excerpt' => '' ) ), true );
			if ( is_wp_error( $result ) ) {
				$retained = true;
				continue;
			}
			foreach ( wp_get_post_revisions( $post->ID ) as $revision ) {
				wp_delete_post_revision( $revision->ID );
			}
			$removed = true;
		}
		return array( 'items_removed' => $removed, 'items_retained' => $retained, 'messages' => $retained ? array( __( 'Some contributions could not be redacted. Please review them manually.', 'digiter-community-suite-lite' ) ) : array(), 'done' => $retained || count( $posts ) < 50 );
	}
}
