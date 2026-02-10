<?php get_header(); ?>

<div id="content">
	<div id="slider">
		<?php if ( get_the_author_meta('slider',2) ) : ?>	
			<?php $id=get_the_author_meta('slider',2) ?>
			<?php echo do_shortcode("[metaslider id=$id]"); ?>
		<?php endif; ?>	
	</div>
	<div id="clear"></div>
	<div id="banners">	
		<div id="banner-left">
			<a href="http://tonivilches.com" target="_blank"><img alt="Toni Vilches fotograf Girona" src="<?php bloginfo( 'template_url' ) ?>/img/banner-logoTVF.png"  />
		</div>
		<div id="banner-right">
			<?php if ( get_the_author_meta('banner',2) ) : ?>	
				<?php $id=get_the_author_meta('banner',2) ?>
				<?php echo do_shortcode("[metaslider id=$id]"); ?>
			<?php endif; ?>		
		</div>
	</div>
	<div id="clear"></div>
    <div id="post">	
    	<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    		<div id="post-content">
				<h1><a class="post-title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
				<?php
					if ( has_post_thumbnail()) {
						echo '<a href="' . get_permalink($post->ID) . '" title="the_title()" alt="the_title()">';
						the_post_thumbnail();
						echo '</a>';
						}?>

				<!-- <?php the_content(__('Seguir leyendo'));?> -->
				<?php the_excerpt(); ?>
				<a class="leer-mas" href="<?php the_permalink(); ?>">Galeria completa ...</a>
			</div><!-- Fin #post-content -->
			<div id="postmeta">
					<p>Escrit el <?php the_time('j \d\e F \d\e Y'); ?> per <?php the_author(); ?></p>
					<p>Categoria: <?php the_category(', ');?></p>
			</div><!-- Fin #postmeta -->
		<?php endwhile; else: ?>
			<div id="post-content">
				<p><strong>Ups! Aqui no hay nada.</strong></p></div>
			</div>
			<div id="postmeta">
					<p>Escrit el <?php the_time('j \d\e F \d\e Y'); ?> per <?php the_author(); ?></p>
					<p>Categoria: <?php the_category(', ');?></p>
			</div>
		<?php endif; ?>
		<?php twentytwelve_content_nav(paginacion); ?>
    </div> <!-- Fin #post -->
    


</div><!-- Fin #content -->

<?php get_footer(); ?>