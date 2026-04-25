<?php
namespace Clasificados\Core;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Taxonomy_Registrar {

    public function __construct() {
        add_action( 'init', [ $this, 'register_taxonomies' ] );
    }

    public function register_taxonomies() {
        // Categoria
        $cat_labels = [
            'name'              => _x( 'Categorías', 'taxonomy general name', 'plugin-clasificados' ),
            'singular_name'     => _x( 'Categoría', 'taxonomy singular name', 'plugin-clasificados' ),
            'search_items'      => __( 'Buscar Categorías', 'plugin-clasificados' ),
            'all_items'         => __( 'Todas las Categorías', 'plugin-clasificados' ),
            'parent_item'       => __( 'Categoría Padre', 'plugin-clasificados' ),
            'parent_item_colon' => __( 'Categoría Padre:', 'plugin-clasificados' ),
            'edit_item'         => __( 'Editar Categoría', 'plugin-clasificados' ),
            'update_item'       => __( 'Actualizar Categoría', 'plugin-clasificados' ),
            'add_new_item'      => __( 'Añadir Nueva Categoría', 'plugin-clasificados' ),
            'new_item_name'     => __( 'Nombre de Nueva Categoría', 'plugin-clasificados' ),
            'menu_name'         => __( 'Categorías', 'plugin-clasificados' ),
        ];

        $cat_args = [
            'hierarchical'      => true,
            'labels'            => $cat_labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => [ 'slug' => 'categoria' ],
            'show_in_rest'      => true,
        ];

        register_taxonomy( 'categoria', [ 'anuncios' ], $cat_args );

        // Ubicacion
        $loc_labels = [
            'name'              => _x( 'Ubicaciones', 'taxonomy general name', 'plugin-clasificados' ),
            'singular_name'     => _x( 'Ubicación', 'taxonomy singular name', 'plugin-clasificados' ),
            'search_items'      => __( 'Buscar Ubicaciones', 'plugin-clasificados' ),
            'all_items'         => __( 'Todas las Ubicaciones', 'plugin-clasificados' ),
            'parent_item'       => __( 'Ubicación Padre', 'plugin-clasificados' ),
            'parent_item_colon' => __( 'Ubicación Padre:', 'plugin-clasificados' ),
            'edit_item'         => __( 'Editar Ubicación', 'plugin-clasificados' ),
            'update_item'       => __( 'Actualizar Ubicación', 'plugin-clasificados' ),
            'add_new_item'      => __( 'Añadir Nueva Ubicación', 'plugin-clasificados' ),
            'new_item_name'     => __( 'Nombre de Nueva Ubicación', 'plugin-clasificados' ),
            'menu_name'         => __( 'Ubicaciones', 'plugin-clasificados' ),
        ];

        $loc_args = [
            'hierarchical'      => true,
            'labels'            => $loc_labels,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => [ 'slug' => 'ubicacion' ],
            'show_in_rest'      => true,
        ];

        register_taxonomy( 'ubicacion', [ 'anuncios' ], $loc_args );
    }
}
