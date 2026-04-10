<?php
function mit_tema_setup() {
    // Support for billeder
    add_theme_support( 'post-thumbnails' );

    // Registrerer menu-placeringer
    register_nav_menus( array(
        'primary' => 'Hovedmenu',
    ) );
}
add_action( 'after_setup_theme', 'mit_tema_setup' );