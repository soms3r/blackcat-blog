<?php
/**
 * Elementor compatibility + custom widgets.
 *
 * Theme works without Elementor. These widgets register only if Elementor is active.
 *
 * @package BlackCat_Blog
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function blackcat_blog_elementor_register_category( $elements_manager ) {
	$elements_manager->add_category(
		'blackcat',
		array(
			'title' => __( 'BlackCat Widgets', BLACKCAT_BLOG_TEXTDOMAIN ),
			'icon'  => 'fa fa-paw',
		)
	);
}

function blackcat_blog_register_elementor_widgets( $widgets_manager ) {
	// Elementor plugin not present.
	if ( ! did_action( 'elementor/loaded' ) ) {
		return;
	}

	// Base class check.
	if ( ! class_exists( '\Elementor\Widget_Base' ) ) {
		return;
	}

	/**
	 * Recent Posts Grid Widget
	 */
	class BlackCat_Elementor_Recent_Posts_Grid extends \Elementor\Widget_Base {
		public function get_name() { return 'blackcat_recent_posts_grid'; }
		public function get_title() { return __( 'Recent Posts Grid', BLACKCAT_BLOG_TEXTDOMAIN ); }
		public function get_icon() { return 'eicon-posts-grid'; }
		public function get_categories() { return array( 'blackcat' ); }

		protected function register_controls() {
			$this->start_controls_section(
				'section_content',
				array( 'label' => __( 'Content', BLACKCAT_BLOG_TEXTDOMAIN ) )
			);

			$this->add_control(
				'posts_per_page',
				array(
					'label'   => __( 'Posts Count', BLACKCAT_BLOG_TEXTDOMAIN ),
					'type'    => \Elementor\Controls_Manager::NUMBER,
					'default' => 6,
					'min'     => 1,
					'max'     => 24,
				)
			);

			$this->add_control(
				'category',
				array(
					'label'       => __( 'Category ID (Optional)', BLACKCAT_BLOG_TEXTDOMAIN ),
					'type'        => \Elementor\Controls_Manager::NUMBER,
					'default'     => 0,
					'min'         => 0,
					'description' => __( 'Use 0 for all categories.', BLACKCAT_BLOG_TEXTDOMAIN ),
				)
			);

			$this->end_controls_section();
		}

		protected function render() {
			$settings = $this->get_settings_for_display();
			$count    = isset( $settings['posts_per_page'] ) ? absint( $settings['posts_per_page'] ) : 6;
			$cat      = isset( $settings['category'] ) ? absint( $settings['category'] ) : 0;

			$args = array(
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => $count,
				'ignore_sticky_posts' => true,
			);

			if ( $cat > 0 ) {
				$args['cat'] = $cat;
			}

			$q = new \WP_Query( $args );
			$col_class = function_exists( 'blackcat_blog_get_col_class' ) ? blackcat_blog_get_col_class() : 'col-6 col-md-3';

			echo '<div class="blackcat-grid row g-3">';

			if ( $q->have_posts() ) {
				while ( $q->have_posts() ) {
					$q->the_post();
					echo '<div class="' . esc_attr( $col_class ) . '">';
					get_template_part( 'template-parts/content', 'excerpt' );
					echo '</div>';
				}
			}

			echo '</div>';

			wp_reset_postdata();
		}
	}

	/**
	 * Category Showcase Widget
	 */
	class BlackCat_Elementor_Category_Showcase extends \Elementor\Widget_Base {
		public function get_name() { return 'blackcat_category_showcase'; }
		public function get_title() { return __( 'Category Showcase', BLACKCAT_BLOG_TEXTDOMAIN ); }
		public function get_icon() { return 'eicon-folder'; }
		public function get_categories() { return array( 'blackcat' ); }

		protected function register_controls() {
			$this->start_controls_section( 'section_content', array( 'label' => __( 'Content', BLACKCAT_BLOG_TEXTDOMAIN ) ) );

			$this->add_control(
				'category_id',
				array(
					'label'   => __( 'Category ID', BLACKCAT_BLOG_TEXTDOMAIN ),
					'type'    => \Elementor\Controls_Manager::NUMBER,
					'default' => 1,
					'min'     => 1,
				)
			);

			$this->add_control(
				'count',
				array(
					'label'   => __( 'Posts Count', BLACKCAT_BLOG_TEXTDOMAIN ),
					'type'    => \Elementor\Controls_Manager::NUMBER,
					'default' => 4,
					'min'     => 1,
					'max'     => 12,
				)
			);

			$this->end_controls_section();
		}

		protected function render() {
			$settings = $this->get_settings_for_display();
			$cat_id   = absint( $settings['category_id'] );
			$count    = absint( $settings['count'] );

			$term = get_term( $cat_id, 'category' );
			if ( ! $term || is_wp_error( $term ) ) {
				return;
			}

			$q = new \WP_Query(
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => $count,
					'cat'                 => $cat_id,
					'ignore_sticky_posts' => true,
				)
			);

			$col_class = function_exists( 'blackcat_blog_get_col_class' ) ? blackcat_blog_get_col_class() : 'col-6 col-md-3';

			echo '<section class="blackcat-category-block">';
			echo '<div class="blackcat-section-head d-flex align-items-center justify-content-between">';
			echo '<h2 class="blackcat-section-title m-0">' . esc_html( $term->name ) . '</h2>';
			echo '<a class="blackcat-section-link" href="' . esc_url( get_category_link( $cat_id ) ) . '">' . esc_html__( 'View all', BLACKCAT_BLOG_TEXTDOMAIN ) . '</a>';
			echo '</div>';

			echo '<div class="row g-3 mt-1">';

			if ( $q->have_posts() ) {
				while ( $q->have_posts() ) {
					$q->the_post();
					echo '<div class="' . esc_attr( $col_class ) . '">';
					get_template_part( 'template-parts/content', 'excerpt' );
					echo '</div>';
				}
			}

			echo '</div>';
			echo '</section>';

			wp_reset_postdata();
		}
	}

	/**
	 * Ad Banner Widget (renders Customizer slot or raw HTML).
	 */
	class BlackCat_Elementor_Ad_Banner extends \Elementor\Widget_Base {
		public function get_name() { return 'blackcat_ad_banner'; }
		public function get_title() { return __( 'Ad Banner', BLACKCAT_BLOG_TEXTDOMAIN ); }
		public function get_icon() { return 'eicon-banner'; }
		public function get_categories() { return array( 'blackcat' ); }

		protected function register_controls() {
			$this->start_controls_section( 'section_content', array( 'label' => __( 'Content', BLACKCAT_BLOG_TEXTDOMAIN ) ) );

			$this->add_control(
				'slot',
				array(
					'label'   => __( 'Slot', BLACKCAT_BLOG_TEXTDOMAIN ),
					'type'    => \Elementor\Controls_Manager::SELECT,
					'default' => 'header',
					'options' => array(
						'header'    => __( 'Header', BLACKCAT_BLOG_TEXTDOMAIN ),
						'sidebar_1' => __( 'Sidebar 1', BLACKCAT_BLOG_TEXTDOMAIN ),
						'sidebar_2' => __( 'Sidebar 2', BLACKCAT_BLOG_TEXTDOMAIN ),
						'incontent' => __( 'In-content', BLACKCAT_BLOG_TEXTDOMAIN ),
						'footer'    => __( 'Footer', BLACKCAT_BLOG_TEXTDOMAIN ),
					),
				)
			);

			$this->end_controls_section();
		}

		protected function render() {
			$settings = $this->get_settings_for_display();
			$slot     = isset( $settings['slot'] ) ? sanitize_key( $settings['slot'] ) : 'header';
			$code     = blackcat_blog_get_ad_code( $slot );

			if ( empty( $code ) ) {
				return;
			}

			echo '<div class="blackcat-ad blackcat-ad--' . esc_attr( $slot ) . '">';
			echo $code; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '</div>';
		}
	}

	/**
	 * Featured Posts Widget
	 */
	class BlackCat_Elementor_Featured_Posts extends \Elementor\Widget_Base {
		public function get_name() { return 'blackcat_featured_posts'; }
		public function get_title() { return __( 'Featured Posts', BLACKCAT_BLOG_TEXTDOMAIN ); }
		public function get_icon() { return 'eicon-star'; }
		public function get_categories() { return array( 'blackcat' ); }

		protected function register_controls() {
			$this->start_controls_section( 'section_content', array( 'label' => __( 'Content', BLACKCAT_BLOG_TEXTDOMAIN ) ) );

			$this->add_control(
				'count',
				array(
					'label'   => __( 'Count', BLACKCAT_BLOG_TEXTDOMAIN ),
					'type'    => \Elementor\Controls_Manager::NUMBER,
					'default' => 5,
					'min'     => 1,
					'max'     => 10,
				)
			);

			$this->end_controls_section();
		}

		protected function render() {
			$count = absint( $this->get_settings_for_display()['count'] ?? 5 );

			$q = new \WP_Query(
				array(
					'post_type'           => 'post',
					'post_status'         => 'publish',
					'posts_per_page'      => $count,
					'ignore_sticky_posts' => true,
					'orderby'             => 'date',
					'order'               => 'DESC',
				)
			);

			echo '<div class="blackcat-featured-list row g-3">';

			if ( $q->have_posts() ) {
				while ( $q->have_posts() ) {
					$q->the_post();
					get_template_part( 'template-parts/featured-posts' );
				}
			}

			echo '</div>';
			wp_reset_postdata();
		}
	}

	$widgets_manager->register( new \BlackCat_Elementor_Recent_Posts_Grid() );
	$widgets_manager->register( new \BlackCat_Elementor_Category_Showcase() );
	$widgets_manager->register( new \BlackCat_Elementor_Ad_Banner() );
	$widgets_manager->register( new \BlackCat_Elementor_Featured_Posts() );
}

add_action(
	'elementor/elements/categories_registered',
	'blackcat_blog_elementor_register_category'
);

add_action(
	'elementor/widgets/register',
	'blackcat_blog_register_elementor_widgets'
);
