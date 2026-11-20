<?php
/** 

* The template for displaying the footer 

* Contains footer content and the closing of the #main and #page div elements. 

* @package WordPress 

* @subpackage WP

*/
	global $post;
	
	if (isset($post)) {
		
		$kriate_footer_style = get_post_meta( get_the_ID(), 'page_footer_style', true );
	
	} else {
		
		$kriate_footer_style = '';
	}
	
	kriate_footer_html($kriate_footer_style); ?> 
   
</main>

<?php wp_footer(); ?>

</body>

</html>