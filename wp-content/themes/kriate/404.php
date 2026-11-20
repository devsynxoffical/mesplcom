<?php
/*
 * This file will generate 404 error page.
 */	
	@get_header(); 
	
	/* Get Inner Header */ 
	if(function_exists('kriate_secondary_header')) {
		kriate_secondary_header('', esc_html__('404 Error Page', 'kriate')); 
	} ?>
	
	<section>
		<div class="gap pt-70 pb-100">
			<div class="container">
				<div class="error-page pb-260">
					<div class="error-page-inner">
						<h1 itemprop="headline"><?php esc_html_e('4','kriate');?><i class="thm-clr"><?php esc_html_e('0','kriate');?></i><?php esc_html_e('4','kriate');?></h1>
						<span><?php esc_html_e('Error!','kriate');?> <span><?php esc_html_e('Page Not Found','kriate');?></span></span>
						<p itemprop="description"><?php esc_html_e('It seems we cant find what you are looking for. Perhaps searching can help or go ','kriate');?><a class="thm-clr" href="<?php echo esc_url(home_url('/')); ?>" itemprop="url"><?php esc_html_e('Back To Hompage','kriate');?></a></p>
						<div class="search-form brd-rd30">
							<?php get_search_form();?>
						</div>
					</div>
				</div><!-- Error Page -->
			</div>
		</div>
	</section>
		
<?php get_footer();?>