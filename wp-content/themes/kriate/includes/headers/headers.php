<?php 
/*	
*	---------------------------------------------------------------------
*	This file Contain all the custom Built in function 
*	Developer Note: do not update this file.
*	---------------------------------------------------------------------
*/
	if(!function_exists('kriate_header_style_1')){
		function kriate_header_style_1(){ 

		/* Get Option Value From Theme Options */
		global $kriate_options;
		
		/*1. Top Bar Section */
		$header_topbar_switch = isset($kriate_options['header_topbar_switch']) ? $kriate_options['header_topbar_switch'] : '';
		/*2. Header Social */	
		$header_social_switch = isset($kriate_options['header_social_switch']) ? $kriate_options['header_social_switch'] : '';		
		/*3. Header Meta */
		$header_phone_number = isset($kriate_options['phone_number']) ? $kriate_options['phone_number'] : '';	

		$header_email_id = isset($kriate_options['email_id']) ? $kriate_options['email_id'] : '';
		
		$header_make_donation = isset($kriate_options['signup_text']) ? $kriate_options['signup_text'] : '';
		
		$header_donation_url = isset($kriate_options['signup_url']) ? $kriate_options['signup_url'] : '';
		
		$header_stickyhead_switch = isset($kriate_options['header_stickyhead_switch']) ? $kriate_options['header_stickyhead_switch'] : '';
		
		$header_cart = isset($kriate_options['header_cart']) ? $kriate_options['header_cart'] : '';
		
		$header_phone_caption = isset($kriate_options['header_phone_caption']) ? $kriate_options['header_phone_caption'] : '';
		
		$header_phone_no = isset($kriate_options['header_phone_no']) ? $kriate_options['header_phone_no'] : '';

		/* Header Top Bar News Section */ ?>
		
		<header class="stick style1 w-100">
		<?php if($header_topbar_switch == 1){ ?>	
			<div class="topbar bg-color1 w-100">
				<div class="container">
					<div class="topbar-inner d-flex flex-wrap justify-content-between align-items-center w-100">
						<?php if($header_email_id){ ?>
						<ul class="topbar-info-list mb-0 list-unstyled d-inline-flex">
							<li><i class="thm-clr fas fa-map-marker-alt"></i><?php echo esc_html($header_phone_number);?></li>
							<li><i class="thm-clr far fa-envelope-open"></i><?php esc_html_e('Email:','kriate'); ?> <a href="mailto:<?php echo $header_email_id;?>"><?php echo $header_email_id;?></a></li>
						</ul>
						<?php } ?>
						<?php if(function_exists('kriate_topbar_menu') && has_nav_menu('topbar-menu')){ echo kriate_topbar_menu(); } ?> 
					</div>
				</div>
			</div><!-- Topbar -->
		<?php } ?>
			<div class="logo-info-bar-wrap w-100">
				<div class="container">
					<div class="logo-info-bar-inner w-100 d-flex flex-wrap justify-content-between align-items-center">
						<div class="logo-social d-inline-flex flex-wrap justify-content-between align-items-center">
							<div class="logo">
								<div class="mb-0">
									<a href="<?php echo esc_url(home_url('/')); ?>" title="<?php esc_attr__('Home','kriate'); ?>">
										<?php echo kriate_get_logo_image(); ?>
									</a>
								</div>
							</div><!-- Logo -->
							<?php /* Social Icons */
								if(function_exists('kriate_social_icons_header') && $header_social_switch == 1){ ?>
									<div class="social-links">
										<?php echo kriate_social_icons_header(); ?>
									</div>
							<?php } ?>
						</div>
						<div class="top-info-wrap d-inline-flex flex-wrap justify-content-between align-items-center">
							<?php if($header_phone_no){ ?>
								<div class="call-us">
									<i class="thm-clr flaticon-phone-call"></i>
									<span><?php echo esc_html($header_phone_caption);?></span>
									<strong><a href = "tel:<?php echo esc_html($header_phone_no);?>"><?php echo esc_html($header_phone_no);?></a></strong>
								</div>
							<?php } ?>
							<?php if(class_exists('woocommerce') && $header_cart == 1){ ?>
							<div class="add-cart">
								<?php global $woocommerce;
								$cart_page_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : $woocommerce->cart->get_cart_url(); ?>
								<a href="<?php echo esc_url($cart_page_url); ?>" title="">
									<i class="thm-bg fas fa-shopping-basket"></i>
									<?php echo esc_html__('Your Cart','kriate'); ?>
									<?php global $woocommerce; 
									$count = $woocommerce->cart->cart_contents_count;  ?>
									<span class="d-block">
										(<?php echo sprintf( _n( 'Item: %d ', 'Items: %d', $count, 'kriate' ), $count ); ?>)
									</span>
								</a>
								<div class="widget_shopping_cart_content"><?php echo woocommerce_mini_cart(); ?></div>
							</div>
							<?php } ?>
						</div>
					</div>
				</div>
			</div><!-- Logo Info Bar Wrap -->
			<div class="menu-wrap">
				<div class="container">
					<nav class="d-inline-flex justify-content-between align-items-center w-100 bg-color1">
						<div class="header-left">
							<?php if(function_exists('kriate_desktop_menu')){ echo kriate_desktop_menu(); } ?> 
						</div>
						<?php if($header_make_donation) { ?>
							<div class="header-right-btns">
								<a class="get-quote" href="<?php echo esc_url($header_donation_url); ?>"><i class="far fa-comments"></i><?php echo esc_html($header_make_donation); ?><i class="flaticon-arrow-pointing-to-right"></i></a>
							</div>
						<?php } ?>
					</nav>
				</div>
			</div><!-- Menu Wrap -->
		</header><!-- Header -->
		
		<?php 
		/* Sticky Menu */
		if(function_exists('kriate_sticky_menu') && $header_stickyhead_switch ==  1){ echo kriate_sticky_menu(); }
		
		/* Mobile Header */
			if(function_exists('kriate_mobile_menu')){ echo kriate_mobile_menu(); }
		} 
	}/* end of function */
	
	if(!function_exists('kriate_header_style_2')){
		function kriate_header_style_2(){ 

		/* Get Option Value From Theme Options */
		global $kriate_options;
		
		/*1. Top Bar Section */
		$header_topbar_switch = $kriate_options['header_topbar_switch'];
		/*2. Header Social */
		$header_social_switch = $kriate_options['header_social_switch'];		
		/*3. Header Meta */
		$header_phone_number = $kriate_options['phone_number'];	
		$header_email_id = $kriate_options['email_id'];
		$header_make_donation = $kriate_options['signup_text'];
		$header_donation_url = $kriate_options['signup_url'];
		$header_cart = isset($kriate_options['header_cart']) ? $kriate_options['header_cart'] : '';
		
		$header_phone_caption = isset($kriate_options['header_phone_caption']) ? $kriate_options['header_phone_caption'] : '';
		
		$header_phone_no = isset($kriate_options['header_phone_no']) ? $kriate_options['header_phone_no'] : '';
		
		$header_stickyhead_switch = $kriate_options['header_stickyhead_switch']; ?>
		
		<header class="stick style2 w-100">
			<?php if($header_topbar_switch == 1){ ?>
			<div class="topbar bg-color5 w-100">
				<div class="container">
					<div class="topbar-inner d-flex flex-wrap justify-content-between align-items-center w-100">
						<ul class="topbar-info-list mb-0 list-unstyled d-inline-flex">
							<li><i class="thm-clr fas fa-map-marker-alt"></i><?php echo esc_html($header_phone_number);?></li>
							<li><i class="thm-clr far fa-envelope-open"></i><?php esc_html__('Email: ','kriate');?> <a href="mailto:<?php $header_email_id;?>"><?php echo $header_email_id;?></a></li>
						</ul>
						<?php if(function_exists('kriate_topbar_menu')){ echo kriate_topbar_menu(); } ?> 
					</div>
				</div>
			</div><!-- Topbar -->
			<?php } ?>
			<div class="logo-info-bar-wrap w-100">
				<div class="container">
					<div class="logo-info-bar-inner w-100 d-flex flex-wrap justify-content-between align-items-center">
						<div class="logo-social d-inline-flex flex-wrap justify-content-between align-items-center">
							<div class="logo">
								<div class="mb-0">
									<a href="<?php echo esc_url(home_url('/')); ?>" title="<?php esc_attr__('Home','kriate'); ?>">
										<?php echo kriate_get_logo_image_light(); ?>
									</a>
								</div>
							</div><!-- Logo -->
							<?php /* Social Icons */
							if(function_exists('kriate_social_icons_header') && $header_social_switch == 1){ ?>
								<div class="social-links">
									<?php echo kriate_social_icons_header(); ?>
								</div>
							<?php } ?>
						</div>
						<div class="top-info-wrap d-inline-flex flex-wrap justify-content-between align-items-center">
							<?php if($header_phone_no){ ?>
								<div class="call-us">
									<i class="thm-clr flaticon-phone-call"></i>
									<span><?php echo esc_html($header_phone_caption);?></span>
									<strong><a href = "tel:<?php echo esc_html($header_phone_no);?>"><?php echo esc_html($header_phone_no);?></a></strong>
								</div>
							<?php } ?>
							<?php if(class_exists('woocommerce') && $header_cart == 1){ ?>
							<div class="add-cart">
								<?php global $woocommerce;
								$cart_page_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : $woocommerce->cart->get_cart_url(); ?>
								<a href="<?php echo esc_url($cart_page_url); ?>" title="">
									<i class="thm-bg fas fa-shopping-basket"></i>
									<?php echo esc_html__('Your Cart','kriate'); ?>
									<?php global $woocommerce; $count = $woocommerce->cart->cart_contents_count;  ?>
									<span class="d-block">
										(<?php echo sprintf( _n( 'Item: %d ', 'Items: %d', $count, 'kriate' ), $count ); ?>)
									</span>
								</a>
								<div class="widget_shopping_cart_content"><?php echo woocommerce_mini_cart(); ?></div>
							</div>
							<?php } ?>
						</div>                            
					</div>
				</div>
			</div><!-- Logo Info Bar Wrap -->
			<div class="menu-wrap">
				<div class="container">
					<nav class="d-inline-flex justify-content-between align-items-center w-100">
						<div class="header-left">
							<?php if(function_exists('kriate_desktop_menu')){ echo kriate_desktop_menu(); } ?> 
						</div>
						<?php if($header_make_donation) { ?>
							<div class="header-right-btns">
								<a class="get-quote" href="<?php echo esc_url($header_donation_url); ?>"><i class="far fa-comments"></i><?php echo esc_html($header_make_donation); ?><i class="flaticon-arrow-pointing-to-right"></i></a>
							</div>
						<?php } ?>
					</nav>
				</div>
			</div><!-- Menu Wrap -->
		</header><!-- Header -->
	
		<?php 
		/* Sticky Menu */
		if(function_exists('kriate_sticky_menu') && $header_stickyhead_switch ==  1){ echo kriate_sticky_menu(); }
		
		/* Mobile Header */
			if(function_exists('kriate_mobile_menu')){ echo kriate_mobile_menu(); }
		} 
	}/* end of function */
	
	
	
	if(!function_exists('kriate_header_style_3')){
		function kriate_header_style_3(){ 

		/* Get Option Value From Theme Options */
		global $kriate_options;
		
		/*1. Top Bar Section */
		$header_topbar_switch = $kriate_options['header_topbar_switch'];
		/*2. Header Social */
		$header_social_switch = $kriate_options['header_social_switch'];		
		/*3. Header Meta */
		$header_phone_number = $kriate_options['phone_number'];	
		$header_email_id = $kriate_options['email_id'];
		$header_make_donation = $kriate_options['signup_text'];
		$header_donation_url = $kriate_options['signup_url'];
		$header_stickyhead_switch = $kriate_options['header_stickyhead_switch'];
		
		$header_phone_caption = isset($kriate_options['header_phone_caption']) ? $kriate_options['header_phone_caption'] : '';
		
		$header_phone_no = isset($kriate_options['header_phone_no']) ? $kriate_options['header_phone_no'] : '';
		
		$header_cart = isset($kriate_options['header_cart']) ? $kriate_options['header_cart'] : '';

		/* Header Top Bar News Section */ ?>
		
		<header class="stick style3 w-100">
		<?php if($header_topbar_switch == 1){ ?>
			<div class="topbar bg-color1 w-100">
				<div class="container">
					<div class="topbar-inner d-flex flex-wrap justify-content-between align-items-center w-100">
						<ul class="topbar-info-list mb-0 list-unstyled d-inline-flex">
							<li><i class="thm-clr fas fa-map-marker-alt"></i><?php echo esc_html($header_phone_number);?></li>
							<li><i class="thm-clr far fa-envelope-open"></i><?php esc_html__('Email: ','kriate');?> <a href="mailto:<?php echo $header_email_id;?>"><?php echo $header_email_id;?></a></li>
						</ul>
						<?php if(function_exists('kriate_topbar_menu')){ echo kriate_topbar_menu(); } ?> 
					</div>
				</div>
			</div><!-- Topbar -->
		<?php } ?>
			<div class="logo-info-bar-wrap w-100">
				<div class="container">
					<div class="logo-info-bar-inner w-100 d-flex flex-wrap justify-content-between align-items-center">
						<div class="logo-social d-inline-flex flex-wrap justify-content-between align-items-center">
							<div class="logo">
								<div class="mb-0">
									<a href="<?php echo esc_url(home_url('/')); ?>" title="<?php esc_attr__('Home','kriate'); ?>">
										<?php echo kriate_get_logo_image_dark(); ?>
									</a>
								</div>
							</div><!-- Logo -->
							<?php /* Social Icons */
							if(function_exists('kriate_social_icons_header') && $header_social_switch == 1){ ?>
								<div class="social-links">
									<?php echo kriate_social_icons_header(); ?>
								</div>
							<?php } ?>
						</div>
						<div class="top-info-wrap d-inline-flex flex-wrap justify-content-between align-items-center">
							<?php if($header_phone_no){ ?>
								<div class="call-us">
									<i class="thm-clr flaticon-phone-call"></i>
									<span><?php echo esc_html($header_phone_caption);?></span>
									<strong><a href = "tel:<?php echo esc_html($header_phone_no);?>"><?php echo esc_html($header_phone_no);?></a></strong>
								</div>
							<?php } ?>
							<?php if(class_exists('woocommerce') && $header_cart == 1){ ?>
							<div class="add-cart">
								<?php global $woocommerce;
								$cart_page_url = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : $woocommerce->cart->get_cart_url(); ?>
								<a href="<?php echo esc_url($cart_page_url); ?>" title="">
									<i class="thm-bg fas fa-shopping-basket"></i>
									<?php echo esc_html__('Your Cart','kriate'); ?>
									<?php global $woocommerce; $count = $woocommerce->cart->cart_contents_count;  ?>
									<span class="d-block">
										(<?php echo sprintf( _n( 'Item: %d ', 'Items: %d', $count, 'kriate' ), $count ); ?>)
									</span>
								</a>
								<div class="widget_shopping_cart_content"><?php echo woocommerce_mini_cart(); ?></div>
							</div>
							<?php } ?>
						</div>                            
					</div>
				</div>
			</div><!-- Logo Info Bar Wrap -->
			<div class="menu-wrap style-thr">
				<div class="container">
					<nav class="d-inline-flex justify-content-between align-items-center w-100">
						<div class="header-left">
							<?php if(function_exists('kriate_desktop_menu')){ echo kriate_desktop_menu(); } ?> 
						</div>
						<?php if($header_make_donation) { ?>
						<div class="header-right-btns">
							<a class="get-quote" href="<?php echo esc_url($header_donation_url); ?>"><i class="far fa-comments"></i><?php echo esc_html($header_make_donation); ?><i class="flaticon-arrow-pointing-to-right"></i></a>
						</div>
						<?php } ?>
					</nav>
				</div>
			</div><!-- Menu Wrap -->
		</header><!-- Header --> 
		
		<?php 
		/* Sticky Menu */
		if(function_exists('kriate_sticky_menu') && $header_stickyhead_switch ==  1){ echo kriate_sticky_menu(); }
		
		/* Mobile Header */
			if(function_exists('kriate_mobile_menu')){ echo kriate_mobile_menu(); }
		} 
	}/* end of function */

	/* Header Function html */
	function kriate_print_header_html($header=""){
		
		/* Get Option Value From Theme Options */
		global $kriate_options, $post;
	
		$header = isset($kriate_options['select-header-layout']) ? $kriate_options['select-header-layout'] : '';
		
		if(is_search() || is_404() || is_archive() || is_single()){ 
			
			$header = isset($kriate_options['select-header-layout']) ? $kriate_options['select-header-layout'] : '';
		
		}else{

			$header = get_post_meta( get_the_ID(), 'page_header_style', true );
		}
		
		if($header == 'header1'){
			
			kriate_header_style_1();
		
		}elseif($header == 'header2'){
		
			kriate_header_style_2();
			
		}elseif($header == 'header3'){
		
			kriate_header_style_3();
			
		}else{	

			kriate_header_style_1();
		}
		
	}
	/* Social Networking Icons */
	function kriate_social_icons_header($class=''){
		
		/* Get Option Value From Theme Options */
		global $kriate_options;
		
		$twitter_url = $kriate_options['twitter-link'];
		$facebook_url = $kriate_options['facebook-link'];
		$youtube_url = $kriate_options['youtube-link'];
		$linkedin_url = $kriate_options['linkedin-link'];
		$instagram_url = $kriate_options['instagram-link'];
	
		 if(!empty($twitter_url)){ ?>
				<a href="<?php echo esc_url($twitter_url);?>" title="<?php esc_attr__('Twitter','kriate');?>" itemprop="url" target="_blank"><i class="fab fa-twitter"></i></a>
		<?php } 
		if(!empty($facebook_url)){ ?>
				<a href="<?php echo esc_url($facebook_url);?>" title="<?php esc_attr__('Facebook','kriate');?>" itemprop="url" target="_blank"><i class="fab fa-facebook-f"></i></a>
		<?php } 
		if(!empty($youtube_url)){ ?>
			<a href="<?php echo esc_url($youtube_url);?>" title="<?php esc_attr__('Youtube','kriate');?>" itemprop="url" target="_blank"><i class="fab fa-youtube"></i></a>
		<?php } 
		if(!empty($linkedin_url)){ ?>	
				<a href="<?php echo esc_url($linkedin_url);?>" title="<?php esc_attr__('LinkedIn','kriate');?>" itemprop="url" target="_blank"><i class="fab fa-linkedin-in"></i></a>
		<?php }
		if(!empty($instagram_url)){ ?>
				<a href="<?php echo esc_url($instagram_url);?>" title="<?php esc_attr__('Instagram','kriate');?>" itemprop="url" target="_blank"><i class="fab fa-instagram"></i></a>
		<?php }
	} 
	
	/* Desktop Menu */
	function kriate_desktop_menu(){
		wp_nav_menu( array(
				'menu'              => 'header-menu',
				'theme_location'    => 'header-menu',
				'depth'             => 10,
				'container'         => 'ul',
				'menu_class'        => 'mb-0 list-unstyled d-inline-flex',
			)
		);				
	}
	
	/* Top Bar Menu */
	function kriate_topbar_menu(){
		wp_nav_menu( array(
				'menu'              => 'topbar-menu',
				'theme_location'    => 'topbar-menu',
				'depth'             => 10,
				'container'         => 'ul',
				'menu_class'        => 'topbar-links mb-0 list-unstyled d-inline-flex',
			)
		);				
	}
	
	/* Sticky Menu */
	function kriate_sticky_menu(){ ?>
	
		<div class="sticky-menu">
			<div class="container">
				<div class="sticky-menu-inner d-flex flex-wrap align-items-center justify-content-between w-100">
					<div class="logo"><a href="<?php echo esc_url(home_url('/')); ?>" title="<?php esc_attr__('Home','kriate'); ?>"><?php echo kriate_get_logo_sticky_image(); ?></h1></a></div><!-- Logo -->
					<nav class="d-inline-flex justify-content-between align-items-center">
						<div class="header-left">
							<?php echo kriate_desktop_menu(); ?>
						</div>
					</nav>
				</div>
			</div>
		</div><!-- Sticky Menu -->
	
	<?php
	}
	
	/* Mobile Menu */
	function kriate_mobile_menu(){
	
		/* Get Option Value From Theme Options */
		global $kriate_options;
		
		/*1. Top Bar Section */
		$header_topbar_switch = isset($kriate_options['header_topbar_switch']) ? $kriate_options['header_topbar_switch'] : '';
		/*2. Header Social */
		$header_social_switch = isset($kriate_options['header_social_switch']) ? $kriate_options['header_social_switch'] : '';

		/*4. Header Meta */
		$header_phone_number = isset($kriate_options['phone_number']) ? $kriate_options['phone_number'] : '';
		
		$header_email_id = isset($kriate_options['email_id']) ? $kriate_options['email_id'] : '';		?>
		
		<div class="rspn-hdr">
			<div class="rspn-mdbr">
				<div class="rspn-scil">
					<?php echo kriate_social_icons_header(); ?>
				</div>
				<form class="rspn-srch">
					<input type="text" placeholder="<?php esc_html_e('Enter Your Keyword','kriate');?>">
					<button type="submit"><i class="fa fa-search"></i></button>
				</form>
			</div>
			<div class="lg-mn">
				<div class="logo"><a href="<?php echo esc_url(home_url('/')); ?>" title="<?php echo esc_attr__('Home','kriate'); ?>"><?php echo kriate_get_logo_image_dark(); ?></a></div>
				<?php if($header_email_id || $header_phone_number){ ?>
				<div class="rspn-cnt">
					<span><i class="thm-clr far fa-envelope-open"></i><a href="mailto:<?php echo is_email($header_email_id);?>"><?php echo is_email($header_email_id);?></a></span>
					<span><i class="thm-clr fas fa-map-marker-alt"></i><?php echo esc_html($header_phone_number);?></span>
				</div>
				<?php } ?>
				<span class="rspn-mnu-btn"><i class="fa fa-list-ul"></i></span>
			</div>
			<div class="rsnp-mnu">
				<span class="rspn-mnu-cls"><i class="fa fa-times"></i></span>
				<div class="rsnp-mnu">
					<span class="rspn-mnu-cls"><i class="fa fa-times"></i></span>
					<?php
						wp_nav_menu( array(
								'menu'              => 'header-menu',
								'theme_location'    => 'header-menu',
								'depth'             => 10,
								'container'         => '',
								'menu_class'        => '',
							)
						);	
					?>
				</div><!-- Responsive Menu -->
			</div><!-- Responsive Menu -->
		</div><!-- Responsive Header -->
			
	<?php }
	
	/* Function For Logo */
	function kriate_get_logo_image($logo_url =''){ 
	
		/* Get Option Value From Theme Options */
		global $kriate_options;
		
		$logo_image = isset($kriate_options['logo_image']['url']) ? $kriate_options['logo_image']['url'] : '';
		$logo_width = isset($kriate_options['logo_width']) ? $kriate_options['logo_width'] : '150';
		$logo_height = isset($kriate_options['logo_height']) ? $kriate_options['logo_height'] : '50';  ?>

		<img class="img-fluid" width="<?php echo esc_attr($logo_width);?>" height="<?php echo esc_attr($logo_height);?>" src="<?php if(esc_url(!empty($logo_image))){ echo esc_url($logo_image);}else{echo esc_url(get_template_directory_uri().'/assets/images/logo.png');}?>" alt="<?php echo esc_attr(bloginfo( 'name' ));?>" itemprop="image">
	<?php
	} /* end of function */
	
	/* Function For Logo */
	function kriate_get_logo_image_light($logo_url =''){ 
	
		/* Get Option Value From Theme Options */
		global $kriate_options;
		
		$logo_image = isset($kriate_options['logo_image_light']['url']) ? $kriate_options['logo_image_light']['url'] : '';
		$logo_width = isset($kriate_options['logo_width']) ? $kriate_options['logo_width'] : '150';
		$logo_height = isset($kriate_options['logo_height']) ? $kriate_options['logo_height'] : '50';  ?>

		<img class="img-fluid" width = "<?php echo esc_attr($logo_width);?>" height = "<?php echo esc_attr($logo_height);?>" src="<?php if(esc_url(!empty($logo_image))){ echo esc_url($logo_image);}else{echo esc_url(get_template_directory_uri().'/assets/images/logo2.png');}?>" alt="<?php echo esc_attr(bloginfo( 'name' ));?>" itemprop="image">
	<?php
	} /* end of function */
	
	/* Function For Logo */
	function kriate_get_logo_image_dark($logo_url =''){ 
	
		/* Get Option Value From Theme Options */
		global $kriate_options;
		
		$logo_image = isset($kriate_options['logo_image_dark']['url']) ? $kriate_options['logo_image_dark']['url'] : '';
		$logo_width = isset($kriate_options['logo_width']) ? $kriate_options['logo_width'] : '150';
		$logo_height = isset($kriate_options['logo_height']) ? $kriate_options['logo_height'] : '50';  ?>

		<img class="img-fluid" width = "<?php echo esc_attr($logo_width);?>" height = "<?php echo esc_attr($logo_height);?>" src="<?php if(esc_url(!empty($logo_image))){ echo esc_url($logo_image);}else{echo esc_url(get_template_directory_uri().'/assets/images/logo3.png');}?>" alt="<?php echo esc_attr(bloginfo( 'name' ));?>" itemprop="image">
	<?php
	} /* end of function */
	
	
	/* Function For Logo */
	function kriate_get_logo_sticky_image($logo_url =''){ 
	
		/* Get Option Value From Theme Options */
		global $kriate_options;
		
		$logo_image = isset($kriate_options['logo_image_sticky']['url']) ? $kriate_options['logo_image_sticky']['url'] : '';
		$logo_width = isset($kriate_options['logo_width']) ? $kriate_options['logo_width'] : '150';
		$logo_height = isset($kriate_options['logo_height']) ? $kriate_options['logo_height'] : '50';  ?>

		<img class="img-fluid" width = "<?php echo esc_attr($logo_width);?>" height = "<?php echo esc_attr($logo_height);?>" src="<?php if(esc_url(!empty($logo_image))){ echo esc_url($logo_image);}else{echo esc_url(get_template_directory_uri().'/assets/images/logo-sticky.png');}?>" alt="<?php echo esc_attr(bloginfo( 'name' ));?>" itemprop="image">
	<?php
	} /* end of function */

	/* Social Networking Icons */
	function kriate_social_icons_header_style2($class=''){
		
		/* Get Option Value From Theme Options */
		global $kriate_options;
		
		$twitter_url = $kriate_options['twitter-link'];
		$facebook_url = $kriate_options['facebook-link'];
		$google_plus_url = $kriate_options['google-plus-link'];
		$linkedin_url = $kriate_options['linkedin-link'];
		$vimeo_url = $kriate_options['vimeo-link'];
		$youtube_url = $kriate_options['youtube-link']; ?>	

		<div class="social-btns1">
			<?php
			/* Twitter URL */
			if(!empty($twitter_url)){ ?>
				<a href="<?php echo esc_url($twitter_url);?>" title="<?php esc_attr__('Twitter','kriate');?>" itemprop="url" data-toggle="tooltip" data-placement="bottom" target="_blank"><i class="fa fa-twitter"></i></a>
			<?php }
			
			/* Facebook URL */
			if(!empty($facebook_url)){ ?>
				<a href="<?php echo esc_url($facebook_url);?>" title="<?php esc_attr__('Facebook','kriate');?>" itemprop="url" data-toggle="tooltip" data-placement="bottom" target="_blank"><i class="fa fa-facebook"></i></a>
			<?php } 
			
			/* Google Plus */			
			if(!empty($google_plus_url)){ ?>
				<a href="<?php echo esc_url($google_plus_url);?>" title="<?php esc_attr__('Google Plus','kriate');?>" itemprop="url" data-toggle="tooltip" data-placement="bottom" target="_blank"><i class="fa fa-google-plus"></i></a>
			<?php } 
			
			/* LinkedIn URL */
			if(!empty($linkedin_url)){ ?>
				<a href="<?php echo esc_url($linkedin_url);?>" title="<?php esc_attr__('Linkedin','kriate');?>" itemprop="url" data-toggle="tooltip" data-placement="bottom" target="_blank"><i class="fa fa-linkedin"></i></a>
			<?php } 
			
			/* Vimeo URL */
			if(!empty($vimeo_url)){ ?>
				<a href="<?php echo esc_url($vimeo_url);?>" title="<?php esc_attr__('Vimeo','kriate');?>" itemprop="url" data-toggle="tooltip" data-placement="bottom" target="_blank"><i class="fa fa-instagram"></i></a>
			<?php } 
			
			/* Youtube URL */
			if(!empty($youtube_url)){ ?>
				<a href="<?php echo esc_url($youtube_url);?>" title="<?php esc_attr__('Youtube Play','kriate');?>" itemprop="url" data-toggle="tooltip" data-placement="bottom" target="_blank"><i class="fa fa-youtube-play"></i></a>
			<?php } 
			?>
		</div>
		<?php
	}
?>