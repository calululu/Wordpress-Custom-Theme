<?php

namespace palazzina_creativa_theme;

/**
 * The function `pct_query_filter` in PHP retrieves all posts based on a specified custom post type and
 * taxonomy term in ascending order.
 */
function query_filter(string $slugPostType, string $slugTassonomia, string $slugTermineTassonomia, int $postsPerPage = -1, string $orderBy = 'date', string $order = 'asc', $forcePaged = null)
{
  // sset forcedPaged any value  != null to enable.
  // forcedPaged when != null blocks the navigation, always showing the content of page 1,  so on page 2 it will be displayed the same content displayed on page 1
  if ($forcePaged == null) {
    $paged = (get_query_var('paged')) ? get_query_var('paged') : 1;
  } else {
    $paged = 0; //0 because it starts from 0, then goes 2, 3, 4, 5 etc
  }

  $args = array(
    'post_type' => $slugPostType,
    'posts_per_page'         => $postsPerPage,
    'order'                  => $order,
    'orderby'                => $orderBy,
    // 'offset' => 4,
    'paged' => $paged,
    'tax_query' => array(
      array(
        'taxonomy' => $slugTassonomia,
        'field' => 'slug',
        'terms' => $slugTermineTassonomia
      )
    )
  );
  $query = new \WP_Query($args);
  return $query;
}

//walker class to add a button to the menu
// class Base_Starter_Walker extends Walker_Nav_Menu
// {
//   function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
//   {
//     //keeps the original menu logic
//     parent::start_el($output, $item, $depth, $args, $id);
//     //only if it has children adds a button
//     if (in_array('menu-item-has-children', $item->classes)) {
//       $output .= '<button class="sub-menu-toggle" aria-expanded="false" aria-label="Apri sottomenu">⌄</button>';
//     }
//   }
// }
