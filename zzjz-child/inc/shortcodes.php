<?php
/**
 * Theme shortcodes.
 *
 * @package ZZJZ
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shortcode: [zzjz_archive_link]
 *
 * Renders a link to a post type archive or custom konkurs archive.
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function zzjz_theme_archive_link_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'type'  => 'post',
			'term'  => '',
			'label' => __( 'Vidi sve', 'zzjz' ),
		),
		$atts,
		'zzjz_archive_link'
	);

	$type = sanitize_key( $atts['type'] );
	$term = sanitize_key( $atts['term'] );

	if ( 'konkurs' === $type && $term && function_exists( 'zzjz_get_konkurs_archive_url' ) ) {
		$archive_url = zzjz_get_konkurs_archive_url( $term );
	} else {
		$archive_url = get_post_type_archive_link( $type );
	}

	if ( ! $archive_url ) {
		return '';
	}

	return sprintf(
		'<a href="%1$s" class="zzjz-archive-link" rel="nofollow">%2$s</a>',
		esc_url( $archive_url ),
		esc_html( $atts['label'] )
	);
}
add_shortcode( 'zzjz_archive_link', 'zzjz_theme_archive_link_shortcode' );

/**
 * Shortcode: [zzjz_konkurs_grid]
 *
 * Renders a grid of konkurs posts filtered by vrsta terms.
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function zzjz_theme_konkurs_grid_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'terms'   => '',
			'posts'   => 4,
			'columns' => 4,
			'empty'   => __( 'Trenutno nema objava.', 'zzjz' ),
		),
		$atts,
		'zzjz_konkurs_grid'
	);

	$terms = array_filter(
		array_map(
			'sanitize_key',
			array_map( 'trim', explode( ',', (string) $atts['terms'] ) )
		)
	);

	if ( empty( $terms ) ) {
		return '';
	}

	$requested_posts = max( 1, absint( $atts['posts'] ) );
	$columns         = max( 1, absint( $atts['columns'] ) );

	$query = new WP_Query(
		array(
			'post_type'           => 'konkurs',
			'post_status'         => 'publish',
			'posts_per_page'      => $requested_posts,
			'orderby'             => 'date',
			'order'               => 'DESC',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'tax_query'           => array(
				array(
					'taxonomy' => 'vrsta',
					'field'    => 'slug',
					'terms'    => $terms,
					'operator' => 'IN',
				),
			),
		)
	);

	ob_start();
	?>

	<div class="wp-block-query zzjz-hz-news-list zzjz-home-card-grid zzjz-home-card-grid--odluke" style="<?php echo esc_attr( '--zzjz-grid-columns:' . $columns . ';' ); ?>">
		<?php if ( $query->have_posts() ) : ?>
			<?php
			while ( $query->have_posts() ) :
				$query->the_post();

				$permalink = get_permalink();
				?>
				<article class="wp-block-group zzjz-home-card zzjz-home-card--konkurs">
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="wp-block-post-featured-image">
							<a href="<?php echo esc_url( $permalink ); ?>">
								<?php
								the_post_thumbnail(
									'medium_large',
									array(
										'class' => 'wp-post-image',
									)
								);
								?>
							</a>
						</div>
					<?php endif; ?>

					<div class="wp-block-group zzjz-home-card__body">
						<div class="wp-block-post-date zzjz-home-card__date">
							<?php echo esc_html( get_the_date() ); ?>
						</div>

						<h3 class="wp-block-post-title zzjz-home-card__title">
							<a href="<?php echo esc_url( $permalink ); ?>">
								<?php echo esc_html( get_the_title() ); ?>
							</a>
						</h3>

						<div class="wp-block-post-excerpt zzjz-home-card__excerpt">
							<?php echo esc_html( wp_trim_words( get_the_excerpt(), 14 ) ); ?>
						</div>
					</div>
				</article>
			<?php endwhile; ?>
			<?php wp_reset_postdata(); ?>
		<?php else : ?>
			<p><?php echo esc_html( $atts['empty'] ); ?></p>
		<?php endif; ?>
	</div>

	<?php
	return trim( ob_get_clean() );
}
add_shortcode( 'zzjz_konkurs_grid', 'zzjz_theme_konkurs_grid_shortcode' );

/**
 * Shortcode: [zzjz_hero_carousel]
 *
 * Full-width hero carousel driven by a post type query.
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function zzjz_theme_hero_carousel_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'posts'          => 3,
			'post_type'      => 'novost',
			'autoplay'       => 'true',
			'speed'          => 6000,
			'cat'            => '',
			'tag'            => '',
			'empty_behavior' => 'hide',
			'empty_message'  => __( 'Nema dostupnih stavki za prikaz.', 'zzjz' ),
			'title'          => '',
			'text'           => '',
			'button_label'   => '',
			'button_url'     => '',
		),
		$atts,
		'zzjz_hero_carousel'
	);

	$post_type = sanitize_key( $atts['post_type'] );

	if ( ! post_type_exists( $post_type ) ) {
		return '';
	}

	$query_args = array(
		'post_type'           => $post_type,
		'post_status'         => 'publish',
		'posts_per_page'      => max( 1, absint( $atts['posts'] ) ),
		'orderby'             => 'date',
		'order'               => 'DESC',
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'fields'              => 'ids',
	);

	if ( ! empty( $atts['cat'] ) ) {
		$query_args['category_name'] = sanitize_text_field( $atts['cat'] );
	}

	if ( ! empty( $atts['tag'] ) ) {
		$query_args['tag'] = sanitize_text_field( $atts['tag'] );
	}

	$cache_key = 'zzjz_hero_' . md5( wp_json_encode( $query_args ) );
	$post_ids  = get_transient( $cache_key );

	if ( false === $post_ids ) {
		$query    = new WP_Query( $query_args );
		$post_ids = $query->posts;

		set_transient( $cache_key, $post_ids, 5 * MINUTE_IN_SECONDS );
	}

	if ( empty( $post_ids ) ) {
		return zzjz_theme_render_hero_carousel_empty_state( $atts );
	}

	$autoplay = filter_var( $atts['autoplay'], FILTER_VALIDATE_BOOLEAN );
	$speed    = max( 2000, absint( $atts['speed'] ) );

	ob_start();
	?>

	<section
		class="zzjz-hero-carousel"
		role="region"
		aria-label="<?php echo esc_attr__( 'Istaknute novosti', 'zzjz' ); ?>"
		data-autoplay="<?php echo esc_attr( $autoplay ? 'true' : 'false' ); ?>"
		data-speed="<?php echo esc_attr( (string) $speed ); ?>"
	>
		<div class="zzjz-carousel-slides" aria-live="polite">
			<?php foreach ( $post_ids as $post_id ) : ?>
				<?php
				$post = get_post( $post_id );

				if ( ! $post instanceof WP_Post ) {
					continue;
				}

				setup_postdata( $post );

				$permalink = get_permalink( $post );
				?>
				<article class="zzjz-carousel-slide">
					<?php if ( has_post_thumbnail( $post ) ) : ?>
						<div class="zzjz-carousel-image">
							<?php
							echo get_the_post_thumbnail(
								$post,
								'zzjz-hero',
								array(
									'loading'  => 'eager',
									'decoding' => 'async',
								)
							);
							?>
							<div class="zzjz-carousel-overlay" aria-hidden="true"></div>
						</div>
					<?php endif; ?>

					<div class="zzjz-carousel-content">
						<time class="zzjz-carousel-date" datetime="<?php echo esc_attr( get_the_date( 'c', $post ) ); ?>">
							<?php echo esc_html( get_the_date( '', $post ) ); ?>
						</time>

						<h2 class="zzjz-carousel-title">
							<a href="<?php echo esc_url( $permalink ); ?>">
								<?php echo esc_html( get_the_title( $post ) ); ?>
							</a>
						</h2>

						<p class="zzjz-carousel-excerpt">
							<?php echo esc_html( wp_trim_words( get_the_excerpt( $post ), 26 ) ); ?>
						</p>

						<a class="zzjz-carousel-button" href="<?php echo esc_url( $permalink ); ?>">
							<?php echo esc_html__( 'Pročitaj više →', 'zzjz' ); ?>
						</a>
					</div>
				</article>
			<?php endforeach; ?>
			<?php wp_reset_postdata(); ?>
		</div>

		<button class="zzjz-carousel-prev" type="button" aria-label="<?php echo esc_attr__( 'Prethodni slajd', 'zzjz' ); ?>">‹</button>
		<button class="zzjz-carousel-next" type="button" aria-label="<?php echo esc_attr__( 'Sljedeći slajd', 'zzjz' ); ?>">›</button>

		<div class="zzjz-carousel-dots" role="tablist" aria-label="<?php echo esc_attr__( 'Navigacija slajdova', 'zzjz' ); ?>"></div>
	</section>

	<?php
	return trim( ob_get_clean() );
}
add_shortcode( 'zzjz_hero_carousel', 'zzjz_theme_hero_carousel_shortcode' );

/**
 * Render carousel empty state.
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function zzjz_theme_render_hero_carousel_empty_state( $atts ) {
	$empty_behavior = sanitize_key( $atts['empty_behavior'] );

	if ( 'message' === $empty_behavior ) {
		return sprintf(
			'<div class="zzjz-carousel-empty" role="status" aria-live="polite">%s</div>',
			esc_html( $atts['empty_message'] )
		);
	}

	if ( 'static' !== $empty_behavior ) {
		return '';
	}

	$title = ! empty( $atts['title'] )
		? $atts['title']
		: __( 'Zavod za javno zdravstvo', 'zzjz' );

	$text = ! empty( $atts['text'] )
		? $atts['text']
		: __( 'Štitimo zdravlje zajednice kroz prevenciju, edukaciju i usluge.', 'zzjz' );

	$button_label = ! empty( $atts['button_label'] )
		? $atts['button_label']
		: __( 'Saznaj više', 'zzjz' );

	$button_url = ! empty( $atts['button_url'] )
		? $atts['button_url']
		: home_url( '/usluge' );

	ob_start();
	?>

	<section class="wp-block-group is-style-alert-info zzjz-carousel-static">
		<h1><?php echo esc_html( $title ); ?></h1>

		<p><?php echo esc_html( $text ); ?></p>

		<a class="wp-block-button__link" href="<?php echo esc_url( $button_url ); ?>">
			<?php echo esc_html( $button_label ); ?> →
		</a>
	</section>

	<?php
	return trim( ob_get_clean() );
}

/**
 * Shortcode: [zzjz_stats]
 *
 * Displays a stats grid.
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function zzjz_theme_stats_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'years'        => '30+',
			'departments'  => '12',
			'patients'     => '50K+',
			'availability' => '24/7',
		),
		$atts,
		'zzjz_stats'
	);

	ob_start();
	?>

	<div class="zzjz-stats-grid" role="list">
		<div class="zzjz-stat" role="listitem">
			<div class="zzjz-stat-number"><?php echo esc_html( $atts['years'] ); ?></div>
			<div class="zzjz-stat-label"><?php echo esc_html__( 'Godina iskustva', 'zzjz' ); ?></div>
		</div>

		<div class="zzjz-stat" role="listitem">
			<div class="zzjz-stat-number"><?php echo esc_html( $atts['departments'] ); ?></div>
			<div class="zzjz-stat-label"><?php echo esc_html__( 'Službi i odjela', 'zzjz' ); ?></div>
		</div>

		<div class="zzjz-stat" role="listitem">
			<div class="zzjz-stat-number"><?php echo esc_html( $atts['patients'] ); ?></div>
			<div class="zzjz-stat-label"><?php echo esc_html__( 'Građana godišnje', 'zzjz' ); ?></div>
		</div>

		<div class="zzjz-stat" role="listitem">
			<div class="zzjz-stat-number"><?php echo esc_html( $atts['availability'] ); ?></div>
			<div class="zzjz-stat-label"><?php echo esc_html__( 'Hitne informacije', 'zzjz' ); ?></div>
		</div>
	</div>

	<?php
	return trim( ob_get_clean() );
}
add_shortcode( 'zzjz_stats', 'zzjz_theme_stats_shortcode' );

/**
 * Shortcode: [zzjz_breadcrumbs]
 *
 * Renders breadcrumb navigation.
 *
 * @return string
 */
