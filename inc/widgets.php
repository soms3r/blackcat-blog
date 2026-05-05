<?php
/**
 * Custom widgets / widget helpers.
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register a basic newsletter widget (simple form markup; real handling can be added later).
 */
class BlackCat_Blog_Newsletter_Widget extends WP_Widget {
	public function __construct() {
		parent::__construct(
			'blackcat_newsletter',
			__( 'BlackCat Newsletter (Simple)', BLACKCAT_BLOG_TEXTDOMAIN ),
			array( 'description' => __( 'A lightweight newsletter signup form (HTML only).', BLACKCAT_BLOG_TEXTDOMAIN ) )
		);
	}

	public function widget( $args, $instance ) {
		echo $args['before_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

		$title = ! empty( $instance['title'] ) ? $instance['title'] : __( 'Newsletter', BLACKCAT_BLOG_TEXTDOMAIN );
		echo $args['before_title'] . esc_html( $title ) . $args['after_title']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		?>
		<form class="blackcat-newsletter" method="post" action="#" onsubmit="return false;">
			<label class="screen-reader-text" for="blackcat-newsletter-email"><?php esc_html_e( 'Email', BLACKCAT_BLOG_TEXTDOMAIN ); ?></label>
			<input id="blackcat-newsletter-email" class="form-control" type="email" placeholder="<?php echo esc_attr__( 'Your email address', BLACKCAT_BLOG_TEXTDOMAIN ); ?>" required>
			<button class="btn btn-primary w-100 mt-2" type="submit"><?php esc_html_e( 'Sign up', BLACKCAT_BLOG_TEXTDOMAIN ); ?></button>
			<p class="blackcat-help mt-2"><?php esc_html_e( 'This form is layout-only. Connect it to your email service.', BLACKCAT_BLOG_TEXTDOMAIN ); ?></p>
		</form>
		<?php

		echo $args['after_widget']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public function form( $instance ) {
		$title = isset( $instance['title'] ) ? (string) $instance['title'] : '';
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_html_e( 'Title:', BLACKCAT_BLOG_TEXTDOMAIN ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
		</p>
		<?php
	}

	public function update( $new_instance, $old_instance ) {
		$instance          = array();
		$instance['title'] = isset( $new_instance['title'] ) ? sanitize_text_field( $new_instance['title'] ) : '';
		return $instance;
	}
}

function blackcat_blog_register_widgets() {
	register_widget( 'BlackCat_Blog_Newsletter_Widget' );
}
add_action( 'widgets_init', 'blackcat_blog_register_widgets' );
