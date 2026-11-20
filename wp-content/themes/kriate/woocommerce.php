<?php
/*
 * This file is used to generate different page layouts set from backend.
 */
	get_header ();
	
	/* Get Inner Header */ 
	if(function_exists('kriate_secondary_header')) {
		kriate_secondary_header($post->ID, get_the_title()); 
	} ?>
	
	<!-- Page Content Starts -->
	<div id ="main" class ="page-content">
		<div class = "container">
			<div class = "row">		
				<?php /* Content Area */ woocommerce_content(); ?>
			</div>
		</div>
	</div>	
	

<?php get_footer(); ?>