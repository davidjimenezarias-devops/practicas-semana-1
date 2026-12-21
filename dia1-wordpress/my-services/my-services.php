<?php
/*
Plugin Name: My Services
Description: Plugin de prácticas para registrar servicios.
Version: 1.0
Author: David
*/

function ms_register_content() {
    register_post_type(
    'servicio',
        [
        'labels' => [
            'name' => 'Servicios',
            'singular_name' => 'Servicio'
        ],
        'public' => true,
        'menu_icon' => 'dashicons-admin-tools'
        ]
    );

    register_taxonomy(
    'categoria_servicio',
    'servicio',
        [
        'labels' => [
            'name' => 'Categorías de servicio',
            'singular_name' => 'Categoría de servicio'
        ],
        'public' => true,
        'hierarchical' => true
        ]
);

}

/** Registra la función ms_register_content en el hook init de WordPress.
 * Cuando WordPress dispara el hook init, ejecutará esta función. 
 * En init worpress registra
 * CPT (Custom Post Type)
 * Taxonomias
 * reglas de URLs
 * varias configuraciones iniciales
*/
add_action(
    'init',
    'ms_register_content'
);

/**Inserta un filtro que añade a cada entrada(post) al 'the content'*/
function ms_add_text_to_content($content)
{
    $content .= '<p><strong>Gracias por leer esta entrada.</strong></p>';

    return $content;
}

add_filter(
    'the_content',
    'ms_add_text_to_content'
);