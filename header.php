 <?php

  use palazzina_creativa_theme as pct;  ?>

 <!DOCTYPE html>
 <html lang="it">

 <head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <?php wp_head() ?>
   <title>Palazzina Creative Theme</title>
 </head>

 <body>
   <header>
     <div>
       <a href="/"><img src="" alt="Logo">
       </a>
     </div>

     <?php
      wp_nav_menu(
        array(
          'theme_location' => 'pct_menu', //id del menù creato in functions.php
          'container_class' => 'pct_header__menu', // classe del container
          'menu_class' => '', //classe del contenitore ul
          'container' => 'nav' //html tag del container
        )
      );
      ?>

     <!-- hamburger menu -->
     <button class="pct_header__mobile_button">
       <div class="pct_header__mobile_button--line"></div>
     </button>

   </header>
   <?php get_template_part("parts/header_mobile"); ?>