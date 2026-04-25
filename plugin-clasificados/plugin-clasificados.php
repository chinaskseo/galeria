<?php
/**
 * Plugin Name: Clasificados Pro - Marketplace SEO
 * Description: Plugin de clasificados escalable con SEO programático y silos.
 * Version: 1.0.0
 * Author: Jules
 * Text Domain: plugin-clasificados
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class Clasificados_Plugin {

    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->define_constants();
        $this->init_autoloader();
        $this->init_components();
    }

    private function define_constants() {
        define( 'CLASIFICADOS_PATH', plugin_dir_path( __FILE__ ) );
        define( 'CLASIFICADOS_URL', plugin_dir_url( __FILE__ ) );
        define( 'CLASIFICADOS_VERSION', '1.0.0' );
    }

    private function init_autoloader() {
        spl_autoload_register( function ( $class ) {
            $prefix = 'Clasificados\\';
            $base_dir = CLASIFICADOS_PATH;

            $len = strlen( $prefix );
            if ( strncmp( $prefix, $class, $len ) !== 0 ) {
                return;
            }

            $relative_class = substr( $class, $len );

            // Map namespaces to directories
            $parts = explode( '\\', $relative_class );
            $class_name = array_pop( $parts );

            $path = $base_dir;
            foreach ( $parts as $part ) {
                $path .= strtolower( $part ) . '/';
            }

            $file = $path . 'class-' . strtolower( str_replace( '_', '-', $class_name ) ) . '.php';

            if ( file_exists( $file ) ) {
                require $file;
            }
        });
    }

    private function init_components() {
        add_action( 'plugins_loaded', function() {
            // Core
            new \Clasificados\Core\CPT_Registrar();
            new \Clasificados\Core\Taxonomy_Registrar();

            // Modules
            new \Clasificados\Modules\Rewrite_Handler();
            new \Clasificados\Modules\SEO_Handler();

            // Includes
            new \Clasificados\Includes\Template_Loader();
            new \Clasificados\Includes\Admin_Panel();
        });

        register_activation_hook( __FILE__, [ $this, 'activate' ] );
    }

    public function activate() {
        // Logic for MVP data will go here or in a dedicated class
        if ( class_exists( '\Clasificados\Core\Activator' ) ) {
            \Clasificados\Core\Activator::activate();
        }
        flush_rewrite_rules();
    }
}

Clasificados_Plugin::instance();