function zzjz_theme_breadcrumbs_shortcode() {
	if ( is_front_page() ) {
		return '';
	}

	$crumbs = array(
		sprintf(
			'<a href="%1$s">%2$s</a>',
			esc_url( home_url( '/' ) ),
			esc_html__( 'Početna', 'zzjz' )
		),
	);

	if ( is_post_type_archive() ) {
		$obj = get_queried_object();

		if ( $obj && isset( $obj->label ) ) {
			$crumbs[] = '<span class="current">' . esc_html( $obj->label ) . '</span>';
		}
	} elseif ( is_singular() ) {
		$post_type = get_post_type();

		if ( $post_type && ! in_array( $post_type, array( 'page', 'post' ), true ) ) {
			$crumbs = array_merge( $crumbs, zzjz_theme_get_singular_archive_crumbs( $post_type ) );
		}

		$crumbs[] = '<span class="current">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$term = get_queried_object();

		if ( $term instanceof WP_Term ) {
			$crumbs[] = '<span class="current">' . esc_html( zzjz_theme_get_term_breadcrumb_label( $term ) ) . '</span>';
		}
	} elseif ( is_search() ) {
		$crumbs[] = sprintf(
			'<span class="current">%1$s %2$s</span>',
			esc_html__( 'Pretraga:', 'zzjz' ),
			esc_html( get_search_query() )
		);
	} elseif ( is_404() ) {
		$crumbs[] = '<span class="current">' . esc_html__( 'Stranica nije pronađena', 'zzjz' ) . '</span>';
	}

	if ( empty( $crumbs ) ) {
		return '';
	}

	return sprintf(
		'<nav class="zzjz-breadcrumbs" aria-label="%1$s">%2$s</nav>',
		esc_attr__( 'Navigacijska staza', 'zzjz' ),
		implode( ' <span class="sep">/</span> ', $crumbs )
	);
}
add_shortcode( 'zzjz_breadcrumbs', 'zzjz_theme_breadcrumbs_shortcode' );

