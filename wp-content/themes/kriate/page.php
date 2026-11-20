<?php
/*
 * This file is used to generate different page layouts set from backend.
 */
	get_header (); ?>
	
	<!-- Page Content Starts -->
	<div id ="main" class ="w-100 pb-80 position-relative tt-block page-content">
		<div class = "container">
			<div class = "row">		
				<?php /* Content Area */ kriate_print_default_content_item(); ?>
			</div>
		</div>
	</div>	
	

<?php get_footer(); ?>