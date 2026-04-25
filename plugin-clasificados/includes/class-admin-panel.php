<?php
namespace Clasificados\Includes;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Admin_Panel {

    public function __construct() {
        add_action( 'admin_menu', [ $this, 'add_admin_menu' ] );
        add_action( 'admin_init', [ $this, 'settings_init' ] );
    }

    public function add_admin_menu() {
        add_menu_page(
            __( 'Clasificados SEO', 'plugin-clasificados' ),
            __( 'Clasificados SEO', 'plugin-clasificados' ),
            'manage_options',
            'clasificados_seo',
            [ $this, 'settings_page' ],
            'dashicons-admin-site'
        );
    }

    public function settings_init() {
        register_setting( 'clasificados_plugin_page', 'clasificados_settings', [
            'sanitize_callback' => [ $this, 'sanitize_settings' ]
        ] );

        add_settings_section(
            'clasificados_plugin_section',
            __( 'Configuración General', 'plugin-clasificados' ),
            null,
            'clasificados_plugin_page'
        );

        add_settings_field(
            'base_slug',
            __( 'Base Slug (CPT)', 'plugin-clasificados' ),
            [ $this, 'render_slug_field' ],
            'clasificados_plugin_page',
            'clasificados_plugin_section'
        );
    }

    public function render_slug_field() {
        $options = get_option( 'clasificados_settings' );
        ?>
        <input type='text' name='clasificados_settings[base_slug]' value='<?php echo esc_attr( $options['base_slug'] ?? 'anuncio' ); ?>'>
        <p class="description"><?php _e( 'Cambia el slug base de los anuncios (requiere flush de permalinks)', 'plugin-clasificados' ); ?></p>
        <?php
    }

    public function sanitize_settings( $input ) {
        $old_options = get_option( 'clasificados_settings' );

        if ( isset( $input['base_slug'] ) && $input['base_slug'] !== ( $old_options['base_slug'] ?? 'anuncio' ) ) {
            add_action( 'shutdown', 'flush_rewrite_rules' );
        }

        return $input;
    }

    public function settings_page() {
        ?>
        <form action='options.php' method='post'>
            <h1><?php _e( 'Clasificados Pro - Configuración', 'plugin-clasificados' ); ?></h1>
            <?php
            settings_fields( 'clasificados_plugin_page' );
            do_settings_sections( 'clasificados_plugin_page' );
            submit_button();
            ?>
        </form>
        <?php
    }
}
