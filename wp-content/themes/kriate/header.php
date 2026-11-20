<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php esc_html(bloginfo( 'charset' )); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="profile" href="http://gmpg.org/xfn/11">
	
	<?php wp_head(); ?>
</head>

<body <?php body_class();?> itemscope>

    <?php
        if ( function_exists( 'wp_body_open' ) ) {
            wp_body_open();
        }
    ?>
	
	<!--Wrapper Start-->
	<main>
	<?php 
		 
		global $post;
		/* For 404 & Search Page 
		
		* Default or Selected will Be used
		
		*/
		
		if(is_search() || is_404() || is_archive()){
		
			$kriate_header_style = '';
			
		}else{
		
			/* Fetch Header Selected From Theme Panel 
			*
			* Custom File For Header Functions
			*
			*/
		
			$kriate_header_style = get_post_meta( get_the_ID(), 'page_header_style', true );
			
		}
		
		/* Get Header HTML 
		
		*  All Header Function Resides in 
		
		*  includes\headers\headers.php
			
		*/
	
		kriate_print_header_html($kriate_header_style);
		
		/* Get Inner Header */ 
		if(function_exists('kriate_secondary_header') & is_page()) {
			kriate_secondary_header($post->ID, get_the_title()); 
		}
?>