<?php
/**
 * ronb functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package ronb
 */

if (!defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.0.0');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function ronb_setup()
{
	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * If you're building a theme based on ronb, use a find and replace
	 * to change 'ronb' to the name of your theme in all the template files.
	 */
	load_theme_textdomain('ronb', get_template_directory() . '/languages');

	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');

	/*
	 * Let WordPress manage the document title.
	 * By adding theme support, we declare that this theme does not use a
	 * hard-coded <title> tag in the document head, and expect WordPress to
	 * provide it for us.
	 */
	add_theme_support('title-tag');

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support('post-thumbnails');

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'top-menu' => esc_html__('Top Menu', 'ronb'),
			'secondary-menu' => esc_html__('Secondary Menu', 'ronb'),
			'mobile-menu' => esc_html__('Mobile Menu', 'ronb'),

			'footer-menu' => esc_html__('footer Menu', 'ronb'),
		)
	);

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'ronb_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support('customize-selective-refresh-widgets');

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height' => 250,
			'width' => 250,
			'flex-width' => true,
			'flex-height' => true,
		)
	);
}
add_action('after_setup_theme', 'ronb_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function ronb_content_width()
{
	$GLOBALS['content_width'] = apply_filters('ronb_content_width', 640);
}
add_action('after_setup_theme', 'ronb_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function ronb_widgets_init()
{
	register_sidebar(
		array(
			'name' => esc_html__('Sidebar', 'ronb'),
			'id' => 'sidebar-1',
			'description' => esc_html__('Add widgets here.', 'ronb'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget' => '</section>',
			'before_title' => '<h2 class="widget-title">',
			'after_title' => '</h2>',
		)
	);
}
add_action('widgets_init', 'ronb_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function ronb_scripts()
{
	wp_enqueue_style('ronb-style', get_stylesheet_uri(), array(), _S_VERSION);
	wp_style_add_data('ronb-style', 'rtl', 'replace');



	wp_enqueue_style('jquery_ui', get_template_directory_uri() . '/assets/css/jquery-ui.css', array(), time(), 'all');
	wp_enqueue_style('bootstrap_min', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), time(), 'all');
	wp_enqueue_style('line_awesome_mini', get_template_directory_uri() . '/assets/css/line-awesome.min.css', array(), time(), 'all');
	wp_enqueue_style('flaticon', get_template_directory_uri() . '/assets/css/flaticon.css', array(), time(), 'all');
	wp_enqueue_style('animate', get_template_directory_uri() . '/assets/css/animate.css', array(), time(), 'all');
	wp_enqueue_style('metisMenu_min', get_template_directory_uri() . '/assets/css/metisMenu.min.css', array(), time(), 'all');
	wp_enqueue_style('lightslider_min', get_template_directory_uri() . '/assets/css/lightslider.min.css', array(), time(), 'all');

	wp_enqueue_style('owl_carousel_min', get_template_directory_uri() . '/assets/css/owl.carousel.min.css', array(), time(), 'all');


	wp_enqueue_style('owl_theme_default_min', get_template_directory_uri() . '/assets/css/owl.theme.default.min.css', array(), time(), 'all');


	wp_enqueue_style('aos', get_template_directory_uri() . '/assets/css/aos.css', array(), time(), 'all');

	wp_enqueue_style('style', get_template_directory_uri() . '/assets/css/style.css', array(), time(), 'all');

	wp_enqueue_style('responsive', get_template_directory_uri() . '/assets/css/responsive.css', array(), time(), 'all');




	wp_enqueue_script('jquery-min', get_template_directory_uri() . '/assets/js/jquery.min.js', array(), _S_VERSION, true);
	wp_enqueue_script('jquery-ui', get_template_directory_uri() . '/assets/js/jquery-ui.js', array(), _S_VERSION, true);
	wp_enqueue_script('popper-min', get_template_directory_uri() . '/assets/js/popper.min.js', array(), _S_VERSION, true);
	wp_enqueue_script('bootstrap-bundle-min', get_template_directory_uri() . '/assets/js/bootstrap.bundle.min.js', array(), _S_VERSION, true);
	wp_enqueue_script('owl-carousel-min', get_template_directory_uri() . '/assets/js/owl.carousel.min.js', array(), _S_VERSION, true);
	wp_enqueue_script('aos', get_template_directory_uri() . '/assets/js/aos.js', array(), _S_VERSION, true);
	wp_enqueue_script('metisMenu-min', get_template_directory_uri() . '/assets/js/metisMenu.min.js', array(), _S_VERSION, true);
	wp_enqueue_script('lightslider-min', get_template_directory_uri() . '/assets/js/lightslider.min.js', array(), _S_VERSION, true);
	wp_enqueue_script('lightgallery-all-min', get_template_directory_uri() . '/assets/js/lightgallery-all.min.js', array(), _S_VERSION, true);
	wp_enqueue_script('custom', get_template_directory_uri() . '/assets/js/custom.js', array(), _S_VERSION, true);





	wp_enqueue_script('ronb-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true);

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'ronb_scripts');

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require get_template_directory() . '/inc/jetpack.php';
}

function add_li_class($classes, $item, $args)
{

	$classes[] = 'nav-item';

	// Add dropdown class if menu has children
	if (in_array('menu-item-has-children', $classes)) {
		$classes[] = 'dropdown';
	}

	return $classes;
}
add_filter('nav_menu_css_class', 'add_li_class', 10, 3);
function add_anchor_class($atts, $item, $args)
{

	// Dropdown menu parent
	if (in_array('menu-item-has-children', $item->classes)) {

		$atts['class'] = 'nav-link dropdown-toggle';
		$atts['data-toggle'] = 'dropdown';
		$atts['aria-haspopup'] = 'true';
		$atts['aria-expanded'] = 'false';

	} else {

		$atts['class'] = 'nav-link';
	}

	return $atts;
}
add_filter('nav_menu_link_attributes', 'add_anchor_class', 10, 3);

function add_menu_link_class($atts, $item, $args)
{

	if ($args->theme_location == 'mobile-menu') {

		if (in_array('menu-item-has-children', $item->classes)) {
			$atts['class'] = 'has-arrow';
		}
	}

	return $atts;
}
add_filter('nav_menu_link_attributes', 'add_menu_link_class', 10, 3);



function nepali_date()
{

	// English to Nepali numbers
	$eng_number = array(0, 1, 2, 3, 4, 5, 6, 7, 8, 9);
	$nep_number = array('०', '१', '२', '३', '४', '५', '६', '७', '८', '९');

	// Nepali months
	$months = array(
		1 => 'बैशाख',
		2 => 'जेठ',
		3 => 'असार',
		4 => 'साउन',
		5 => 'भदौ',
		6 => 'असोज',
		7 => 'कार्तिक',
		8 => 'मंसिर',
		9 => 'पुष',
		10 => 'माघ',
		11 => 'फाल्गुण',
		12 => 'चैत'
	);

	// Nepali weekdays
	$days = array(
		'Sunday' => 'आइतबार',
		'Monday' => 'सोमबार',
		'Tuesday' => 'मंगलबार',
		'Wednesday' => 'बुधबार',
		'Thursday' => 'बिहिबार',
		'Friday' => 'शुक्रबार',
		'Saturday' => 'शनिबार'
	);

	// Current English date
	$day = date('d');
	$month = date('n');
	$year = date('Y');
	$week = date('l');

	// Simple AD to BS year conversion
	$bs_year = $year + 57;

	// Convert numbers to Nepali
	$day = str_replace($eng_number, $nep_number, $day);
	$bs_year = str_replace($eng_number, $nep_number, $bs_year);

	// Final Nepali date
	return $day . ' ' . $months[$month] . ' ' . $bs_year . ', ' . $days[$week];
}


 

function ronb_content_filter($content) {

    if (is_single()) {

        $extra_text = '<p style="color:blue;">
        Thank you for reading this article.
        </p>';

        $content .= $extra_text;
    }

    return $content;
}

add_filter('the_content', 'ronb_content_filter');



