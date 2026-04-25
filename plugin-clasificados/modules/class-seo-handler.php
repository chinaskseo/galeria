<?php
namespace Clasificados\Modules;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class SEO_Handler {

    public function __construct() {
        add_filter( 'pre_get_document_title', [ $this, 'dynamic_title' ], 10 );
        add_action( 'wp_head', [ $this, 'dynamic_meta_description' ] );
        add_filter( 'get_the_archive_title', [ $this, 'dynamic_h1' ] );
    }

    private function get_silo_data() {
        if ( ! get_query_var( 'is_clasificados_silo' ) ) {
            return false;
        }

        $cat_slug = get_query_var( 'categoria' );
        $loc_slug_raw = get_query_var( 'ubicacion' );

        $cat = get_term_by( 'slug', $cat_slug, 'categoria' );

        $location_names = [];
        if ( $loc_slug_raw ) {
            $loc_slugs = explode( '/', $loc_slug_raw );
            foreach ( $loc_slugs as $slug ) {
                $loc = get_term_by( 'slug', $slug, 'ubicacion' );
                if ( $loc ) {
                    $location_names[] = $loc->name;
                }
            }
        }

        return [
            'category' => $cat ? $cat->name : '',
            'locations' => $location_names,
        ];
    }

    public function dynamic_title( $title ) {
        $data = $this->get_silo_data();
        if ( ! $data ) return $title;

        $cat = $data['category'];
        $locs = $data['locations'];

        if ( empty( $locs ) ) {
            return "$cat | Compra y Venta";
        }

        $loc_str = implode( ', ', array_reverse( $locs ) );
        return "$cat en $loc_str | Compra y Venta";
    }

    public function dynamic_meta_description() {
        $data = $this->get_silo_data();
        if ( ! $data ) return;

        $cat = $data['category'];
        $loc_str = implode( ', ', array_reverse( $data['locations'] ) );

        $description = "Encuentra los mejores $cat en $loc_str. Clasificados actualizados diariamente.";
        echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
    }

    public function dynamic_h1( $title ) {
        $data = $this->get_silo_data();
        if ( ! $data ) return $title;

        $cat = $data['category'];
        $locs = $data['locations'];

        if ( empty( $locs ) ) {
            return $cat;
        }

        $loc_str = implode( ', ', array_reverse( $locs ) );
        return "$cat en $loc_str";
    }
}
