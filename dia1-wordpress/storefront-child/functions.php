<?php

function storefront_child_enqueue_styles() {

    /**Añadimos la hoja de estilos correspondiente al theme storefront-child */
    wp_enqueue_style(
        'parent-style',
        get_template_directory_uri() . '/style.css'
    );

    /**Añadimos a la función otra hoja de estilos independiente del theme */
    wp_enqueue_style(
    'custom-style',
    get_stylesheet_directory_uri() . '/css/custom.css'
);

}

/**Añadimos al hook wp_enqueue_scripts la función wp_enqueue_style con los estilos*/
add_action(
    'wp_enqueue_scripts',
    'storefront_child_enqueue_styles'
);