<?php
/**
 * 404 template.
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$code = '404';
$signals = array(
	esc_html__( 'SIGNAL LOST', BLACKCAT_BLOG_TEXTDOMAIN ),
	esc_html__( 'NODE UNREACHABLE', BLACKCAT_BLOG_TEXTDOMAIN ),
	esc_html__( 'DATA TRACE TERMINATED', BLACKCAT_BLOG_TEXTDOMAIN ),
);
$signal = $signals[ array_rand( $signals ) ];
?>
<div class="blackcat-error-container">
	<div class="blackcat-error-grid"></div>

	<header class="blackcat-error-header">
		<div class="blackcat-error-tag-row">
			<span class="blackcat-error-tag">
				<span class="blackcat-error-signal" aria-hidden="true">
					<span class="blackcat-error-signal__tower"></span>
					<span class="blackcat-error-signal__ring"></span>
					<span class="blackcat-error-signal__ring"></span>
					<span class="blackcat-error-signal__ring"></span>
				</span>
				<?php echo esc_html( $signal ); ?>
			</span>
			<div class="blackcat-error-stats">
				<span class="blackcat-error-stat">
					<span class="blackcat-error-stat__label">STATUS</span>
					<span class="blackcat-error-stat__value"><?php echo esc_html( $code ); ?></span>
				</span>
			</div>
		</div>
		<h1 class="blackcat-error-title">
			<span class="blackcat-error-title__prefix">&gt;</span>
			<?php esc_html_e( 'Page not found', BLACKCAT_BLOG_TEXTDOMAIN ); ?>
		</h1>
		<div class="blackcat-error-line"></div>
	</header>

	<div class="blackcat-error-content">
		<p class="blackcat-error-terminal">
			<span class="blackcat-error-prompt">$</span>
			<span class="blackcat-error-typing" data-blackcat-type="<?php esc_attr_e( 'trace --deep-scan --recover', BLACKCAT_BLOG_TEXTDOMAIN ); ?>"></span>
		</p>
		<p class="blackcat-error-desc">
			<?php esc_html_e( 'The requested frequency does not exist. This node may have been purged, relocated, or never registered in the archive.', BLACKCAT_BLOG_TEXTDOMAIN ); ?>
		</p>

		<div class="blackcat-error-logs">
			<div class="blackcat-error-log">
				<span class="blackcat-error-log__key">TIMESTAMP</span>
				<span class="blackcat-error-log__value"><?php echo esc_html( current_time( 'Y-m-d H:i:s' ) ); ?></span>
			</div>
			<div class="blackcat-error-log">
				<span class="blackcat-error-log__key">REQUEST_URI</span>
				<span class="blackcat-error-log__value"><?php echo esc_html( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ?? '/' ) ) ); ?></span>
			</div>
			<div class="blackcat-error-log">
				<span class="blackcat-error-log__key">PROTOCOL</span>
				<span class="blackcat-error-log__value"><?php echo esc_html( is_ssl() ? 'HTTPS' : 'HTTP' ); ?></span>
			</div>
		</div>

		<div class="blackcat-error-actions">
			<a class="blackcat-btn primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<span class="blackcat-btn__icon">&#8592;</span>
				<?php esc_html_e( 'Return to Base', BLACKCAT_BLOG_TEXTDOMAIN ); ?>
			</a>
			<form role="search" method="get" class="blackcat-error-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<input type="hidden" name="blackcat_search" value="1">
				<input type="search" name="s" class="blackcat-error-search__input" placeholder="<?php esc_attr_e( 'Search archive...', BLACKCAT_BLOG_TEXTDOMAIN ); ?>" value="<?php echo get_search_query(); ?>">
				<button type="submit" class="blackcat-btn outline"><?php esc_html_e( 'Scan', BLACKCAT_BLOG_TEXTDOMAIN ); ?></button>
			</form>
		</div>
	</div>
</div>

<script>
(function(){
	var el = document.querySelector('.blackcat-error-typing');
	if(!el) return;
	var text = el.getAttribute('data-blackcat-type');
	var i = 0;
	function type(){
		if(i < text.length){
			el.textContent += text.charAt(i);
			i++;
			setTimeout(type, 70 + Math.random() * 50);
		}
	}
	setTimeout(type, 800);
})();
</script>
<?php
get_footer();
