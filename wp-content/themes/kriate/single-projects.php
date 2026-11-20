<?php  get_header(); 
	
	if ( have_posts() ){ while (have_posts()){ the_post(); global $post;

	$projects_sidebar_layout = get_post_meta( get_the_ID(), 'projects_sidebar_layout', true );
	$projects_sidebar_selected = get_post_meta( get_the_ID(), 'projects_sidebar_selected', true );
	
	$user = wp_get_current_user($post->ID);
	$avatar_url = get_avatar_url($user->ID, array("size"=>32));
	$avatar_url_large = get_avatar_url($user->ID, array("size"=>170));

	/* Get Inner Header */ 
	if(function_exists('kriate_secondary_header')) {
		kriate_secondary_header($post->ID, get_the_title()); 
	} ?>
	
	<section>
		<div class="w-100 pt-100 pb-100 position-relative">
			<div class="container">
				<div class="post-detail-wrap w-100">
					<div class="row">
						<?php /* Left Sidebar */
						if($projects_sidebar_layout == 'left'){ ?>
							<div class="col-md-6 col-sm-6 col-lg-4">
                                <aside class="sidebar w-100">
									<?php dynamic_sidebar( $projects_sidebar_selected ); ?>
								</aside>
							</div>
						<?php } /*endif */ ?>
						<div class="<?php if($projects_sidebar_layout == 'no'){ echo 'col-md-12 col-sm-12 col-lg-12'; }else{ echo 'col-md-12 col-sm-12 col-lg-8'; } ?>">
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
										<a href = "<?php echo get_day_link(get_post_time('Y'), get_post_time('m'), get_post_time('j'));  ?>"><?php echo get_the_date('M, d Y'); ?></a>
									</li>
									<li class = "cate-meta"><i class="far fa-folder-open thm-clr"></i><?php echo get_the_term_list($post->ID, 'projects-category', '', ', ');?></li>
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
								?>
								<div class="detail-share w-100">
									<span><?php esc_html_e('Share:','kriate'); ?></span>
									<?php if(function_exists('kriate_post_social_shares')){ echo kriate_post_social_shares($post->ID); } ?>
								</div>
								<?php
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
						<?php /* Right Sidebar */
						if($projects_sidebar_layout == 'right'){ ?>
							<div class="col-md-6 col-sm-6 col-lg-4">
								<aside class="sidebar w-100">
									<?php dynamic_sidebar( $projects_sidebar_selected ); ?>
								</aside>
							</div>
						<?php } /*endif */ ?>
					</div>
				</div><!-- Post Detail Wrap -->
			</div>
		</div>
	</section>
	
<?php 
	}
  }
get_footer(); 
?>