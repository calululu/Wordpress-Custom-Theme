<?php

namespace palazzina_creativa_theme;
// use palazzina_creativa_theme as pct; 
// pct\ddump("hi"); 


/**
 * The function `pct_dprint` in PHP is used to display the contents of a variable in a formatted way
 * and then terminate the script execution.
 */
function dprint(mixed $var): never
{
  echo "<pre>";
  print_r($var);
  echo "</pre>";
  die();
};

/**
 * The function `pct_ddump` in PHP is used to display the contents and type information of a
 * variable in a formatted way and then terminate the script execution.
 */
function ddump(mixed $var): never
{
  echo "<pre>";
  var_dump($var);
  echo "</pre>";
  die();
};


/**
 * The function dShowPlainURL in PHP outputs the current URL with query parameters added.
 */
function dShowPlainURL()
{
  global $wp;
  echo add_query_arg($wp->query_vars, home_url()) . "<br>";
};


/**
 * The function dShowPostObject() displays the contents of the global  object in a formatted
 * manner.
 */
function dShowPostObject()
{
  global $post;
  echo '<pre>';
  print_r($post);
  echo '</pre>';
};
