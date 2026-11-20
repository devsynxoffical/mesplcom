<?php
namespace WPC;

// use Elementor\Plugin; ?????

class Widget_Loader{

  private static $_instance = null;

  public static function instance()
  {
    if (is_null(self::$_instance)) {
      self::$_instance = new self();
    }
    return self::$_instance;
  }


  private function include_widgets_files(){
	  
	require_once(__DIR__ . '/widgets_classes/main_slider.php'); /* File Name */
	require_once(__DIR__ . '/widgets_classes/about_us.php'); /* File Name */
	require_once(__DIR__ . '/widgets_classes/services_grid.php'); /* File Name */
	require_once(__DIR__ . '/widgets_classes/cta.php'); /* File Name */
	require_once(__DIR__ . '/widgets_classes/cta-simple.php'); /* File Name */
	require_once(__DIR__ . '/widgets_classes/partners.php'); /* File Name */
	require_once(__DIR__ . '/widgets_classes/footer-cta.php'); /* File Name */
	require_once(__DIR__ . '/widgets_classes/projects_grid.php'); /* File Name */
	require_once(__DIR__ . '/widgets_classes/hot_deal.php'); /* File Name */
	require_once(__DIR__ . '/widgets_classes/testimonials_slider.php'); /* File Name */
	require_once(__DIR__ . '/widgets_classes/faqs.php'); /* File Name */
	require_once(__DIR__ . '/widgets_classes/blog_grid.php'); /* File Name */
	require_once(__DIR__ . '/widgets_classes/facts_count.php'); /* File Name */
	require_once(__DIR__ . '/widgets_classes/projects_slider.php'); /* File Name */
	require_once(__DIR__ . '/widgets_classes/info_boxes.php'); /* File Name */
	require_once(__DIR__ . '/widgets_classes/contact_form_map.php'); /* File Name */
	require_once(__DIR__ . '/widgets_classes/team-members.php'); /* File Name */
	require_once(__DIR__ . '/widgets_classes/products_list.php'); /* File Name */

  }

  public function register_widgets(){

    $this->include_widgets_files();

	\Elementor\Plugin::instance()->widgets_manager->register_widget_type(new Widgets\MainSlider()); /* Class Name*/
	\Elementor\Plugin::instance()->widgets_manager->register_widget_type(new Widgets\AboutUsIntro()); /* Class Name*/
	\Elementor\Plugin::instance()->widgets_manager->register_widget_type(new Widgets\ServicesGrid()); /* Class Name*/
	\Elementor\Plugin::instance()->widgets_manager->register_widget_type(new Widgets\CTA()); /* Class Name*/
	\Elementor\Plugin::instance()->widgets_manager->register_widget_type(new Widgets\CTASimple()); /* Class Name*/
	\Elementor\Plugin::instance()->widgets_manager->register_widget_type(new Widgets\Partners()); /* Class Name*/
	\Elementor\Plugin::instance()->widgets_manager->register_widget_type(new Widgets\FooterCTA()); /* Class Name*/
	\Elementor\Plugin::instance()->widgets_manager->register_widget_type(new Widgets\ProjectsGrid()); /* Class Name*/
	\Elementor\Plugin::instance()->widgets_manager->register_widget_type(new Widgets\HotDeal()); /* Class Name*/
	\Elementor\Plugin::instance()->widgets_manager->register_widget_type(new Widgets\TestimonialSlider()); /* Class Name*/
	\Elementor\Plugin::instance()->widgets_manager->register_widget_type(new Widgets\FAQsBlock()); /* Class Name*/
	\Elementor\Plugin::instance()->widgets_manager->register_widget_type(new Widgets\BlogGrid()); /* Class Name*/
	\Elementor\Plugin::instance()->widgets_manager->register_widget_type(new Widgets\FactsCount()); /* Class Name*/
	\Elementor\Plugin::instance()->widgets_manager->register_widget_type(new Widgets\ProjectsSlider()); /* Class Name*/
	\Elementor\Plugin::instance()->widgets_manager->register_widget_type(new Widgets\ContactFormMap()); /* Class Name*/
	\Elementor\Plugin::instance()->widgets_manager->register_widget_type(new Widgets\InfoBoxes()); /* Class Name*/
	\Elementor\Plugin::instance()->widgets_manager->register_widget_type(new Widgets\TeamMembers()); /* Class Name*/
	\Elementor\Plugin::instance()->widgets_manager->register_widget_type(new Widgets\ProductsList()); /* Class Name*/

  }

  public function __construct(){
    add_action('elementor/widgets/widgets_registered', [$this, 'register_widgets'], 99);
  }
}

// Instantiate Plugin Class
Widget_Loader::instance();
