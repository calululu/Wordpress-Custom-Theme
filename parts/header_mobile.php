    <?php
    wp_nav_menu(
      array(
        'theme_location' => 'pct_menu', //id del menù creato in functions.php
        'container_class' => 'pct_header__menu_mobile ', // classe del container
        'menu_class' => ' padding-x', //classe del contenitore ul
        'container' => 'nav' //html tag del container
      )
    );
    ?>
    <div class="pct_header__backdrop"></div>