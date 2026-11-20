<?php 
get_header();

if (have_posts()){ while (have_posts()){ the_post(); global $post;

	//$post_video_url = get_post_meta( get_the_ID(), 'post_video_url', true );
	//$post_meta_views = get_post_meta( get_the_ID(), 'post_meta_views', true );
	//$post_tags_sharing = get_post_meta( get_the_ID(), 'post_tags_sharing', true );
	//$post_secondary_text = get_post_meta( get_the_ID(), 'post_secondary_text', true );
	//$post_author_intro = get_post_meta( get_the_ID(), 'post_author_intro', true );
	//$author_intro_title = get_post_meta( get_the_ID(), 'author_intro_title', true );
	
	$post_sidebar_layout = get_post_meta( get_the_ID(), 'post_sidebar_layout', true );
	$post_sidebar_selected = get_post_meta( get_the_ID(), 'post_sidebar_selected', true );
	

	$user = wp_get_current_user($post->ID);
	$avatar_url = get_avatar_url($user->ID, array("size"=>32));
	$avatar_url_large = get_avatar_url($user->ID, array("size"=>170));
	
	/* Get Comment Count */
	$comment_count = wp_count_comments( $post->ID );
	$comment_count = $comment_count->total_comments;
	

	/* Get Inner Header */ 
	if(function_exists('kriate_secondary_header')) {
		kriate_secondary_header($post->ID, get_the_title()); 
	} ?>
	
	<section>
		<div class="w-100 pt-80 pb-100 position-relative">
			<div class="container">
				<div class="post-detail-wrap w-100">
					<div class="row">
						<?php /* Left Sidebar */
						if($post_sidebar_layout == 'left'){ ?>
							<div class="col-md-6 col-sm-6 col-lg-4">
                                <aside class="sidebar w-100">
									<?php dynamic_sidebar( $post_sidebar_selected ); ?>
								</aside>
							</div>
						<?php } /*endif */ ?>
						<div class="content-section <?php if(is_active_sidebar('default-sidebar')){ echo 'col-md-8 col-sm-12 col-lg-8'; }else{ echo 'col-md-12 col-sm-12 col-lg-12';} ?>">	
							<div class="post-detail w-100">
								<?php if(has_post_thumbnail()){ ?> 
									<?php echo get_the_post_thumbnail($post->ID, 'kriate-post-detail', array( 'class' => 'img-fluid w-100' ));?>
								<?php } /*endif*/ ?>
								<div class = "tt-posts post-dta">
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
								</div>
								
								<?php /* The Content */
									the_content(); 		
									wp_link_pages( array(
										'before'      => '<div class="page-links"><span class="page-links-title">' . esc_html__( 'Pages:', 'kriate' ) . '</span>',
										'after'       => '</div>',
										'link_before' => '',
										'link_after'  => '',
										'pagelink'    => '<span>%</span>',
										'separator'   => '',
									) );
								
								if(function_exists('kriate_post_social_shares')){ ?>
								<div class="detail-share w-100">
									<span><?php esc_html_e('Share:','kriate'); ?></span>
									<?php if(function_exists('kriate_post_social_shares')){ echo kriate_post_social_shares($post->ID); } ?>
								</div>
								<?php }
								/* Comments list Template */ if ( comments_open() || get_comments_number() ) : comments_template(); endif; ?>
								<?php if (comments_open()){ ?> 
								<div class = "reply-form w-100">
									<?php /* comment Form */
									$post_commenter = wp_get_current_commenter();
									$req = get_option( 'require_name_email' );
									$aria_req = ( $req ? " aria-required='true'" : '' );
									if(function_exists('kriate_comment_form_temp')){ ?>
										<?php echo kriate_comment_form_temp($post_commenter, $req, $aria_req ); ?>
									<?php 
									}
									?>
								</div>
								<?php } ?>
							</div>						
						</div>
						<?php
						/* Right Sidebar */
						  if(is_active_sidebar('default-sidebar')){ ?>
							<div id="right-sidebar" class="wpb_widgetised_column col-md-4 col-lg-4">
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
				</div><!-- Post Detail Wrap -->
			</div>
		</div>
	</section>
	
	<?php 
	}/*end of while statement*/

} /*end of if statement*/
get_footer(); ?>