<?php
/**
 * @package	   TGM-Plugin-Activation
 * @subpackage Example
 * @version	   2.6.1
 * @author	   Thomas Griffin <thomas@thomasgriffinmedia.com>
 * @link       https://github.com/thomasgriffin/TGM-Plugin-Activation
 */

/* Include TGM class */
require_once get_template_directory() . '/includes/tgm/class-tgm-plugin-activation.php';


add_action( 'tgmpa_register', 'kriate_register_required_plugins' );

/* Include Your Plugins */
function kriate_register_required_plugins() {

	/**
	 * Array of plugin arrays. Required keys are name and slug.
	 * If the source is NOT from the .org repo, then source is also required.
	 */
	 
	$plugins = array(

		/* Theme Options Panel */
		array(
            'name'      => esc_html__('Redux Framework','kriate'),
            'slug'      => esc_html__('redux-framework','kriate'),
            'required'  => true,
			'force_activation' => false,
        ),
		
		/* Contact Form 7 */
		array(
            'name'      => esc_html__('Contact Form 7', 'kriate'),
            'slug'      => esc_html__('contact-form-7','kriate'),
            'required'  => false,
        ),
		
		/* Elementor */
		array(
            'name'      => esc_html__('Elementor', 'kriate'),
            'slug'      => esc_html__('elementor','kriate'),
            'required'  => false,
        ),
		
		/* One Click Demo Import */
		array(
            'name'      => esc_html__('One Click Demo Import', 'kriate'),
            'slug'      => esc_html__('one-click-demo-import','kriate'),
            'required'  => false,
        ),
		
		/* Woocommerce */
		array(
            'name'      => esc_html__('Woocommerce', 'kriate'),
            'slug'      => esc_html__('woocommerce','kriate'),
            'required'  => false,
        ),

		/*  Theme Nucleus */
		array(
			'name'     				=> esc_html__('Ingeniofy','kriate'),
			'slug'     				=> esc_html__('ingeniofy','kriate'),
			'source'   				=> get_template_directory() . '/framework/extensions/plugins/ingeniofy.zip',
			'required' 				=> true,
			'version' 				=> '',
			'force_activation' 		=> false,
			'force_deactivation' 	=> false,
			'external_url' 			=> '',
		),
	);
	
	/* Change this to your theme text domain, used for internationalising strings */
	$theme_text_domain = 'kriate';

	$config = array(
		'domain'       		=> 'kriate',         	/*  Text domain - likely want to be the same as your theme. */
		'default_path' 		=> '',                         	/* Default absolute path to pre-packaged plugins */
		'menu'         		=> 'install-required-plugins', 	/* Menu slug */
		'has_notices'      	=> true,                       	/* Show admin notices or not */
		'is_automatic'    	=> false,					   	/* Automatically activate plugins after installation or not */
		'message' 			=> '',							/* Message to output right before the plugins table */
		'strings'      		=> array(
			'page_title'                       			=> esc_html__( 'Install Required Plugins', 'kriate' ),
			'menu_title'                       			=> esc_html__( 'Install Plugins', 'kriate' ),
			'installing'                       			=> esc_html__( 'Installing Plugin: %s', 'kriate' ), // %1$s = plugin name
			'oops'                             			=> esc_html__( 'Something went wrong with the plugin API.', 'kriate' ),
			'notice_can_install_required'     			=> _n_noop( esc_html__('This theme requires the following plugin: %1$s.', 'kriate'), esc_html__('This theme requires the following plugins: %1$s.', 'kriate' )), /* %1$s = plugin name(s) */
			'notice_can_install_recommended'			=> _n_noop( esc_html__('This theme recommends the following plugin: %1$s.', 'kriate'), esc_html__('This theme recommends the following plugins: %1$s.', 'kriate' )), /* %1$s = plugin name(s) */
			'notice_cannot_install'  					=> _n_noop( esc_html__('Sorry, but you do not have the correct permissions to install the %s plugin. Contact the administrator of this site for help on getting the plugin installed.', 'kriate'), esc_html__('Sorry, but you do not have the correct permissions to install the %s plugins. Contact the administrator of this site for help on getting the plugins installed.', 'kriate' )), /* %1$s = plugin name(s) */
			'notice_can_activate_required'    			=> _n_noop( esc_html__('The following required plugin is currently inactive: %1$s.', 'kriate'), esc_html__('The following required plugins are currently inactive: %1$s.', 'kriate' )), /* %1$s = plugin name(s) */
			'notice_can_activate_recommended'			=> _n_noop( esc_html__('The following recommended plugin is currently inactive: %1$s.', 'kriate'), esc_html__('The following recommended plugins are currently inactive: %1$s.', 'kriate' )), /* %1$s = plugin name(s) */
			'notice_cannot_activate' 					=> _n_noop( esc_html__('Sorry, but you do not have the correct permissions to activate the %s plugin. Contact the administrator of this site for help on getting the plugin activated.', 'kriate'), esc_html__('Sorry, but you do not have the correct permissions to activate the %s plugins. Contact the administrator of this site for help on getting the plugins activated.', 'kriate' )), /* %1$s = plugin name(s) */
			'notice_ask_to_update' 						=> _n_noop( esc_html__('The following plugin needs to be updated to its latest version to ensure maximum compatibility with this theme: %1$s.', 'kriate'), esc_html__('The following plugins need to be updated to their latest version to ensure maximum compatibility with this theme: %1$s.', 'kriate' )), /* %1$s = plugin name(s) */
			'notice_cannot_update' 						=> _n_noop( esc_html__('Sorry, but you do not have the correct permissions to update the %s plugin. Contact the administrator of this site for help on getting the plugin updated.', 'kriate'), esc_html__('Sorry, but you do not have the correct permissions to update the %s plugins. Contact the administrator of this site for help on getting the plugins updated.', 'kriate' )), /* %1$s = plugin name(s) */
			'install_link' 					  			=> _n_noop( esc_html__('Begin installing plugin', 'kriate'), esc_html__('Begin installing plugins', 'kriate' )),
			'activate_link' 				  			=> _n_noop( esc_html__('Activate installed plugin', 'kriate'), esc_html__('Activate installed plugins', 'kriate' )),
			'return'                           			=> esc_html__( 'Return to Required Plugins Installer', 'kriate' ),
			'plugin_activated'                 			=> esc_html__( 'Plugin activated successfully.', 'kriate' ),
			'complete' 									=> esc_html__( 'All plugins installed and activated successfully. %s', 'kriate' ), /* %1$s = dashboard link */
			'nag_type'									=> 'updated' /* Determines admin notice type - can only be 'updated' or 'error' */
		)
	);

	tgmpa( $plugins, $config );
}