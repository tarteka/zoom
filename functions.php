<?php
function register_my_menu() {
  register_nav_menu('header-menu',__( 'Header Menu' ));
}
add_action( 'init', 'register_my_menu' );
add_filter('nav_menu_css_class', 'AddCurrentMenuItemClass',10,2);


function AddCurrentMenuItemClass($classes,$item)
	{
		$link = site_url().$_SERVER['REQUEST_URI'];
		if(strpos($link, $item->url) !== false)
			{
				$classes[] = 'current-menu-item';
			}
			return $classes;
	}	
	function social_media_icons( $contactmethods ) {
    // Add social media
    $contactmethods['twitter'] = 'Twitter';
    $contactmethods['facebook'] = 'Facebook';
    $contactmethods['pinterest'] = 'Pinterest';
    $contactmethods['instagram'] = 'Instagram';
    $contactmethods['slider'] = 'Inserta el ID del Slider';
    $contactmethods['banner'] = 'Inserta el ID del Banner';
    $contactmethods['avislegal'] = 'Inserta la dirección del aviso legal (ej: avis-legal)';
    return $contactmethods;
}
add_filter('user_contactmethods','social_media_icons',10,1);	

if ( ! function_exists( 'twentytwelve_content_nav' ) ) :
/**
 * Displays navigation to next/previous pages when applicable.
 *
 * @since Twenty Twelve 1.0
 */
function twentytwelve_content_nav( $html_id ) {
	global $wp_query;

	$html_id = esc_attr( $html_id );

	if ( $wp_query->max_num_pages > 1 ) : ?>
		<nav id="<?php echo $html_id; ?>" class="navigation" role="navigation">
			<div class="nav-previous alignleft"><?php next_posts_link( __( '<span class="meta-nav">&larr;</span> Older posts', 'twentytwelve' ) ); ?></div>
			<div class="middle"><a href="<?php echo site_url(); ?>">HOME</a></div>
			<div class="nav-next alignright"><?php previous_posts_link( __( 'Newer posts <span class="meta-nav">&rarr;</span>', 'twentytwelve' ) ); ?></div>
		</nav><!-- #<?php echo $html_id; ?> .navigation -->
	<?php endif;
}
endif;

/* ACTIVAR IMAGEN DESTACADA y CONFIGURAR EL EXCERPT*/
add_theme_support( 'post-thumbnails' );

add_filter( 'post_thumbnail_html', 'wps_post_thumbnail', 10, 3 );
function wps_post_thumbnail( $html, $post_id, $post_image_id ) {
  $html = '<span class="removed_link" title="&#039; . get_permalink( $post_id ) . &#039;">' . $html . '</span>';
  return $html;
}

function longitud_excerpt($length) {
    return 100;
}
add_filter('excerpt_length', 'longitud_excerpt');




?>