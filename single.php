<?php get_header(); ?>

<div id="content">
	    <div id="post">	
    	<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    		<div id="post-content">
				<h1><a class="post-title" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
				<?php the_content(__('Seguir leyendo'));?>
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
			<div id="comments">
				<?php comments_template(); ?>
			</div>
    </div> <!-- Fin #post -->
    


</div><!-- Fin #content -->

<?php get_footer(); ?>