<?php

require_once __DIR__ . "/functions/helpers.php";
require_once __DIR__ . "/functions/utils.php";

//-----------------------------------------------------------
//-----------------------------------------------------------
//add stylecss
function pct_add_css_files()
{
  wp_enqueue_style('pct-main', get_stylesheet_uri());
  // Google font
  // wp_enqueue_style('custom-google-fonts', "https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wdth,wght@0,75..100,100..900;1,75..100,100..900&display=swap");
}
add_action('wp_enqueue_scripts', 'pct_add_css_files');



//-----------------------------------------------------------
//-----------------------------------------------------------
//add javascript 

function pct_add_js_scripts()
{
  $themeVersion = wp_get_theme()->get('Version');
  wp_enqueue_script(
    'pct-main-js',
    get_theme_file_uri('assets/js/main.js'),
    array(),
    $themeVersion,
    true
  );
  wp_enqueue_script(
    'pct-hamburger-btn-js',
    get_theme_file_uri('assets/js/hamburger-btn.js'),
    array(),
    $themeVersion,
    true
  );
  // if (is_page_template('pages/submenu-template.php')) {
  //   // swiper.js
  //   wp_enqueue_script(
  //     'swiper-js',
  //     "https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js",
  //     array(),
  //     $themeVersion,
  //     true
  //   );
  //   wp_enqueue_script(
  //     'pct-slider-js',
  //     get_theme_file_uri('assets/js/block-slider.js'),
  //     array('swiper-js'),
  //     $themeVersion,
  //     true
  //   );
  // }
};
add_action('wp_enqueue_scripts', 'pct_add_js_scripts');



//-----------------------------------------------------------
//-----------------------------------------------------------
//WORDPRESS APPEARANCE MANAGEMENT

// wordpress built in functionalities
function pct_setUpBuiltInFeatures()
{
  // titolo dinamico
  add_theme_support('title-tag');
  // aggiunta di thumbnails nei posts/pagine
  add_theme_support('post-thumbnails');
  //aggiunge nel customizer il logo
  // add_theme_support('custom-logo');
};
add_action('after_setup_theme', 'pct_setUpBuiltInFeatures');

// Remove items from adminbar
add_action('admin_bar_menu', function ($wp_admin_bar) {
  global $wp_admin_bar;

  /**
   * * BACKEND **
   */
  // remove WP logo and subsequent drop-down menu
  $wp_admin_bar->remove_node('wp-logo');

  // remove View Site text
  $wp_admin_bar->remove_node('view-site');

  // remove "+ New" drop-down menu
  $wp_admin_bar->remove_node('new-content');

  // remove Comments
  $wp_admin_bar->remove_node('comments');

  // remove plugin updates count
  $wp_admin_bar->remove_node('updates');

  /**
   * * FRONTEND **
   */
  // remove Dashboard link
  $wp_admin_bar->remove_node('dashboard');

  // remove Themes, Widgets, Menus, Header links
  $wp_admin_bar->remove_node('appearance');
}, 99);


// Clean Dashboard
add_action('wp_dashboard_setup', function () {
  remove_meta_box('dashboard_quick_press', 'dashboard', 'side'); // Quick Press widget
  remove_meta_box('dashboard_recent_drafts', 'dashboard', 'side'); // Recent Drafts
  remove_meta_box('dashboard_primary', 'dashboard', 'side'); // WordPress.com Blog
  remove_meta_box('dashboard_secondary', 'dashboard', 'side'); // Other WordPress News
  remove_meta_box('dashboard_incoming_links', 'dashboard', 'normal'); // Incoming Links
  remove_meta_box('dashboard_plugins', 'dashboard', 'normal'); // Plugins
  remove_meta_box('dashboard_right_now', 'dashboard', 'normal'); // Right Now
  remove_meta_box('dashboard_activity', 'dashboard', 'normal'); // Activity
  remove_meta_box('dashboard_site_health', 'dashboard', 'normal'); // Site Health
  // remove_meta_box('dashboard_php_nag', 'dashboard', 'normal'); // PHP nag
  // remove_action('welcome_panel', 'wp_welcome_panel'); // Remove Welcome Panel
});


// Disable XML-RPC
add_filter('xmlrpc_enabled', '__return_false');
add_filter('pings_open', '__return_false', 9999);
add_filter('wp_headers', function ($headers) {
  unset($headers['X-Pingback'], $headers['x-pingback']);
  return $headers;
});

