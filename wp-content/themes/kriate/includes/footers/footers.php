<?php /*
	
	* Footers File
	-------------------------*
 	This file Contain all the custom Built in function *
	Developer Note: do not update this file.*
	---------------------------------------------------------------------*/

	function kriate_footer_style_1(){ 
		
		global $kriate_options; if(is_active_sidebar('footer-1-space-1') || is_active_sidebar('footer-sidebar')){ $footer_class = "w-100 bg-color5 pt-80 pb-10 position-relative"; }else{ $footer_class = ""; } ?>
		
		<footer>
			<div class="<?php echo esc_attr($footer_class); ?>">
				<div class="particles-js" id="prtcl5"></div>
				<div class="container">
					<div class="footer-data w-100">
						<div class="row">
						<?php if(is_active_sidebar('footer-1-space-1') || is_active_sidebar('footer-1-space-2')){ ?>
							<?php if(is_active_sidebar('footer-1-space-1')){ ?>
								<div class="col-md-6 col-sm-6 col-lg-3">
									<?php dynamic_sidebar('footer-1-space-1'); ?>
								</div>
							<?php } ?>
								<div class="col-md-6 col-sm-6 col-lg-3 order-lg-1">
									 <?php dynamic_sidebar('footer-1-space-5'); ?>
								</div>
								<div class="col-md-12 col-sm-12 col-lg-6">
                                    <div class="row">
                                        <div class="col-md-4 col-sm-4 col-lg-4">
                                            <div class="widget w-100">
                                               <?php dynamic_sidebar('footer-1-space-2'); ?>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-4 col-lg-4">
                                            <div class="widget w-100">
                                                <?php dynamic_sidebar('footer-1-space-3'); ?>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-4 col-lg-4">
                                            <div class="widget w-100">
                                               <?php dynamic_sidebar('footer-1-space-4'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

						<?php }else{ ?>
							<?php if(is_active_sidebar('footer-sidebar')){ ?>
								
									<?php dynamic_sidebar('footer-sidebar'); ?>
								
							<?php } ?>
						<?php } ?>
						</div>
					</div><!-- Footer Data -->
				</div>
			</div>
		</footer><!-- Footer -->
		<div class="copyright w-100 text-center bg-color6 position-relative">
			<?php
			/* getting copyright text from back-end settings */
			$kriate_copyright = isset($kriate_options['footer_copy_right']) ? $kriate_options['footer_copy_right'] : '';
			
			if(!empty($kriate_copyright)){ 
				$allowed_html = array(
					'a' => array(
						'href' => array(),
						'title' => array(),
						'class' => array()
					),
					'br' => array(),
					'em' => array(),
					'strong' => array(),
					'p' => array(),
				);
			} 
			/* Display Copyright Text */
			if(!empty($kriate_copyright)){
				echo '<p class="mb-0">'.wp_kses($kriate_copyright, $allowed_html).'</p>';
			}elseif(!isset($kriate_options)){
				echo '<p class="mb-0" itemprop="description">'.esc_html__('Copyright 2023, ','kriate').' <a href="#" itemprop="url" target="_blank">'.esc_html__('All Rights Reserved','kriate').'</a></p>';
			}else{
				/* Yet to be implemented */
			}
			?>
		</div><!-- Bottom Bar -->
	
	<?php
		
	} /* function ends here */
	
	function kriate_footer_style_2(){ 
		
		global $kriate_options; if(is_active_sidebar('footer-1-space-1') || is_active_sidebar('footer-sidebar')){ $footer_class = "w-100 bg-color5 pt-180 pb-10 position-relative"; }else{ $footer_class = ""; } ?>
		
		<footer>
			<div class="<?php echo esc_attr($footer_class); ?>">
				<div class="particles-js" id="prtcl5"></div>
				<div class="container">
					<div class="footer-data w-100">
						<div class="row">
						<?php if(is_active_sidebar('footer-1-space-1') || is_active_sidebar('footer-1-space-2')){ ?>
							<?php if(is_active_sidebar('footer-1-space-1')){ ?>
								<div class="col-md-6 col-sm-6 col-lg-3">
									<?php dynamic_sidebar('footer-1-space-1'); ?>
								</div>
							<?php } ?>
								<div class="col-md-6 col-sm-6 col-lg-3 order-lg-1">
									 <?php dynamic_sidebar('footer-1-space-5'); ?>
								</div>
								<div class="col-md-12 col-sm-12 col-lg-6">
                                    <div class="row">
                                        <div class="col-md-4 col-sm-4 col-lg-4">
                                            <div class="widget w-100">
                                               <?php dynamic_sidebar('footer-1-space-2'); ?>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-4 col-lg-4">
                                            <div class="widget w-100">
                                                <?php dynamic_sidebar('footer-1-space-3'); ?>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-4 col-lg-4">
                                            <div class="widget w-100">
                                               <?php dynamic_sidebar('footer-1-space-4'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

						<?php }else{ ?>
							<?php if(is_active_sidebar('footer-sidebar')){ ?>
								
									<?php dynamic_sidebar('footer-sidebar'); ?>
								
							<?php } ?>
						<?php } ?>
						</div>
					</div><!-- Footer Data -->
				</div>
			</div>
		</footer><!-- Footer -->
		<div class="copyright w-100 text-center bg-color6 position-relative">
			<?php
			/* getting copyright text from back-end settings */
			$kriate_copyright = $kriate_options['footer_copy_right'];
			
			if(!empty($kriate_copyright)){ 
				$allowed_html = array(
					'a' => array(
						'href' => array(),
						'title' => array(),
						'class' => array()
					),
					'br' => array(),
					'em' => array(),
					'strong' => array(),
					'p' => array(),
				);
			} 
			/* Display Copyright Text */
			if(!empty($kriate_copyright)){
				echo '<p class="mb-0">'.wp_kses($kriate_copyright, $allowed_html).'</p>';
			}elseif(!isset($kriate_options)){
				echo '<p class="mb-0" itemprop="description">'.esc_html__('Copyright 2023, ','kriate').' <a href="#" itemprop="url" target="_blank">'.esc_html__('All Rights Reserved','kriate').'</a></p>';
			}else{
				/* Yet to be implemented */
			}
			?>
		</div><!-- Bottom Bar -->
	
	<?php
		
	} /* function ends here */
	
	function kriate_footer_style_3(){ 
		
		global $kriate_options; if(is_active_sidebar('footer-1-space-1') || is_active_sidebar('footer-sidebar')){ $footer_class = "w-100 bg-color5 pt-195 pb-10 position-relative"; }else{ $footer_class = ""; } ?>
		
		<footer>
			<div class="<?php echo esc_attr($footer_class); ?>">
				<div class="particles-js" id="prtcl5"></div>
				<div class="container">
					<div class="footer-data w-100">
						<div class="row">
						<?php if(is_active_sidebar('footer-1-space-1') || is_active_sidebar('footer-1-space-2')){ ?>
							<?php if(is_active_sidebar('footer-1-space-1')){ ?>
								<div class="col-md-6 col-sm-6 col-lg-3">
									<?php dynamic_sidebar('footer-1-space-1'); ?>
								</div>
							<?php } ?>
								<div class="col-md-6 col-sm-6 col-lg-3 order-lg-1">
									 <?php dynamic_sidebar('footer-1-space-5'); ?>
								</div>
								<div class="col-md-12 col-sm-12 col-lg-6">
                                    <div class="row">
                                        <div class="col-md-4 col-sm-4 col-lg-4">
                                            <div class="widget w-100">
                                               <?php dynamic_sidebar('footer-1-space-2'); ?>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-4 col-lg-4">
                                            <div class="widget w-100">
                                                <?php dynamic_sidebar('footer-1-space-3'); ?>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-4 col-lg-4">
                                            <div class="widget w-100">
                                               <?php dynamic_sidebar('footer-1-space-4'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>

						<?php }else{ ?>
							<?php if(is_active_sidebar('footer-sidebar')){ ?>
								
									<?php dynamic_sidebar('footer-sidebar'); ?>
								
							<?php } ?>
						<?php } ?>
						</div>
					</div><!-- Footer Data -->
				</div>
			</div>
		</footer><!-- Footer -->
		<div class="copyright w-100 text-center bg-color6 position-relative">
			<?php
			/* getting copyright text from back-end settings */
			$kriate_copyright = $kriate_options['footer_copy_right'];
			
			if(!empty($kriate_copyright)){ 
				$allowed_html = array(
					'a' => array(
						'href' => array(),
						'title' => array(),
						'class' => array()
					),
					'br' => array(),
					'em' => array(),
					'strong' => array(),
					'p' => array(),
				);
			} 
			/* Display Copyright Text */
			if(!empty($kriate_copyright)){
				echo '<p class="mb-0">'.wp_kses($kriate_copyright, $allowed_html).'</p>';
			}elseif(!isset($kriate_options)){
				echo '<p class="mb-0" itemprop="description">'.esc_html__('Copyright 2023, ','kriate').' <a href="#" itemprop="url" target="_blank">'.esc_html__('All Rights Reserved','kriate').'</a></p>';
			}else{
				/* Yet to be implemented */
			}
			?>
		</div><!-- Bottom Bar -->
	
	<?php
		
	} /* function ends here */
	
	/* Footer Menu */
	function kriate_footer_menu(){
		wp_nav_menu( array(
				'menu'              => 'footer-menu',
				'theme_location'    => 'footer-menu',
				'depth'             => 1,
				'container'         => 'ul',
				'menu_class'        => 'bottom-links d-inline-flex flex-wrap mb-0 list-unstyled',
			)
		);				
	}
	
	/* Footer Function html */
	function kriate_footer_html($footer=""){

		/* Get Option Value From Theme Options */
		global $kriate_options, $post;
	
		$footer = isset($kriate_options['select-footer-layout']) ? $kriate_options['select-footer-layout'] : '';
		
		if(is_search() || is_404() || is_archive() || is_single()){ 
			
			$footer = isset($kriate_options['select-footer-layout']) ? $kriate_options['select-footer-layout'] : '';
		
		}else{
			
			$footer = get_post_meta( get_the_ID(), 'page_footer_style', true );
		}
		
		if($footer == 'footer1'){
			
			kriate_footer_style_1();
		
		}elseif($footer == 'footer2'){
		
			kriate_footer_style_2();
			
		}elseif($footer == 'footer3'){
		
			kriate_footer_style_3();
			
		}else{	
			kriate_footer_style_1();
		}
		
	}

	
	/* Social Networking Icons */
	function kriate_social_icons_footer($class=''){
		
		/* Get Option Value From Theme Options */
		global $kriate_options;
		
		$twitter_url = $kriate_options['twitter-link'];
		$facebook_url = $kriate_options['facebook-link'];
		$instagram_url = $kriate_options['instagram-link'];
		$linkedin_url = $kriate_options['linkedin-link']; 
		$youtube_url = $kriate_options['youtube-link'];
			
			/* Google Plus */
			if(!empty($instagram_url)){ ?>
				<a class="brd-rd50" data-toggle="tooltip" data-placement="top" href="<?php echo esc_url($instagram_url);?>" title="<?php esc_attr__('Instagram','kriate');?>" itemprop="url" target="_blank"><i class="fa fa-instagram"></i></a>
			<?php } 
			/* Twitter URL */
			if(!empty($twitter_url)){ ?>
				<a class="brd-rd50" data-toggle="tooltip" data-placement="top" href="<?php echo esc_url($twitter_url);?>" title="<?php esc_attr__('Twitter','kriate');?>" itemprop="url" target="_blank"><i class="fa fa-twitter"></i></a>
			<?php }
			/* LinkedIn URL */
			if(!empty($linkedin_url)){ ?>
				<a class="brd-rd50" data-toggle="tooltip" data-placement="top" href="<?php echo esc_url($linkedin_url);?>" title="<?php esc_attr__('Linkedin','kriate');?>" itemprop="url" target="_blank"><i class="fa fa-linkedin"></i></a>
			<?php } 
			/* Facebook URL */
			if(!empty($facebook_url)){ ?>
				<a class="brd-rd50" data-toggle="tooltip" data-placement="top" href="<?php echo esc_url($facebook_url);?>" title="<?php esc_attr__('Facebook','kriate');?>" itemprop="url" target="_blank"><i class="fa fa-facebook"></i></a>
			<?php } 
			/* Youtube URL */
			if(!empty($youtube_url)){ ?>
				<a class="brd-rd50" data-toggle="tooltip" data-placement="top" href="<?php echo esc_url($youtube_url);?>" title="<?php esc_attr__('Youtube','kriate');?>" itemprop="url" target="_blank"><i class="fa fa-youtube"></i></a>
			<?php } 
	} 