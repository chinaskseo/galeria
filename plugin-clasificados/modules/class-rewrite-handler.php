<?php
namespace Clasificados\Modules;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Rewrite_Handler {

    public function __construct() {
        add_action( 'init', [ $this, 'add_rewrite_rules' ] );
        add_filter( 'query_vars', [ $this, 'add_query_vars' ] );
        add_action( 'parse_request', [ $this, 'sniff_request' ] );
        add_action( 'pre_get_posts', [ $this, 'modify_query' ] );
    }

    public function add_query_vars( $vars ) {
        $vars[] = 'is_clasificados_silo';
        return $vars;
    }

    public function add_rewrite_rules() {
        // Order matters: more specific first.

        // /{categoria}/{ciudad}/{distrito}/
        add_rewrite_rule(
            '^([^/]+)/([^/]+)/([^/]+)/?$',
            'index.php?post_type=anuncios&categoria=$matches[1]&ubicacion=$matches[3]&is_clasificados_silo=1',
            'top'
        );

        // /{categoria}/{ciudad}/
        add_rewrite_rule(
            '^([^/]+)/([^/]+)/?$',
            'index.php?post_type=anuncios&categoria=$matches[1]&ubicacion=$matches[2]&is_clasificados_silo=1',
            'top'
        );

        // /{categoria}/
        add_rewrite_rule(
            '^([^/]+)/?$',
            'index.php?post_type=anuncios&categoria=$matches[1]&is_clasificados_silo=1',
            'top'
        );
    }

    /**
     * Prevent conflicts by checking if the category exists.
     * If not, we let WordPress continue with its default routing.
     */
    public function sniff_request( $query ) {
        if ( isset( $query->query_vars['is_clasificados_silo'] ) ) {
            $cat_slug = $query->query_vars['categoria'] ?? '';
            if ( $cat_slug ) {
                $term = get_term_by( 'slug', $cat_slug, 'categoria' );
                if ( ! $term ) {
                    // Not a valid category, unset our vars to avoid hijacking regular pages/posts
                    unset( $query->query_vars['is_clasificados_silo'] );
                    unset( $query->query_vars['categoria'] );
                    unset( $query->query_vars['post_type'] );
                    if ( isset( $query->query_vars['ubicacion'] ) ) {
                        unset( $query->query_vars['ubicacion'] );
                    }
                }
            }
        }
    }

    /**
     * Ensure the query correctly filters by category and location.
     */
    public function modify_query( $query ) {
        if ( is_admin() || ! $query->is_main_query() ) {
            return;
        }

        if ( $query->get( 'is_clasificados_silo' ) ) {
            $query->set( 'post_type', 'anuncios' );

            // If we have both categoria and ubicacion, they are already in query_vars
            // but we might want to ensure they are handled as a tax_query if needed.
            // WordPress usually handles simple taxonomy query vars automatically if they are registered.
        }
    }
}