// Disable the Windows Live Writer manifest tag (WLW was discontinued in Jan 2017)
remove_action('wp_head', 'wlwmanifest_link');

//Disable the Really Simple Discovery (RSD) tag (this protocol never became popular)
remove_action('wp_head', 'rsd_link');

// Disable the RSS feed links and disable the feeds (will redirect to the page instead)
remove_action('wp_head', 'feed_links', 2);
remove_action('wp_head', 'feed_links_extra', 3);
add_action('template_redirect', function () {
  if (! is_feed() || is_404()) {
    return;
  }
  if (isset($_GET['feed'])) {
    wp_redirect(esc_url_raw(remove_query_arg('feed')), 301);
    exit();
  }
  if (get_query_var('feed') !== 'old') {
    set_query_var('feed', '');
  }
  redirect_canonical();
  wp_die(sprintf(__("RSS Feeds disabled, please visit the <a href='%s'>homepage</a>!"), esc_url(home_url('/'))));
}, 1);

//Disable the Gutenberg blocks library if you are using Classic Editor (saves 1 file request and ~29kb)
add_action('wp_print_styles', function () {
  wp_dequeue_style('wp-block-library');
}, 100);

// Shorten the time posts are kept in the trash, which is 30 days by default, to 1 week.
if (! defined('DISALLOW_FILE_EDIT')) {
  define('DISALLOW_FILE_EDIT', true); // phpcs:ignore
}
// Disable Remote Block Patterns
add_filter('should_load_remote_block_patterns', 'disable_everything_disable_remote_patterns_filter');



//-----------------------------------------------------------
//-----------------------------------------------------------
//MEDIA MANAGEMENT

// files upload allowed: svg,webp,avif
function pct_cc_mime_types($mimes)
{
  $mimes['svg'] = 'image/svg+xml';
  $mimes['webp'] = 'image/webp';
  $mimes['avif'] = 'image/avif';
  return $mimes;
}
add_filter('upload_mimes', 'pct_cc_mime_types');

// Use a quality setting of 75 for AVIF images.
function pct_filter_avif_quality($quality, $mime_type)
{
  if ('image/avif' === $mime_type) {
    return 75;
  }
  return $quality;
}
add_filter('wp_editor_set_quality', 'pct_filter_avif_quality', 10, 2);

// Converts all uploaded JPEG to AVIF
// function pct_filter_image_editor_output_format($formats)
// {
//   $formats['image/jpeg'] = 'image/avif';
//   return $formats;
// }
// add_filter('image_editor_output_format', 'pct_filter_image_editor_output_format');



//-----------------------------------------------------------
//-----------------------------------------------------------
//adds menu
register_nav_menus(
  array(
    'pct_menu' => esc_html__('Primary')
  )
);

//Attention, I'm using a hook to add a button to the walker class without creating a new class
// extending the walker class
// Walker class to modify the Header Mobile Menu to add a button
// function pct_adds_btn_mobile_menu($item_output, $item)
// {
//   // Checks if has children
//   if (in_array('menu-item-has-children', $item->classes)) {
//     // Creates the button
//     $bottone_toggle = '<button aria-expanded="false" class="menu-toggle-btn">⌄</button>';
//     // Insert the button after </a>
//     $item_output = str_replace('</a>', '</a>' . $bottone_toggle, $item_output);
//   }
//   return $item_output;
// }
// add_filter('walker_nav_menu_start_el', 'pct_adds_btn_mobile_menu', 10, 4);



/*================================================
 * New functionalities
 *================================================*/
// Edit excerpt length
// function pct_edit_excerpt_length($length)
// {
//   return 20;
// }
// add_filter('excerpt_length', 'pct_edit_excerpt_length', 999);


// // Add custom color in the WYSIWYG editor
// function my_custom_tinymce_colors($init)
// {
//   $custom_colors = '
//         "5794aa", "Blu Caremind",
//     ';

//   // Applica la nuova mappa dei colori
//   $init['textcolor_map'] = '[' . $custom_colors . ']';

//   // Forza il numero di righe nella griglia (es. 1 riga se hai pochi colori)
//   $init['textcolor_rows'] = 1;

//   return $init;
// }
// add_filter('tiny_mce_before_init', 'my_custom_tinymce_colors');
