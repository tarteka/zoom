<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" <?php language_attributes(); ?>>
<head profile="http://gmpg.org/xfn/11">
<meta http-equiv="Content-Type" content="<?php bloginfo('html_type'); ?>; charset=<?php bloginfo('charset'); ?>" />
<title>
    <?php if ( is_home() ) { ?><?php bloginfo('name'); ?> | <?php bloginfo('description'); ?><?php } ?>
    <?php if ( is_author() ) { ?><?php bloginfo('name'); ?> | Archivo por autor<?php } ?>
    <?php if ( is_single() ) { ?><?php wp_title(''); ?> | <?php bloginfo('name'); ?><?php } ?>
    <?php if ( is_page() ) { ?><?php bloginfo('name'); ?> | <?php wp_title(''); ?><?php } ?>
    <?php if ( is_category() ) { ?><?php bloginfo('name'); ?> | <?php single_cat_title(); ?><?php } ?>
    <?php if ( is_month() ) { ?><?php bloginfo('name'); ?> | Archivo por Mes | <?php the_time('F'); ?><?php } ?>
    <?php if ( is_search() ) { ?><?php bloginfo('name'); ?> | Resultados<?php } ?>
    <?php if (function_exists('is_tag')) { if ( is_tag() ) { ?><?php bloginfo('name'); ?> | <?php  single_tag_title("", true); } } ?>
</title>
<link rel="stylesheet" type="text/css" media="all" href="<?php bloginfo('template_directory'); ?>/styles/reset.css" />
<link href='http://fonts.googleapis.com/css?family=Pompiere|Roboto+Slab' rel='stylesheet' type='text/css'>
<link rel="stylesheet" type="text/css" href="<?php bloginfo('stylesheet_url'); ?>" media="screen" />
<link rel="alternate" type="application/rss+xml" title="RSS 2.0" href="<?php bloginfo('rss2_url'); ?>" />
<link rel="pingback" href="<?php bloginfo('pingback_url'); ?>" />

<?php wp_head(); ?>
</head>

<body>
<div id="content-wrapper">
    <div id="header">
        <div id="logo">
            <a href=" <?php echo home_url(); ?> "><img src="<?php bloginfo('template_url'); ?>/img/logo.png" /></a>
		</div><!-- fin logo -->
        <div id="clear"></div>
        <div id="social"><!-- iconos sociales -->
        	<ul>
        		<li><?php if ( get_the_author_meta('facebook',2) ) : ?><a href="http://www.facebook.com/<?php the_author_meta('facebook',2); ?>" title="Facebook"><img src="<?php bloginfo( 'template_url' ) ?>/img/facebook-icon.png" /></a>
					<?php endif; ?>
				</li>
        		<li><?php if ( get_the_author_meta('twitter',2) ) : ?><a href="http://www.twitter.com/<?php the_author_meta('twitter',2); ?>" title="Twitter"><img src="<?php bloginfo( 'template_url' ) ?>/img/twitter-icon.png" /></a>
					<?php endif; ?>
				</li>
				<li><?php if ( get_the_author_meta('instagram',2) ) : ?><a href="http://www.instagram.com/<?php the_author_meta('instagram',2); ?>" title="Instagram"><img src="<?php bloginfo( 'template_url' ) ?>/img/instagram-icon.png" /></a>
					<?php endif; ?>
				</li>
				<li><?php if ( get_the_author_meta('pinterest',2) ) : ?><a href="http://www.pinterest.com/<?php the_author_meta('pinterest',2); ?>" title="Pinterest"><img src="<?php bloginfo( 'template_url' ) ?>/img/pinterest-icon.png" /></a>
					<?php endif; ?>
				</li>
				<li id="mail"><?php if ( get_the_author_meta('user_email',2) ) : ?><a href="mailto:<?php the_author_meta('user_email',2) ?>" title="E-mail"><img src="<?php bloginfo( 'template_url' ) ?>/img/mail-icon.png" /></a>
					<?php endif; ?>
				</li>
            </ul>			
        </div><!-- fin iconos sociales -->
        
		 <div id="clear"></div>
		<div id="main-menu"><!-- menú de navegación -->
        <?php wp_nav_menu(array('theme_location'  => 'header-menu',
        						'sort_column' => 'menu_order',  
        						'container_id' => 'main-menu2',
        						) ); ?>
		</div><!-- fin menú de navegación -->
		
    </div> <!-- fin header -->