<?php
/** Member posting form. @package DigiterCommunitySuiteLite */
defined( 'ABSPATH' ) || exit;
?>
<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" class="dgcs-compose">
	<input type="hidden" name="action" value="dgcs_lite_post">
	<input type="hidden" name="dgcs_kind" value="<?php echo esc_attr( $kind ); ?>">
	<input type="hidden" name="dgcs_page" value="<?php echo absint( $page ); ?>">
	<input type="hidden" name="dgcs_topic" value="<?php echo absint( $topic ); ?>">
	<?php wp_nonce_field( 'dgcs_lite_post' ); ?>
	<?php if ( 'topic' === $kind ) : ?>
		<label><?php esc_html_e( 'Topic title', 'digiter-community-suite-lite' ); ?><input name="dgcs_title" type="text" maxlength="160" required placeholder="<?php esc_attr_e( 'What would you like to discuss?', 'digiter-community-suite-lite' ); ?>"></label>
	<?php endif; ?>
	<label><?php echo 'topic' === $kind ? esc_html__( 'Your message', 'digiter-community-suite-lite' ) : esc_html__( 'Your reply', 'digiter-community-suite-lite' ); ?><textarea name="dgcs_body" rows="5" maxlength="20000" required></textarea></label>
	<p class="dgcs-muted"><?php esc_html_e( 'Published contributions and your display name are visible to everyone. Write plain text and avoid sharing private information.', 'digiter-community-suite-lite' ); ?></p>
	<?php if ( ! empty( self::settings()['moderate'] ) && ! current_user_can( 'manage_options' ) ) : ?>
		<p class="dgcs-muted"><?php esc_html_e( 'A moderator will review your contribution before it appears.', 'digiter-community-suite-lite' ); ?></p>
	<?php endif; ?>
	<button class="dgcs-button" type="submit"><?php echo 'topic' === $kind ? esc_html__( 'Post topic', 'digiter-community-suite-lite' ) : esc_html__( 'Post reply', 'digiter-community-suite-lite' ); ?></button>
</form>
