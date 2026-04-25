<?php
namespace Clasificados\Core;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class CPT_Registrar {

    public function __construct() {
        add_action( 'init', [ $this, 'register_cpt' ] );
    }

    public function register_cpt() {
        $labels = [
            'name'               => _x( 'Anuncios', 'post type general name', 'plugin-clasificados' ),
            'singular_name'      => _x( 'Anuncio', 'post type singular name', 'plugin-clasificados' ),
            'menu_name'          => _x( 'Anuncios', 'admin menu', 'plugin-clasificados' ),
            'name_admin_bar'     => _x( 'Anuncio', 'add new on admin bar', 'plugin-clasificados' ),
            'add_new'            => _x( 'Añadir Nuevo', 'anuncio', 'plugin-clasificados' ),
            'add_new_item'       => __( 'Añadir Nuevo Anuncio', 'plugin-clasificados' ),
            'new_item'           => __( 'Nuevo Anuncio', 'plugin-clasificados' ),
            'edit_item'          => __( 'Editar Anuncio', 'plugin-clasificados' ),
            'view_item'          => __( 'Ver Anuncio', 'plugin-clasificados' ),
            'all_items'          => __( 'Todos los Anuncios', 'plugin-clasificados' ),
            'search_items'       => __( 'Buscar Anuncios', 'plugin-clasificados' ),
            'not_found'          => __( 'No se encontraron anuncios.', 'plugin-clasificados' ),
            'not_found_in_trash' => __( 'No se encontraron anuncios en la papelera.', 'plugin-clasificados' )
        ];

        $options   = get_option( 'clasificados_settings' );
        $base_slug = $options['base_slug'] ?? 'anuncio';

        $args = [
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'rewrite'            => [ 'slug' => $base_slug ], // Single slug
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 5,
            'supports'           => [ 'title', 'editor', 'thumbnail', 'excerpt', 'comments' ],
            'taxonomies'         => [ 'categoria', 'ubicacion' ],
            'show_in_rest'       => true,
        ];

        register_post_type( 'anuncios', $args );
    }
}
