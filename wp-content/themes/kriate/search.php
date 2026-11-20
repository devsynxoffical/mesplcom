<?php
/*
 * This file is used to generate WordPress standard archive/category pages.
 */
	get_header ();
	
	if(empty($paged)){
		$paged = (get_query_var('page')) ? get_query_var('page') : 1; 
	}
	
	/* Get Inner Header */ 
	if(function_exists('kriate_secondary_header')) {
		kriate_secondary_header('', esc_html__('Results For : ','kriate'). '<span>'.esc_html(get_search_query()). '</span>'); 
	}
	
	/* Variable Redux Options */
	global $kriate_options;
	
	/* 1. Set Sidebar Layout */
	$default_page_layout_style = isset($kriate_options['sidebar-layout']) ? $kriate_options['sidebar-layout'] : ''; ?>
	
	
	<?php /* Loop */ if ( have_posts() ) {  ?>
	
		<section>
		<div class="gap">
			<div class="container">
				<div class="w-100 pt-80 pb-100 position-relative tt-block post-detail-wrap">
					<div class="row">	
					<!-- Content Section Start -->
					<div class="content-section <?php if(is_active_sidebar('default-sidebar')){ echo 'col-md-8 col-sm-12 col-lg-8'; }else{ echo 'col-md-12';} ?>">	
					<?php /* Loop */ if ( have_posts() ) { ?>
					    <div class="blg-pst-wrp">	
							<?php /* Loop Starts */
							while ( have_posts() ) : the_post(); global $post;
							$kriate_post_format = get_post_format();
							/* Post Tags */
							$posttags = get_the_tags();
							/* Post Categories */
							$post_categories = wp_get_post_categories( $post->ID );
							/* Cats Array */
							$cats = array(); 
							/* Archive URL */
							$archive_year  = get_the_time('Y'); 
							$archive_month = get_the_time('m'); 
							$archive_day   = get_the_time('d'); 
							
							$user = wp_get_current_user($post->ID);
							$avatar_url = get_avatar_url($user->ID, array("size"=>32));
							/* Get Author ID */
							$author_id = $post->post_author;
							$featured_image_url = get_the_post_thumbnail_url($post->ID, 'tabligh-post-detail');
							/* Sticky Class  */
							if(is_sticky($post->ID)){ $sticky_class = 'sticky'; }else{ $sticky_class = '';} ?> 
								<!-- Post Body Controller -->
								<div <?php post_class('tt-posts'); ?>>
									<?php if(has_post_thumbnail()){ ?> 
									<div class="post-img2">
										<?php echo get_the_post_thumbnail($post->ID, 'kriate-post-detail', array( 'class' => 'img-fluid w-100' ));?>
									</div>
									<?php } /*endif*/ ?>
									<div class="post-info2">
										<ul class="post-meta2 d-inline-flex flex-wrap align-items-center mb-0 list-unstyled">
											<?php if($avatar_url){ ?>
											<li class = "author-meta">
												<i class="far fa-edit thm-clr"></i>
												<a href="<?php echo get_author_posts_url( get_the_author_meta( 'ID' ), get_the_author_meta( 'user_nicename' ) ); ?>"><?php echo get_the_author_meta( 'display_name' , $post->post_author ); ?></a>
											</li>
											<?php } ?>
											<li class = "date-meta">
												<i class="far fa-calendar-alt thm-clr"></i>
												<a href = "<?php echo get_day_link(get_post_time('Y'), get_post_time('m'), get_post_time('j'));  ?>"><?php echo get_the_date(get_option('date_format')); ?></a>
											</li>
											<li class = "cate-meta"><i class="far fa-folder-open thm-clr"></i><?php echo get_the_category_list(', ');?></li>
										</ul>
										<h3 class="mb-0"><a href="<?php echo get_the_permalink(); ?>"><?php echo get_the_title(); ?></a></h3>
										<p class="mb-0"><?php echo wp_trim_words( get_the_content(), 45, '...' ); ?></p>
										<a class="thm-btn thm-bg" href="<?php echo get_the_permalink(); ?>"><?php esc_html_e('Continue Reading','kriate'); ?><span></span><span></span><span></span><span></span></a>
									</div>
								</div>
								
							<?php endwhile; /*endwhile */ 
							if(function_exists('kriate_numeric_posts_nav')){ ?>
								<div class="pagination-wrap mt-40 d-flex flex-wrap justify-content-left text-left w-100">
									<ul class="pagination mb-0">
										<?php echo kriate_numeric_posts_nav(); ?>
									</ul>
								</div>
							<?php }
						} /* endif */ ?>
						</div>
					</div>
					<?php
					/* Right Sidebar */
					  if($default_page_layout_style == 'right' || empty($default_page_layout_style)){ ?>
						<div id="right-sidebar" class="wpb_widgetised_column col-md-4">
							<aside>
								<div class="sidebar_wrapper remove-ext11">
									<?php 
										if(is_active_sidebar('default-sidebar')){
											dynamic_sidebar( 'default-sidebar' );
										} 
									?>
								</div>
							</aside>
						</div>
					<?php } /*endif */ ?>	      						
				</div>
			</div>
		</div>
	</section>
		
	<?php }else{ ?>
		<section>
			<div class="gap pt-70 pb-100">
				<div class="container">
					<div class="error-page pb-260">
						<div class="error-page-inner">
							<h2 itemprop="headline"><?php esc_html_e('Sorry, Nothing Found!','kriate');?></i></h2>
							<p itemprop="description"><?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.','kriate');?><a class="thm-clr" href="<?php echo esc_url(home_url('/')); ?>" itemprop="url"><?php esc_html_e('Back To Hompage','kriate');?></a></p>
							<div class="search-form brd-rd30">
								<?php get_search_form();?>
							</div>
						</div>
					</div><!-- Error Page -->
				</div>
			</div>
		</section>
		<?php
	} ?>
		
<?php get_footer(); ?>