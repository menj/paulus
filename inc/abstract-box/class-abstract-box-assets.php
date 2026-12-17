<?php
defined( 'ABSPATH' ) || exit;

class Paulus_Abstract_Box_Assets {
    public function init() {
        add_action( 'wp_enqueue_scripts',    [ $this, 'enqueue_frontend' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin' ] );
        add_action( 'enqueue_block_assets',  [ $this, 'enqueue_block_editor' ] );
    }

    /**
     * Build the CSS custom-property block from validated option values.
     *
     * All values are validated (not merely escaped) — each is checked
     * against its expected format and replaced with a known-safe default
     * if invalid, so nothing untrusted ever enters the output.
     *
     * @return string Safe CSS string for wp_add_inline_style().
     */
    private function build_inline_css( array $options ): string {
        $defaults = Paulus_Abstract_Box_Helpers::get_defaults();

        $title_color   = sanitize_hex_color( $options['title_color']   ?? '' ) ?: $defaults['title_color'];
        $text_color    = sanitize_hex_color( $options['text_color']    ?? '' ) ?: $defaults['text_color'];
        $bg_color      = sanitize_hex_color( $options['bg_color']      ?? '' ) ?: $defaults['bg_color'];
        $bg_color_end  = sanitize_hex_color( $options['bg_color_end']  ?? '' ) ?: $defaults['bg_color_end'];
        $accent_color  = sanitize_hex_color( $options['accent_color']  ?? '' ) ?: $defaults['accent_color'];
        $bullet_color  = sanitize_hex_color( $options['bullet_color']  ?? '' );
        $stripe_color  = sanitize_hex_color( $options['stripe_color']  ?? '' );
        $border_radius = min( 50, max( 0, absint( $options['border_radius'] ?? $defaults['border_radius'] ) ) );

        // Validate against the full six-family allowlist.
        $allowed_fonts = array( 'sans-serif', 'serif', 'humanist', 'monospace', 'slab', 'system' );
        $font_key      = in_array( $options['font_family'] ?? '', $allowed_fonts, true )
                            ? $options['font_family']
                            : $defaults['font_family'];
        $font_stack    = Paulus_Abstract_Box_Helpers::font_stack( $font_key );

        $optional = '';
        if ( $bullet_color ) {
            $optional .= "    --paulus-ab-bullet-color:   {$bullet_color};\n";
        }
        if ( $stripe_color ) {
            $optional .= "    --paulus-ab-stripe-color:   {$stripe_color};\n";
        }

        return ":root {\n"
            . "    --paulus-ab-title-color:    {$title_color};\n"
            . "    --paulus-ab-text-color:     {$text_color};\n"
            . "    --paulus-ab-bg-color:       {$bg_color};\n"
            . "    --paulus-ab-bg-color-end:   {$bg_color_end};\n"
            . "    --paulus-ab-accent-color:   {$accent_color};\n"
            . "    --paulus-ab-border-radius:  {$border_radius}px;\n"
            . "    --paulus-ab-font-family:    {$font_stack};\n"
            . $optional
            . "}";
    }

    public function enqueue_frontend() {
        $options = Paulus_Abstract_Box_Helpers::get_options();

        if ( empty( $options['enabled'] ) || ! empty( $options['use_theme_css'] ) ) {
            return;
        }

        wp_enqueue_style(
            'paulus-abstract-box',
            PAULUS_ABSTRACT_BOX_URL . 'assets/css/paulus-abstract-box.css',
            array(),
            PAULUS_VERSION
        );

        wp_add_inline_style( 'paulus-abstract-box', $this->build_inline_css( $options ) );
    }

    public function enqueue_admin( $hook_suffix ) {
        if ( 'settings_page_paulus-abstract-box' !== $hook_suffix ) {
            return;
        }

        /* Frontend stylesheet — needed so the live preview uses the real CSS classes. */
        wp_enqueue_style(
            'paulus-abstract-box',
            PAULUS_ABSTRACT_BOX_URL . 'assets/css/paulus-abstract-box.css',
            array(),
            PAULUS_VERSION
        );

        $options = Paulus_Abstract_Box_Helpers::get_options();
        wp_add_inline_style( 'paulus-abstract-box', $this->build_inline_css( $options ) );

        wp_enqueue_style(
            'paulus-abstract-box-admin',
            PAULUS_ABSTRACT_BOX_URL . 'assets/css/paulus-abstract-box-admin.css',
            array( 'wp-color-picker', 'paulus' ),
            PAULUS_VERSION
        );

        wp_enqueue_script(
            'paulus-abstract-box-admin',
            PAULUS_ABSTRACT_BOX_URL . 'assets/js/paulus-abstract-box-admin.js',
            array( 'jquery', 'wp-color-picker' ),
            PAULUS_VERSION,
            true
        );

        /* Pass font stacks to JS so preview can update font-family live. */
        wp_localize_script( 'paulus-abstract-box-admin', 'paulusAbstractBoxAdmin', array(
            'fontStacks' => array(
                'sans-serif' => "'Helvetica Neue', Helvetica, Arial, sans-serif",
                'serif'      => "Georgia, 'Times New Roman', Times, serif",
                'humanist'   => "'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif",
                'monospace'  => "'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace",
                'slab'       => "'Rockwell', 'Courier Bold', Courier, Georgia, serif",
                'system'     => "-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, sans-serif",
            ),
        ) );
    }

    public function enqueue_block_editor() {
        if ( ! is_admin() ) {
            return;
        }

        $options = Paulus_Abstract_Box_Helpers::get_options();

        wp_enqueue_style(
            'paulus-abstract-box',
            PAULUS_ABSTRACT_BOX_URL . 'assets/css/paulus-abstract-box.css',
            array(),
            PAULUS_VERSION
        );

        wp_add_inline_style( 'paulus-abstract-box', $this->build_inline_css( $options ) );
    }
}
