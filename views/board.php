<?php
/** Public board template. @package DigiterCommunitySuiteLite */
defined( 'ABSPATH' ) || exit;
?>
<section class="dgcs-board" id="dgcs-board" aria-label="<?php echo esc_attr( $settings['title'] ); ?>">
	<header class="dgcs-hero"><div><span class="dgcs-eyebrow"><?php esc_html_e( 'A place to connect', 'digiter-community-suite-lite' ); ?></span><h2><?php echo esc_html( $settings['title'] ); ?></h2><p><?php echo esc_html( $settings['intro'] ); ?></p></div><img src="<?php echo esc_url( plugins_url( 'assets/community-icon.webp', DGCS_LITE_FILE ) ); ?>" width="112" height="112" alt=""></header>
	<?php if ( is_user_logged_in() && in_array( self::query( 'dgcs_notice' ), array( 'pending', 'published' ), true ) ) : ?>
		<p class="dgcs-notice" role="status"><?php echo 'pending' === self::query( 'dgcs_notice' ) ? esc_html__( 'Thank you. Your contribution was submitted for moderation.', 'digiter-community-suite-lite' ) : esc_html__( 'Your contribution has been published.', 'digiter-community-suite-lite' ); ?></p>
	<?php endif; ?>
	<?php if ( $topic_id && ! $topic ) : ?>
		<div class="dgcs-card"><h3><?php esc_html_e( 'Discussion unavailable', 'digiter-community-suite-lite' ); ?></h3><p><?php esc_html_e( 'This topic has not been published or is no longer available.', 'digiter-community-suite-lite' ); ?></p><a href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'All discussions', 'digiter-community-suite-lite' ); ?></a></div>
	<?php elseif ( $topic ) : ?>
		<p><a class="dgcs-back" href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( '← All discussions', 'digiter-community-suite-lite' ); ?></a></p>
		<article class="dgcs-card"><span class="dgcs-badge"><?php echo get_post_meta( $topic_id, '_dgcs_lite_closed', true ) ? esc_html__( 'Closed discussion', 'digiter-community-suite-lite' ) : esc_html__( 'Open discussion', 'digiter-community-suite-lite' ); ?></span><h3><?php echo esc_html( $topic->post_title ); ?></h3><p class="dgcs-muted"><?php echo esc_html( self::author( $topic ) . ' · ' . get_the_date( '', $topic ) ); ?></p><div class="dgcs-message"><?php echo wp_kses_post( wpautop( esc_html( $topic->post_content ) ) ); ?></div></article>
		<?php $dgcs_lite_replies = self::posts( self::REPLY, $topic_id, $paged ); ?>
		<h3 class="dgcs-section-heading"><?php esc_html_e( 'Conversation', 'digiter-community-suite-lite' ); ?></h3>
		<?php if ( ! $dgcs_lite_replies->posts ) : ?><p class="dgcs-card dgcs-muted"><?php esc_html_e( 'No published replies yet.', 'digiter-community-suite-lite' ); ?></p><?php endif; ?>
		<?php foreach ( $dgcs_lite_replies->posts as $dgcs_lite_reply ) : ?>
			<article class="dgcs-card dgcs-reply"><h4><?php echo esc_html( self::author( $dgcs_lite_reply ) ); ?></h4><time class="dgcs-muted" datetime="<?php echo esc_attr( get_post_time( 'c', true, $dgcs_lite_reply ) ); ?>"><?php echo esc_html( get_the_date( '', $dgcs_lite_reply ) ); ?></time><div class="dgcs-message"><?php echo wp_kses_post( wpautop( esc_html( $dgcs_lite_reply->post_content ) ) ); ?></div></article>
		<?php endforeach; ?>
		<?php self::pagination( $dgcs_lite_replies, add_query_arg( 'dgcs_topic', $topic_id, $url ), $paged, 'dgcs_replies' ); ?>
		<?php if ( ! get_post_meta( $topic_id, '_dgcs_lite_closed', true ) ) : ?>
			<section class="dgcs-card"><h3><?php esc_html_e( 'Join the conversation', 'digiter-community-suite-lite' ); ?></h3><?php self::form( 'reply', $page, $topic_id ); ?></section>
		<?php else : ?><p class="dgcs-notice"><?php esc_html_e( 'This discussion is closed to new replies.', 'digiter-community-suite-lite' ); ?></p><?php endif; ?>
	<?php else : ?>
		<div class="dgcs-layout"><div>
			<form method="get" action="<?php echo esc_url( $url ); ?>" class="dgcs-search">
				<?php if ( ! get_option( 'permalink_structure' ) ) : ?><input type="hidden" name="page_id" value="<?php echo absint( $page ); ?>"><?php endif; ?>
				<label><span class="screen-reader-text"><?php esc_html_e( 'Search discussions', 'digiter-community-suite-lite' ); ?></span><input type="search" name="dgcs_search" value="<?php echo esc_attr( $search ); ?>" maxlength="160" placeholder="<?php esc_attr_e( 'Search discussions…', 'digiter-community-suite-lite' ); ?>"></label><button class="dgcs-button" type="submit"><?php esc_html_e( 'Search', 'digiter-community-suite-lite' ); ?></button>
			</form>
			<div class="dgcs-row-heading"><h3><?php echo $search ? esc_html__( 'Search results', 'digiter-community-suite-lite' ) : esc_html__( 'Latest discussions', 'digiter-community-suite-lite' ); ?></h3><?php if ( $search ) : ?><a href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'Clear search', 'digiter-community-suite-lite' ); ?></a><?php endif; ?></div>
			<?php $dgcs_lite_topics = self::posts( self::TOPIC, 0, $paged, $search ); ?>
			<?php if ( ! $dgcs_lite_topics->posts ) : ?><div class="dgcs-card"><h4><?php esc_html_e( 'Start the conversation', 'digiter-community-suite-lite' ); ?></h4><p><?php esc_html_e( 'No published topics match this view. Create a topic to share a question or an idea.', 'digiter-community-suite-lite' ); ?></p></div><?php endif; ?>
			<?php foreach ( $dgcs_lite_topics->posts as $dgcs_lite_topic ) : ?>
				<article class="dgcs-card dgcs-topic"><span class="dgcs-badge"><?php echo get_post_meta( $dgcs_lite_topic->ID, '_dgcs_lite_closed', true ) ? esc_html__( 'Closed', 'digiter-community-suite-lite' ) : esc_html__( 'Discussion', 'digiter-community-suite-lite' ); ?></span><h4><a href="<?php echo esc_url( add_query_arg( 'dgcs_topic', $dgcs_lite_topic->ID, $url ) ); ?>"><?php echo esc_html( $dgcs_lite_topic->post_title ); ?></a></h4><p><?php echo esc_html( wp_trim_words( $dgcs_lite_topic->post_content, 26 ) ); ?></p><div class="dgcs-topic-footer"><span><?php echo esc_html( self::author( $dgcs_lite_topic ) ); ?></span><time datetime="<?php echo esc_attr( get_post_time( 'c', true, $dgcs_lite_topic ) ); ?>"><?php echo esc_html( get_the_date( '', $dgcs_lite_topic ) ); ?></time></div></article>
			<?php endforeach; ?>
			<?php self::pagination( $dgcs_lite_topics, add_query_arg( 'dgcs_search', $search, $url ), $paged, 'dgcs_page' ); ?>
		</div><aside><section class="dgcs-card"><h3><?php esc_html_e( 'Start a discussion', 'digiter-community-suite-lite' ); ?></h3><?php self::form( 'topic', $page ); ?></section><section class="dgcs-card dgcs-guidelines"><h3><?php esc_html_e( 'Make yourself at home', 'digiter-community-suite-lite' ); ?></h3><p><?php esc_html_e( 'Share useful details. Be respectful. Keep personal information private. A thoughtful question can help the next person, too.', 'digiter-community-suite-lite' ); ?></p></section></aside></div>
	<?php endif; ?>
</section>
