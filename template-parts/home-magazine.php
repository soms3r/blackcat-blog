<?php
$hero_enabled = (bool) get_theme_mod( 'blackcat_hero_enabled', true );
$col_class    = blackcat_blog_get_col_class();

if ( $hero_enabled ) :
	$title    = (string) get_theme_mod( 'blackcat_hero_title', get_bloginfo( 'name' ) );
	$subtitle = (string) get_theme_mod( 'blackcat_hero_subtitle', get_bloginfo( 'description' ) );
	$cta_lbl  = (string) get_theme_mod( 'blackcat_hero_cta_label', __( 'Browse latest', BLACKCAT_BLOG_TEXTDOMAIN ) );
	$cta_url  = (string) get_theme_mod( 'blackcat_hero_cta_url', home_url( '/' ) );
	$wordsRaw = (string) get_theme_mod( 'blackcat_hero_words', "Retro\nModern\nEditorial\nTrusted" );
	$words    = array_values( array_filter( array_map( 'trim', preg_split( "/\r\n|\n|\r/", $wordsRaw ) ) ) );
	$words_js = wp_json_encode( $words );
	?>
	<section class="blackcat-hackhero">
		<div class="blackcat-hackhero__terminal">
			<div class="blackcat-hackhero__bar">
				<span class="blackcat-hackhero__dot red"></span>
				<span class="blackcat-hackhero__dot yellow"></span>
				<span class="blackcat-hackhero__dot green"></span>
				<span class="blackcat-hackhero__path">~/<?php echo esc_html( strtolower( get_bloginfo( 'name' ) ) ); ?></span>
			</div>
			<div class="blackcat-hackhero__content">
				<div class="blackcat-hackhero__prompt">
					<span class="blackcat-hackhero__user">$</span>
					<span class="blackcat-hackhero__command">init --mode <?php echo esc_html( $title ); ?>
						<span class="blackcat-hackhero__typing" data-blackcat-typing="<?php echo esc_attr( $words_js ); ?>">
							<span class="blackcat-hackhero__typingText"></span><span class="blackcat-hackhero__cursor">█</span>
						</span>
					</span>
				</div>
				<?php if ( ! empty( $subtitle ) ) : ?>
					<p class="blackcat-hackhero__output"><?php echo esc_html( $subtitle ); ?></p>
				<?php endif; ?>
				<div class="blackcat-hackhero__actions">
					<?php if ( ! empty( $cta_lbl ) && ! empty( $cta_url ) ) : ?>
						<a class="blackcat-btn hack" href="<?php echo esc_url( $cta_url ); ?>">
							<span class="blackcat-btn__prefix">→</span> <?php echo esc_html( $cta_lbl ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<section class="blackcat-category-feed">
	<div class="blackcat-feed__header">
		<span class="blackcat-feed__tag">TRENDING</span>
		<h2 class="blackcat-feed__title">Trending Posts</h2>
		<span class="blackcat-feed__line"></span>
	</div>

	<?php
	$sort = get_theme_mod( 'blackcat_trending_sort', 'comments' );

	$trending_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 4,
		'ignore_sticky_posts' => true,
	);

	switch ( $sort ) {
		case 'views':
			$trending_args['meta_key'] = 'blackcat_post_views';
			$trending_args['orderby']  = 'meta_value_num';
			$trending_args['order']    = 'DESC';
			break;
		case 'recent':
			$trending_args['orderby'] = 'date';
			$trending_args['order']   = 'DESC';
			break;
		default: // comments
			$trending_args['orderby'] = 'comment_count';
			$trending_args['order']   = 'DESC';
			break;
	}

	$trending = new WP_Query( $trending_args );

		if ( $trending->have_posts() ) :
			echo '<div class="row g-3">';
			while ( $trending->have_posts() ) :
				$trending->the_post();
				?>
				<div class="<?php echo esc_attr( $col_class ); ?>">
					<?php get_template_part( 'template-parts/hackcard' ); ?>
				</div>
				<?php
		endwhile;
		echo '</div>';
		wp_reset_postdata();
	else :
		get_template_part( 'template-parts/content', 'none' );
	endif;
	?>
</section>

<div class="blackcat-spacer"></div>

<?php
$categories = get_categories( array(
	'hide_empty' => true,
	'number'     => 6,
	'orderby'    => 'count',
	'order'      => 'DESC',
) );

foreach ( $categories as $cat ) :
	$cat_query = new WP_Query( array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => 4,
		'cat'                 => $cat->term_id,
		'ignore_sticky_posts' => true,
	) );

	if ( ! $cat_query->have_posts() ) {
		continue;
	}
	?>
	<section class="blackcat-category-feed">
		<div class="blackcat-feed__header">
			<span class="blackcat-feed__tag">NODE</span>
			<h2 class="blackcat-feed__title"><?php echo esc_html( $cat->name ); ?></h2>
			<span class="blackcat-feed__line"></span>
			<a class="blackcat-feed__more" href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>">view_all →</a>
		</div>

		<div class="row g-3">
			<?php while ( $cat_query->have_posts() ) : $cat_query->the_post(); ?>
				<div class="<?php echo esc_attr( $col_class ); ?>">
					<?php get_template_part( 'template-parts/hackcard' ); ?>
				</div>
			<?php endwhile; ?>
		</div>

		<?php wp_reset_postdata(); ?>
	</section>
<?php endforeach; ?>
