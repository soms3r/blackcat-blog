<?php
/**
 * Terminal-style comments template.
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( post_password_required() ) {
	return;
}
?>

<div id="comments" class="blackcat-terminal-comments">
	<?php if ( have_comments() ) : ?>
		<div class="blackcat-terminal-header">
			<span class="blackcat-terminal-dot red"></span>
			<span class="blackcat-terminal-dot yellow"></span>
			<span class="blackcat-terminal-dot green"></span>
			<span class="blackcat-terminal-title">~/comments/<?php echo esc_html( get_the_title() ); ?></span>
		</div>

		<div class="blackcat-terminal-body">
			<div class="blackcat-terminal-prompt">
				<span class="blackcat-terminal-user">$</span>
				<span class="blackcat-terminal-command">ls -la comments/</span>
			</div>
			<div class="blackcat-terminal-output">
				<p class="blackcat-terminal-info">
					<?php
					printf(
						esc_html( _nx( '%1$s comment found', '%1$s comments found', get_comments_number(), 'comments title', BLACKCAT_BLOG_TEXTDOMAIN ) ),
						number_format_i18n( get_comments_number() )
					);
					?>
				</p>
			</div>

			<ol class="blackcat-comment-list">
				<?php
				wp_list_comments(
					array(
						'style'       => 'ol',
						'short_ping'  => true,
						'avatar_size' => 0,
						'callback'    => 'blackcat_blog_terminal_comment',
					)
				);
				?>
			</ol>

		<?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : ?>
			<div class="blackcat-terminal-pagination">
				<div class="blackcat-terminal-prompt">
					<span class="blackcat-terminal-user">$</span>
					<span class="blackcat-terminal-command">navigate --pages</span>
				</div>
				<div class="blackcat-terminal-output">
					<?php
					paginate_comments_links(
						array(
							'prev_text' => '← prev',
							'next_text' => 'next →',
						)
					);
					?>
				</div>
			</div>
		<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
		<p class="blackcat-terminal-closed"><?php esc_html_e( 'Comments are closed.', BLACKCAT_BLOG_TEXTDOMAIN ); ?></p>
	<?php endif; ?>

	<?php
	$commenter = wp_get_current_commenter();
	$req        = get_option( 'require_name_email' );
	$aria_req   = ( $req ? " aria-required='true'" : '' );

	comment_form(
		array(
			'title_reply'          => '<div class="blackcat-terminal-header"><span class="blackcat-terminal-dot red"></span><span class="blackcat-terminal-dot yellow"></span><span class="blackcat-terminal-dot green"></span><span class="blackcat-terminal-title">' . __( 'Write a comment', BLACKCAT_BLOG_TEXTDOMAIN ) . '</span></div>',
			'class_form'           => 'blackcat-terminal-form',
			'comment_field'        => '<div class="blackcat-terminal-body"><div class="blackcat-terminal-prompt"><span class="blackcat-terminal-user">$</span><span class="blackcat-terminal-command">echo "comment" > /dev/input</span></div><div class="blackcat-terminal-output"><textarea id="comment" name="comment" cols="45" rows="4" placeholder="' . esc_attr__( 'Type your comment...', BLACKCAT_BLOG_TEXTDOMAIN ) . '" aria-required="true"></textarea></div></div>',
			'fields'               => array(
				'author' => '<div class="blackcat-terminal-body"><div class="blackcat-terminal-prompt"><span class="blackcat-terminal-user">$</span><span class="blackcat-terminal-command">whoami</span></div><div class="blackcat-terminal-output"><input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) . '" placeholder="' . esc_attr__( 'Name', BLACKCAT_BLOG_TEXTDOMAIN ) . ( $req ? ' *' : '' ) . '"' . $aria_req . ' /></div></div>',
				'email'  => '<div class="blackcat-terminal-body"><div class="blackcat-terminal-prompt"><span class="blackcat-terminal-user">$</span><span class="blackcat-terminal-command">echo $EMAIL</span></div><div class="blackcat-terminal-output"><input id="email" name="email" type="email" value="' . esc_attr( $commenter['comment_author_email'] ) . '" placeholder="' . esc_attr__( 'Email', BLACKCAT_BLOG_TEXTDOMAIN ) . ( $req ? ' *' : '' ) . '"' . $aria_req . ' /></div></div>',
				'url'    => '<div class="blackcat-terminal-body"><div class="blackcat-terminal-prompt"><span class="blackcat-terminal-user">$</span><span class="blackcat-terminal-command">echo $WEBSITE</span></div><div class="blackcat-terminal-output"><input id="url" name="url" type="url" value="' . esc_attr( $commenter['comment_author_url'] ) . '" placeholder="' . esc_attr__( 'Website (optional)', BLACKCAT_BLOG_TEXTDOMAIN ) . '" /></div></div>',
			),
			'class_submit'         => 'blackcat-terminal-submit',
			'label_submit'         => 'Submit →',
			'submit_button'        => '<div class="blackcat-terminal-body"><div class="blackcat-terminal-prompt"><span class="blackcat-terminal-user">$</span><span class="blackcat-terminal-command">execute submit</span></div><div class="blackcat-terminal-output"><input name="%1$s" type="submit" id="%2$s" class="%3$s" value="%4$s" /></div></div>',
		)
	);
	?>
</div>
