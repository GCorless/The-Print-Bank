<?php
function printbank_assets() {
    wp_enqueue_style('printbank-style', get_stylesheet_uri(), [], '1.0');
    
}
add_action('wp_enqueue_scripts', 'printbank_assets');