/**
 * Get archive crumb for singular custom post types.
 *
 * @param string $post_type Post type slug.
 * @return array<int, string>
 */
function zzjz_theme_get_singular_archive_crumbs( $post_type ) {
	$crumbs = array();

	if (
		'konkurs' === $post_type
		&& function_exists( 'zzjz_get_konkurs_section_for_post' )
		&& function_exists( 'zzjz_get_konkurs_archive_url' )
		&& function_exists( 'zzjz_get_konkurs_term_label' )
	) {
		$section      = zzjz_get_konkurs_section_for_post( get_the_ID() );
		$archive_link = zzjz_get_konkurs_archive_url( $section );

		if ( $archive_link ) {
			$crumbs[] = sprintf(
				'<a href="%1$s">%2$s</a>',
				esc_url( $archive_link ),
				esc_html( zzjz_get_konkurs_term_label( $section ) )
			);
		}

		return $crumbs;
	}

	$obj = get_post_type_object( $post_type );

	if ( $obj && ! empty( $obj->has_archive ) ) {
		$archive_link = get_post_type_archive_link( $post_type );

		if ( $archive_link ) {
			$crumbs[] = sprintf(
				'<a href="%1$s">%2$s</a>',
				esc_url( $archive_link ),
				esc_html( $obj->labels->name )
			);
		}
	}

	return $crumbs;
}

