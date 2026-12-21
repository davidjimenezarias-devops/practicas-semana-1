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

function lotus_aviso_envio_gratis() {
    echo '<div class="lotus-envio-gratis">';
    echo '🚚 <strong>Envío gratis a partir de 50 €</strong> en España peninsular.';
    echo '</div>';
}

/** Mostramos el aviso de envío gratis en la ficha de producto mediante el hook
 * woocommerce-single_product_summary
 */
add_action(
    'woocommerce_single_product_summary',
    'lotus_aviso_envio_gratis',
    25
);