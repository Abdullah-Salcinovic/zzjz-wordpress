<?php
/**
 * Fallback block patterns.
 *
 * @package ZZJZ
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Determine whether a block pattern is already registered.
 *
 * @param string $name Pattern name.
 * @return bool
 */
function zzjz_theme_is_block_pattern_registered( $name ) {
	if ( ! class_exists( 'WP_Block_Patterns_Registry' ) ) {
		return false;
	}

	$registry = WP_Block_Patterns_Registry::get_instance();

	if ( ! method_exists( $registry, 'is_registered' ) ) {
		return false;
	}

	return $registry->is_registered( $name );
}

/**
 * Register a block pattern only if it does not already exist.
 *
 * @param string               $name       Pattern name.
 * @param array<string, mixed> $properties Pattern properties.
 * @return void
 */
function zzjz_theme_register_block_pattern_once( $name, $properties ) {
	if ( zzjz_theme_is_block_pattern_registered( $name ) ) {
		return;
	}

	register_block_pattern( $name, $properties );
}

/**
 * Register fallback block patterns.
 *
 * These are registered from PHP so the theme still has useful defaults even
 * when pattern files are missing or the parent theme does not provide them.
 *
 * @return void
 */
function zzjz_theme_register_fallback_block_patterns() {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	zzjz_theme_register_block_pattern_once(
		'zzjz/hero-alert',
		array(
			'title'      => __( 'Hero / Hitno obavještenje', 'zzjz' ),
			'categories' => array( 'zzjz' ),
			'content'    => '<!-- wp:group {"className":"is-style-alert-warning"} -->
<div class="wp-block-group is-style-alert-warning">
	<!-- wp:heading {"level":3} -->
	<h3>Važno obavještenje</h3>
	<!-- /wp:heading -->

	<!-- wp:paragraph -->
	<p>Kratak opis situacije. <a href="/obavjestenja">Detalji</a>.</p>
	<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->',
		)
	);

	zzjz_theme_register_block_pattern_once(
		'zzjz/sluzbe-grid',
		array(
			'title'      => __( 'Kartice Službi', 'zzjz' ),
			'categories' => array( 'zzjz' ),
			'content'    => '<!-- wp:query {"query":{"perPage":6,"postType":"sluzba","order":"asc","orderBy":"title"},"displayLayout":{"type":"flex","columns":3}} -->
<div class="wp-block-query">
	<!-- wp:post-template -->
		<!-- wp:group {"className":"is-style-card"} -->
		<div class="wp-block-group is-style-card">
			<!-- wp:post-featured-image {"isLink":true} /-->
			<!-- wp:post-title {"level":3,"isLink":true} /-->
			<!-- wp:post-excerpt {"moreText":"Detalji"} /-->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->
</div>
<!-- /wp:query -->',
		)
	);

	zzjz_theme_register_block_pattern_once(
		'zzjz/bilteni-grid',
		array(
			'title'      => __( 'Grid Biltena', 'zzjz' ),
			'categories' => array( 'zzjz' ),
			'content'    => '<!-- wp:query {"query":{"perPage":12,"postType":"bilten","order":"desc","orderBy":"date"},"displayLayout":{"type":"flex","columns":3}} -->
<div class="wp-block-query">
	<!-- wp:post-template -->
		<!-- wp:group {"className":"is-style-card"} -->
		<div class="wp-block-group is-style-card">
			<!-- wp:post-title {"level":3,"isLink":true} /-->
			<!-- wp:post-date {"className":"is-style-pill"} /-->
			<!-- wp:post-excerpt {"moreText":"Otvori"} /-->
		</div>
		<!-- /wp:group -->
	<!-- /wp:post-template -->
</div>
<!-- /wp:query -->',
		)
	);

	zzjz_theme_register_block_pattern_once(
		'zzjz/cta-traka',
		array(
			'title'      => __( 'CTA traka (Kontakt / Usluge / Dokumenti)', 'zzjz' ),
			'categories' => array( 'zzjz' ),
			'content'    => '<!-- wp:group {"className":"zzjz-section"} -->
<div class="wp-block-group zzjz-section">
	<!-- wp:buttons -->
	<div class="wp-block-buttons">
		<!-- wp:button {"backgroundColor":"primary"} -->
		<div class="wp-block-button">
			<a class="wp-block-button__link has-primary-background-color has-background" href="/kontakt">Kontakt</a>
		</div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline">
			<a class="wp-block-button__link" href="/usluge">Usluge</a>
		</div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline">
			<a class="wp-block-button__link" href="/dokumenti">Dokumenti</a>
		</div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->',
		)
	);

	zzjz_theme_register_block_pattern_once(
		'zzjz/korisni-linkovi',
		array(
			'title'      => __( 'Korisni linkovi (Grid)', 'zzjz' ),
			'categories' => array( 'zzjz' ),
			'content'    => '<!-- wp:group {"className":"zzjz-section"} -->
<div class="wp-block-group zzjz-section">
	<!-- wp:heading {"level":3} -->
	<h3>Korisni linkovi</h3>
	<!-- /wp:heading -->

	<!-- wp:columns -->
	<div class="wp-block-columns">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:list -->
			<ul>
				<li><a href="https://www.zzjz-hnk.ba">ZZJZ HNK</a></li>
				<li><a href="https://www.hzjz.hr">HZJZ</a></li>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:list -->
			<ul>
				<li><a href="#">Epidemiologija</a></li>
				<li><a href="#">Imunizacija</a></li>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:list -->
			<ul>
				<li><a href="#">Javni pozivi</a></li>
				<li><a href="#">Natječaji</a></li>
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->',
		)
	);
}
add_action( 'init', 'zzjz_theme_register_fallback_block_patterns', 9 );