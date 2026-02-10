<?php get_header(); ?>

<div id="content">
	    <div id="post">	
    	<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    		<div class="page" id="post-content">
				<h1><a class="post-title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
				<?php the_content(__('Seguir leyendo'));?>
			</div><!-- Fin #post-content -->
		<?php endwhile; else: ?>
			<div class="page" id="post-content">
				<p><strong>Ups! Aqui no hay nada.</strong></p></div>
			</div>
		<?php endif; ?>
    </div> <!-- Fin #post -->
    
</div><!-- Fin #content -->

<?php get_footer(); ?>