/**
 * Get breadcrumb label for taxonomy archive pages.
 *
 * @param WP_Term $term Current term.
 * @return string
 */
function zzjz_theme_get_term_breadcrumb_label( WP_Term $term ) {
	if (
		is_tax( 'vrsta' )
		&& function_exists( 'zzjz_normalize_konkurs_section' )
		&& function_exists( 'zzjz_get_konkurs_term_label' )
	) {
		$section = zzjz_normalize_konkurs_section( $term->slug );

		return $section ? zzjz_get_konkurs_term_label( $section ) : $term->name;
	}

	return $term->name;
}

/**
 * Shortcode: [zzjz_doc_button]
 *
 * Renders a document download button using post meta.
 *
 * @return string
 */
function zzjz_theme_doc_button_shortcode() {
	$post_id = get_the_ID();

	if ( ! $post_id ) {
		return '';
	}

	$url = get_post_meta( $post_id, '_zzjz_doc_url', true );

	if ( ! $url ) {
		return '';
	}

	$extension = get_post_meta( $post_id, '_zzjz_doc_type', true );
	$label     = $extension ? strtoupper( sanitize_text_field( $extension ) ) : __( 'DOKUMENT', 'zzjz' );

	return sprintf(
		'<a class="zzjz-pdf-btn" href="%1$s" target="_blank" rel="noopener">%2$s %3$s</a>',
		esc_url( $url ),
		esc_html__( 'Preuzmi', 'zzjz' ),
		esc_html( $label )
	);
}
add_shortcode( 'zzjz_doc_button', 'zzjz_theme_doc_button_shortcode' );