<?php
namespace Clasificados\Core;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Activator {

    public static function activate() {
        // We need to ensure taxonomies are registered before inserting terms
        (new Taxonomy_Registrar())->register_taxonomies();

        self::create_mvp_data();
    }

    private static function create_mvp_data() {
        // Create Category: Vehículos
        if ( ! term_exists( 'vehiculos', 'categoria' ) ) {
            wp_insert_term( 'Vehículos', 'categoria', [ 'slug' => 'vehiculos' ] );
        }

        // Create Location hierarchy: Lima -> San Borja
        $lima = term_exists( 'lima', 'ubicacion' );
        if ( ! $lima ) {
            $lima = wp_insert_term( 'Lima', 'ubicacion', [ 'slug' => 'lima' ] );
        }

        $lima_id = is_array( $lima ) ? $lima['term_id'] : $lima;

        if ( $lima_id && ! term_exists( 'san-borja', 'ubicacion' ) ) {
            wp_insert_term( 'San Borja', 'ubicacion', [
                'slug'   => 'san-borja',
                'parent' => $lima_id
            ] );
        }
    }
}
