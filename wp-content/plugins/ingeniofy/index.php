<?php
/*
Plugin Name: Ingeniofy
Description: Base File for Custom Post type and for Meta Boxes.
Version: 1.0.1
Author: InGenio
*/

include('cmb2/init.php'); /* Meta Boxes */
include('BFI_Thumb.php');
include('salat-times/salat-times.php');
include_once('elementor-widgets/file-select-control-for-elementor/file-select-control-elementor.php'); /* including elementor upload field */


/* Theme Dependent Core Functions */
include_once('reactor/theme-dependent.php');		/* Theme Dependent Functions */	

include('elementor-widgets/widgets_classes/helper/helper.php'); /* Helper File */
include('elementor-widgets/custom-elementor.php'); 	/* Custom Elementor Element */


include_once('widgets/quick_links_widget.php');		/* Theme Widgets */	
//include_once('widgets/recent_posts_widget.php');	/* Theme Widgets */
//include_once('widgets/popular_widget.php');			/* Theme Widgets */
include_once('widgets/override_categories.php');	/* Theme Widgets */
//include_once('widgets/contact_info_widget.php');	/* Theme Widgets */
include_once('widgets/about_widget.php');			/* Theme Widgets */
//include_once('widgets/latest_causes_widget.php');	/* Theme Widgets */
include_once('widgets/payment_gateway.php');		/* Theme Widgets */
include_once('widgets/follow_us_widget.php');		/* Theme Widgets */
//include_once('widgets/newsletter_widget_sidebar.php');/* Theme Widgets */
//include_once('widgets/user_counter_widget.php');	/* Theme Widgets */
include_once('widgets/bio_desc_widget.php');		/* Theme Widgets */
include_once('widgets/image_video_widget.php');		/* Theme Widgets */


/* Define admin url */
if(!defined( 'AJAX_URL' )){define('AJAX_URL', admin_url( 'admin-ajax.php' ));}

/* Custom Post type */
include_once('post-type-options/post-services/theme-services.php'); 			/* Manage Services */
include_once('post-type-options/post-team/theme-team.php'); 					/* Manage Team */
include_once('post-type-options/page-options/page-meta.php'); 					/* Manage Page Options */
include_once('post-type-options/post-options/post-meta.php'); 					/* Manage Page Options */
include_once('post-type-options/post-projects/theme-projects.php'); 			/* Manage Project Options */
include_once('post-type-options/post-testimonials/theme-testimonials.php'); 	/* Manage Testimonials Options */
?>