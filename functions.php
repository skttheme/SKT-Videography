<?php 
/**
 * SKT Videography functions and definitions
 *
 * @package SKT Videography
 */

 
/**
 * Set the content width based on the theme's design and stylesheet.
 */
if ( ! function_exists( 'skt_videography_setup' ) ) : 
/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which runs
 * before the init hook. The init hook is too late for some features, such as indicating
 * support post thumbnails.
 */
function skt_videography_setup() {
	$GLOBALS['content_width'] = apply_filters( 'skt_videography_content_width', 640 );
	load_theme_textdomain( 'skt-videography', get_template_directory() . '/languages' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support('woocommerce');
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	add_post_type_support( 'page', 'excerpt' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	add_theme_support( 'custom-logo', array(
		'height'      => 51,
		'width'       => 223,
		'flex-height' => true,
	) );	
	register_nav_menus( array(
		'primary' => esc_html__( 'Primary Menu', 'skt-videography' )			
	) );
	add_theme_support( 'custom-background', array(
		'default-color' => 'ffffff'
	) );
	add_editor_style( 'editor-style.css' );
} 
endif; // skt_videography_setup
add_action( 'after_setup_theme', 'skt_videography_setup' );
function skt_videography_widgets_init() { 	
	register_sidebar( array(
		'name'          => esc_html__( 'Sidebar', 'skt-videography' ),
		'description'   => esc_html__( 'Appears on sidebar', 'skt-videography' ),
		'id'            => 'sidebar-1',
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',		
		'before_title'  => '<h3 class="widget-title titleborder"><span>',
		'after_title'   => '</span></h3>',
		'after_widget'  => '</aside>',
	) ); 	
	
	register_sidebar( array(
		'name'          => esc_html__( 'Footer Column 1', 'skt-videography' ),
		'description'   => esc_html__( 'Appears on page footer', 'skt-videography' ),
		'id'            => 'fc-1',
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',		
		'before_title'  => '<h5>',
		'after_title'   => '</h5>',
		'after_widget'  => '</aside>',
	) );
	
	register_sidebar( array(
		'name'          => esc_html__( 'Footer Column 2', 'skt-videography' ),
		'description'   => esc_html__( 'Appears on page footer', 'skt-videography' ),
		'id'            => 'fc-2',
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',		
		'before_title'  => '<h5>',
		'after_title'   => '</h5>',
		'after_widget'  => '</aside>',
	) );
	
	register_sidebar( array(
		'name'          => esc_html__( 'Footer Column 3', 'skt-videography' ),
		'description'   => esc_html__( 'Appears on page footer', 'skt-videography' ),
		'id'            => 'fc-3',
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',		
		'before_title'  => '<h5>',
		'after_title'   => '</h5>',
		'after_widget'  => '</aside>',
	) );		
		
	register_sidebar( array(
		'name'          => esc_html__( 'Footer Column 4', 'skt-videography' ),
		'description'   => esc_html__( 'Appears on page footer', 'skt-videography' ),
		'id'            => 'fc-4',
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',		
		'before_title'  => '<h5>',
		'after_title'   => '</h5>',
		'after_widget'  => '</aside>',
	) );	
	
}
add_action( 'widgets_init', 'skt_videography_widgets_init' );
function skt_videography_font_url(){
		$font_url = '';		
		/* Translators: If there are any character that are not
		* supported by Roboto Condensed, trsnalate this to off, do not
		* translate into your own language.
		*/
		$robotocondensed = _x('on','Roboto Condensed:on or off','skt-videography');		
		/* Translators: If there has any character that are not supported 
		*  by Scada, translate this to off, do not translate
		*  into your own language.
		*/	
		$roboto = _x('on','Roboto:on or off','skt-videography');
		$assistant = _x('on','Assistant:on or off','skt-videography');
		$poppins = _x('on','Poppins:on or off','skt-videography');
		
		if('off' !== $robotocondensed ){
			$font_family = array();
			if('off' !== $robotocondensed){
				$font_family[] = 'Roboto Condensed:300,400,600,700,800,900';
			}
			if('off' !== $roboto){
				$font_family[] = 'Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i';
			}	
			if('off' !== $assistant){
				$font_family[] = 'Assistant:200,300,400,600,700,800';
			}		
			if('off' !== $poppins){
				$font_family[] = 'Poppins:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i';
			}										
									
			$query_args = array(
				'family'	=> urlencode(implode('|',$font_family)),
			);
			$font_url = add_query_arg($query_args,'//fonts.googleapis.com/css');
		}
	return $font_url;
	}
function skt_videography_scripts() {
	if ( !is_rtl() ) {
		wp_enqueue_style( 'skt-videography-basic-style', get_stylesheet_uri() );
		wp_enqueue_style( 'skt-videography-main-style', get_template_directory_uri()."/css/responsive.css" );		
	}
	if ( is_rtl() ) {
		wp_enqueue_style( 'skt-videography-rtl', get_template_directory_uri() . "/rtl.css");
	}	
	wp_enqueue_style('skt-videography-font', skt_videography_font_url(), array());
	wp_enqueue_style( 'skt-videography-editor-style', get_template_directory_uri()."/editor-style.css" );
	wp_enqueue_style( 'skt-videography-base-style', get_template_directory_uri()."/css/style_base.css" );
	
	wp_enqueue_script( 'skt-videography-navigation', get_template_directory_uri() . '/js/navigation.js', array(), '01062020', true );
	wp_localize_script( 'skt-videography-navigation', 'sktvideographyScreenReaderText', array(
		'expandMain'   => __( 'Open main menu', 'skt-videography' ),
		'collapseMain' => __( 'Close main menu', 'skt-videography' ),
		'expandChild'   => __( 'Expand submenu', 'skt-videography' ),
		'collapseChild' => __( 'Collapse submenu', 'skt-videography' ),
	) );	
	
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'skt_videography_scripts' );

function skt_videography_admin_style() {
  wp_enqueue_style('skt-videography-admin-style', get_template_directory_uri()."/css/skt-videography-admin-style.css");
}
add_action('admin_enqueue_scripts', 'skt_videography_admin_style');

define('SKT_VIDEOGRAPHY_SKTTHEMES_URL','https://www.sktthemes.org');
define('SKT_VIDEOGRAPHY_SKTTHEMES_PRO_THEME_URL','https://www.sktthemes.org/shop/video-production-wordpress-theme/');
define('SKT_VIDEOGRAPHY_SKTTHEMES_FREE_THEME_URL','https://www.sktthemes.org/shop/free-videographer-wordpress-theme');
define('SKT_VIDEOGRAPHY_SKTTHEMES_THEME_DOC','https://www.sktthemesdemo.net/documentation/skt-videography-doc/');
define('SKT_VIDEOGRAPHY_SKTTHEMES_LIVE_DEMO','https://sktperfectdemo.com/themepack/videography/');
define('SKT_VIDEOGRAPHY_SKTTHEMES_THEMES','https://www.sktthemes.org/themes');
define('SKT_VIDEOGRAPHY_SKTTHEMES_THEME_URI', trailingslashit( esc_url( get_template_directory_uri() ) ) );

/**
 * Custom template for about theme.
 */
require get_template_directory() . '/inc/about-themes.php';
/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';
/**
 * Custom functions that act independently of the theme templates.
 */
require get_template_directory() . '/inc/extras.php';
/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';
// get slug by id
function skt_videography_get_slug_by_id($id) {
	$post_data = get_post($id, ARRAY_A);
	$slug = $post_data['post_name'];
	return $slug; 
}
if ( ! function_exists( 'skt_videography_the_custom_logo' ) ) :
/**
 * Displays the optional custom logo.
 *
 * Does nothing if the custom logo is not available.
 *
 */
function skt_videography_the_custom_logo() {
	if ( function_exists( 'the_custom_logo' ) ) {
		the_custom_logo();
	}
}
endif;
require_once get_template_directory() . '/customize-pro/example-1/class-customize.php';

add_filter( 'body_class','skt_videography_body_class' );
function skt_videography_body_class( $classes ) {
 	$hideslide = get_theme_mod('hide_slides', 1);
	if (!is_home() && is_front_page()) {
		if( $hideslide == '') {
			$classes[] = 'enableslide';
		}
	}
	
	if ( skt_videography_is_woocommerce_activated() ) {
		$classes[] = 'woocommerce';
	}
	
    return $classes;
}
/**
 * Filter the except length to 21 words.
 *
 * @param int $length Excerpt length.
 * @return int (Maybe) modified excerpt length.
 */
function skt_videography_custom_excerpt_length( $length ) {
    if ( is_admin() ) return $length;
    return 25;
}
add_filter( 'excerpt_length', 'skt_videography_custom_excerpt_length', 999 );
/**
 *
 * Style For About Theme Page
 *
 */
function skt_videography_admin_about_page_css_enqueue($hook) {
   if ( 'appearance_page_skt_videography_guide' != $hook ) {
        return;
    }
    wp_enqueue_style( 'skt-videography-about-page-style', get_template_directory_uri() . '/css/skt-videography-about-page-style.css' );
}
add_action( 'admin_enqueue_scripts', 'skt_videography_admin_about_page_css_enqueue' );

/**
 * Check if WooCommerce is activated
 */
if ( ! function_exists( 'skt_videography_is_woocommerce_activated' ) ) {
	function skt_videography_is_woocommerce_activated() {
		if ( class_exists( 'woocommerce' ) ) { return true; } else { return false; }
	}
}

/**
 * Show notice on theme activation
 */
if ( is_admin() && isset($_GET['activated'] ) && $pagenow == "themes.php" ) {
	add_action( 'admin_notices', 'skt_videography_activation_notice' );
}
function skt_videography_activation_notice(){
    ?>
    <div class="notice notice-info is-dismissible"> 
        <div class="skt-videography-notice-container">
        	<div class="skt-videography-notice-img"><img src="<?php echo esc_url( SKT_VIDEOGRAPHY_SKTTHEMES_THEME_URI . 'images/icon-skt-templates.png' ); ?>" alt="<?php echo esc_attr('SKT Templates');?>" ></div>
            <div class="skt-videography-notice-content">
            <div class="skt-videography-notice-heading"><?php echo esc_html__('Thank you for installing SKT Videography!', 'skt-videography'); ?></div>
            <p class="largefont"><?php echo esc_html__('SKT Videography comes with 63+ ready-to-use Elementor templates. Install the SKT Templates plugin to get started.', 'skt-videography'); ?></p>
            </div>
            <div class="skt-videography-clear"></div>
        </div>
    </div>
    <?php
}

function skt_videography_wp_admin_style($hook) {
	 	if ( 'themes.php' != $hook ) {
			return;
		}
		wp_enqueue_style( 'skt-videography-admin-style', get_template_directory_uri() . '/css/skt-videography-admin-style.css' );
}
add_action( 'admin_enqueue_scripts', 'skt_videography_wp_admin_style' );

// WordPress wp_body_open backward compatibility
if ( ! function_exists( 'wp_body_open' ) ) {
    function wp_body_open() {
        do_action( 'wp_body_open' );
    }
}

/**
 * Fix skip link focus in IE11.
 *
 * This does not enqueue the script because it is tiny and because it is only for IE11,
 * thus it does not warrant having an entire dedicated blocking script being loaded.
 *
 * @link https://git.io/vWdr2
 */
function skt_videography_skip_link_focus_fix() {  
	// The following is minified via `terser --compress --mangle -- js/skip-link-focus-fix.js`.
	?>
	<script>
	/(trident|msie)/i.test(navigator.userAgent)&&document.getElementById&&window.addEventListener&&window.addEventListener("hashchange",function(){var t,e=location.hash.substring(1);/^[A-z0-9_-]+$/.test(e)&&(t=document.getElementById(e))&&(/^(?:a|select|input|button|textarea)$/i.test(t.tagName)||(t.tabIndex=-1),t.focus())},!1);
	</script>
	<?php       
}
add_action( 'wp_print_footer_scripts', 'skt_videography_skip_link_focus_fix' );

function skt_videography_load_dashicons(){
   wp_enqueue_style('dashicons');
}
add_action('wp_enqueue_scripts', 'skt_videography_load_dashicons', 999);

/**
 * Include the Plugin_Activation class.
 */

require_once dirname( __FILE__ ) . '/class-tgm-plugin-activation.php';
add_action( 'tgmpa_register', 'skt_videography_register_required_plugins' );
 
function skt_videography_register_required_plugins() {
	$plugins = array(
		array(
			'name'      => 'SKT Templates',
			'slug'      => 'skt-templates',
			'required'  => false,
		) 				
	);

	$config = array(
		'id'           => 'tgmpa',                 // Unique ID for hashing notices for multiple instances of TGMPA.
		'default_path' => '',                      // Default absolute path to bundled plugins.
		'menu'         => 'skt-install-plugins', // Menu slug.
		'parent_slug'  => 'themes.php',            // Parent menu slug.
		'capability'   => 'edit_theme_options',    // Capability needed to view plugin install page, should be a capability associated with the parent menu used.
		'has_notices'  => true,                    // Show admin notices or not.
		'dismissable'  => true,                    // If false, a user cannot dismiss the nag message.
		'dismiss_msg'  => '',                      // If 'dismissable' is false, this message will be output at top of nag.
		'is_automatic' => false,                   // Automatically activate plugins after installation or not.
		'message'      => '',                      // Message to output right before the plugins table.
	);

	tgmpa( $plugins, $config );
}