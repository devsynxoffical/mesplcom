<?php 
/*	
*	Pagination File
*	---------------------------------------------------------------------
*	This file return the Breadcrumbs to the selected post_type
*	---------------------------------------------------------------------
*/

	function kriate_breadcrumbs() {	
	 
	  $showOnHome = 1;
	  $delimiter = ''; 								/* delimiter between crumbs */
	  $home = esc_html__('Home','kriate'); 	/* text for the 'Home' link */
	  $showCurrent = 1; 							/* 1 - show current post/page title in breadcrumbs, 0 - don't show */
	  $before = '<li class="breadcrumb-item active">'; 			/* tag before the current crumb */
	  $after = '</li>'; 							/* tag after the current crumb */

	  global $post;
	  
	  $homeLink = esc_url(home_url('/'));
	 
	  if (is_home() || is_front_page()) {		  
		if ($showOnHome == 1) echo '<ol class="breadcrumb brd-rd30"><li class="breadcrumb-item"><a href="' . esc_url($homeLink) . '">'.esc_attr($home).'</a></li></ol>';
	 
	  } else {
		
		echo '<ol class="breadcrumb brd-rd30"><li class="breadcrumb-item"><a href="' . esc_url($homeLink) . '">'.esc_attr($home).'</a> ' . esc_attr($delimiter) . '</li> ';
	 
		if ( is_category() ) {
		  $thisCat = get_category(get_query_var('cat'), false);
		  if ($thisCat->parent != 0) echo get_category_parents($thisCat->parent, TRUE, ' ' . esc_attr($delimiter) . ' ');
		  echo html_entity_decode($before) . esc_html__('Posted In Category: ', 'kriate') . single_cat_title('', false) . '' . $after;
	 
		} elseif ( is_search() ) {
		  echo html_entity_decode($before) . esc_html__('Search Results For: ', 'kriate') . get_search_query() . '' . $after;
	 
		} elseif ( is_day() ) {
		  echo '<li class="breadcrumb-item"><a href="' . get_year_link(get_the_time('Y')) . '">' . get_the_time('Y') . '</a> ' . esc_attr($delimiter) . '</li> ';
		  echo '<li class="breadcrumb-item"><a href="' . get_month_link(get_the_time('Y'),get_the_time('m')) . '">' . get_the_time('F') . '</a> ' . esc_attr($delimiter) . '</li> ';
		  echo html_entity_decode($before) . get_the_time('d') . $after;
	 
		} elseif ( is_month() ) {
		  echo '<li class="breadcrumb-item"><a href="' . get_year_link(get_the_time('Y')) . '">' . get_the_time('Y') . '</a> ' . esc_attr($delimiter) . ' </li>';
		  echo html_entity_decode($before) . get_the_time('F') . $after;
	 
		} elseif ( is_year() ) {
		  echo html_entity_decode($before) . get_the_time('Y') . $after;
	 
		} elseif ( is_single() && !is_attachment() ) {
		  if ( get_post_type() != 'post' ) {
			$post_type = get_post_type_object(get_post_type());
			$cat = array();
			
			if($post_type->name == 'event'){
				$categories = get_the_terms( $post->ID, 'event-categories' );
				if($categories <> ''){
					foreach ( $categories as $category ) {
						$cat[] = $category;
					}
				}
				if(isset($cat[0])){$cat = $cat[0];}
				
				if ($showCurrent == 1) echo html_entity_decode($before) . esc_attr(get_the_title()) . $after;	
			}else if($post_type->name == 'testimonial'){
				$categories = get_the_terms( $post->ID, 'testimonial-category' );
				if($categories <> ''){
					foreach ( $categories as $category ) {
						$cat[] = $category;
					}
				}
				if(isset($cat[0])){$cat = $cat[0];}
				if(!is_object($cat) ){
					echo '<li class="breadcrumb-item"><a href="'.get_term_link($cat->term_id,'testimonial-category').'">'.esc_attr($cat->name).'</a></li>';
				}
				if ($showCurrent == 1) echo html_entity_decode($before) . esc_attr(get_the_title()) . $after;	
			}else if($post_type->name == 'services'){
				$categories = get_the_terms( $post->ID, 'services-cat' );
				if($categories <> ''){
					foreach ( $categories as $category ) {
						$cat[] = $category;
					}
				}
				if(isset($cat[0])){$cat = $cat[0];}
				if(!is_object($cat) ){
					echo '<li class="breadcrumb-item"><a href="'.get_term_link($cat->term_id,'services-cat').'">'.esc_attr($cat->name).'</a></li>';
				}
				if ($showCurrent == 1) echo html_entity_decode($before) . esc_attr(get_the_title()) . $after;	
			}else if($post_type->name == 'projects'){
				$categories = get_the_terms( $post->ID, 'projects-category' );
				if($categories <> ''){
					foreach ( $categories as $category ) {
						$cat[] = $category;
					}
				}
				if(isset($cat[0])){$cat = $cat[0];}
				if(!is_object($cat) ){
					echo '<li class="breadcrumb-item"><a href="'.get_term_link($cat->term_id,'projects-category').'">'.esc_attr($cat->name).'</a></li>';
				}
				if ($showCurrent == 1) echo html_entity_decode($before) . esc_attr(get_the_title()) . $after;	
			}else{
				global $wp_query,$post;
				
				$post_type = get_post_type_object(get_post_type());
				$slug = $post_type->rewrite;
				echo '<li class="breadcrumb-item"><a href="' . esc_url($homeLink) . '/' . $slug['slug'] . '/">' . esc_attr($post_type->labels->name) . '</a>';
				if ($showCurrent == 1) echo ' ' . esc_attr($delimiter) . ' </li>' . html_entity_decode($before) . esc_attr(get_the_title()) . $after;
			}
		  }else{
			$cat = get_the_category(); 
			
			$cat = $cat[0];
			$cats = get_category_parents($cat, TRUE, ' ' . esc_attr($delimiter) . ' ');
			if ($showCurrent == 0) $cats = preg_replace("#^(.+)\s$delimiter\s$#", "$1", $cats);
			echo '<li class="breadcrumb-item">'.$cats.'</li>';
			if ($showCurrent == 1) echo html_entity_decode($before) .wp_trim_words( get_the_title(), 4, '...' ) . $after;
		  }
	 
		}elseif ( !is_single() && !is_page() && get_post_type() != 'post' && !is_404() ) {
			if(class_exists('WooCommerce') && is_shop()){
				echo html_entity_decode($before) . esc_html__('Our Products', 'kriate') . $after;
			}else{
				echo html_entity_decode($before) . esc_html__('Posted In Category: ', 'kriate') . single_cat_title('', false) . '' . $after;
			}
		  
		} elseif ( is_attachment() ) {
		  $parent = get_post($post->post_parent);
		  
		  echo '<li class="breadcrumb-item"><a href="' . esc_url(get_permalink($parent)) . '">' . esc_attr($parent->post_title) . '</a>';
		  if ($showCurrent == 1) echo ' ' . esc_attr($delimiter) . ' </li>' . html_entity_decode($before) . esc_attr(get_the_title()) . $after;
	 
		} elseif ( is_page() && !$post->post_parent ) {
		  if ($showCurrent == 1) echo html_entity_decode($before) . esc_attr(get_the_title()) . $after;
	 
		} elseif ( is_page() && $post->post_parent ) {
		  $parent_id  = $post->post_parent;
		  $breadcrumbs = array();
		  while ($parent_id) {
			$page = get_page($parent_id);
			$breadcrumbs[] = '<li class="breadcrumb-item"><a href="' . esc_url(get_permalink($page->ID)) . '">' . esc_attr(get_the_title($page->ID)) . '</a></li>';
			$parent_id  = $page->post_parent;
		  }
		  $breadcrumbs = array_reverse($breadcrumbs);
		  for ($i = 0; $i < count($breadcrumbs); $i++) {
			echo html_entity_decode($breadcrumbs[$i]);
			if ($i != count($breadcrumbs)-1) echo ' ' . esc_attr($delimiter) . ' ';
		  }
		  if ($showCurrent == 1) echo ' ' . esc_attr($delimiter) . ' ' . html_entity_decode($before) . esc_attr(get_the_title()) . $after;
	 
		} elseif ( is_tag() ) {
		  echo html_entity_decode($before) . esc_html__('Posts tagged: ','kriate').'"' . single_tag_title('', false) . '"' . $after;
	 
		} elseif ( is_author() ) {
		   global $author;
		  $userdata = get_userdata($author);
		  echo html_entity_decode($before) . esc_html__('Posted by: ','kriate') . $userdata->display_name . $after;
	 
		} elseif ( is_404() ) {
		  echo html_entity_decode($before) . esc_html__('Error 404','kriate') . $after;
		}
	 
		if ( get_query_var('paged') ) {
		  if ( is_category() || is_day() || is_month() || is_year() || is_search() || is_tag() || is_author() ) echo ' (';
		  if ( is_category() || is_day() || is_month() || is_year() || is_search() || is_tag() || is_author() ) echo ')';
		}
	 
		echo '</ol>';
	 
	  }
	}
?>