<?php
namespace Clasificados\Includes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Template_Loader {

    public function __construct() {
        add_filter( 'template_include', [ $this, 'load_templates' ] );
    }

    public function load_templates( $template ) {
        if ( get_query_var( 'is_clasificados_silo' ) ) {
            return $this->get_template_path( 'archive-anuncios.php' );
        }

        if ( is_singular( 'anuncios' ) ) {
            return $this->get_template_path( 'single-anuncio.php' );
        }

        if ( is_tax( 'categoria' ) || is_tax( 'ubicacion' ) ) {
            return $this->get_template_path( 'archive-anuncios.php' );
        }

        return $template;
    }

    private function get_template_path( $template_name ) {
        // Allow theme override
        $theme_file = locate_template( [ 'plugin-clasificados/' . $template_name ] );
        if ( $theme_file ) {
            return $theme_file;
        }

        // Fallback to plugin template
        $plugin_file = CLASIFICADOS_PATH . 'templates/' . $template_name;
        if ( file_exists( $plugin_file ) ) {
            return $plugin_file;
        }

        return '';
    }
}
