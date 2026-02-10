<div id="footer">
	<div id="f_left">
       	<p>
       		Copyright © 2013 <a href="http://tonivilches.com" target="_blank" title="Fotograf Girona">Toni Vilches Fotografia</a>
	   		<?php if ( get_the_author_meta('avislegal',2) ) : ?> 
	   			| <a href="<?php echo site_url(); ?>/<?php the_author_meta('avislegal',2); ?>">Avís Legal</a>
	   		<?php endif; ?>
    </div>
    <div id="f_right">
	    <p>web created by <a href="http://morenosanchez.es" target="_blank" title="Web Developer">Sergio Moreno</a> & design by <a href="http://sergigor.com/" target="_blank" title="Art & Design Studio">Sergi Gor</a></p>
    </div>
</div><!-- Fin footer-->

</div><!-- Fin wrapper-->
<?php wp_footer(); ?>
<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-6152415-13', 'zoom.cat');
  ga('send', 'pageview');

</script>
</body>
</html>