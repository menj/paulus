<?php

defined( 'ABSPATH' ) || exit;

class Paulus_Abstract_Box_Shortcode {
    public function init() {
        add_shortcode( 'abstract', [ $this, 'render' ] );
    }

    public function render( $atts = array(), $content = '' ) {
        $content = (string) $content;
        $atts = shortcode_atts(
            array(
                'title'        => __( 'Abstract', 'paulus' ),
                'subtitle'     => '',
                'title_tag'    => 'div',
                'style'        => '',
                'bg_color'     => '',
                'bg_color_end' => '',
                'text_color'   => '',
                'title_color'  => '',
                'accent_color' => '',
            ),
            $atts,
            'abstract'
        );

        $allowed_tags = array( 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'p', 'span' );
        $title_tag    = in_array( strtolower( $atts['title_tag'] ), $allowed_tags, true ) ? strtolower( $atts['title_tag'] ) : 'div';

        $options = Paulus_Abstract_Box_Helpers::get_options();

        // Switched off: the text stays, without the box.
        if ( empty( $options['enabled'] ) && ! is_admin() ) {
            return wp_kses_post( do_shortcode( $content ) );
        }

        $classes = array( 'paulus-abstract-box' );

        // Map style option value to modifier class.
        // 'default' and 'custom' are legacy values from pre-2.2.0 — migrate transparently.
        $style_class_map = array(
            'modern'    => 'paulus-abstract-box--modern',
            'academic'  => 'paulus-abstract-box--academic',
            'minimal'   => 'paulus-abstract-box--minimal',
            'card'      => 'paulus-abstract-box--card',
            'ruled'     => 'paulus-abstract-box--ruled',
            'editorial' => 'paulus-abstract-box--editorial',
            'summary'   => 'paulus-abstract-box--summary',
            'bulletin'  => 'paulus-abstract-box--bulletin',
            // Legacy aliases — kept for existing installs.
            'default'   => '',
            'custom'    => 'paulus-abstract-box--academic',
        );
        $style_key   = ! empty( $atts['style'] ) && isset( $style_class_map[ $atts['style'] ] )
                        ? $atts['style']
                        : $options['style'];
        $style_class = $style_class_map[ $style_key ] ?? '';
        if ( $style_class ) {
            $classes[] = $style_class;
        }

        if ( ! empty( $options['hover_effect'] ) ) {
            $classes[] = 'paulus-abstract-box--hover';
        }

        if ( ! empty( $options['custom_css_class'] ) ) {
            $classes[] = sanitize_html_class( $options['custom_css_class'] );
        }

        $class_attr = implode( ' ', $classes );

        // Inline CSS Overrides
        $inline_style = '';
        $color = sanitize_hex_color( $atts['bg_color'] );
        if ( $color ) {
            $inline_style .= '--paulus-ab-bg-color: ' . $color . '; ';
        }
        $color = sanitize_hex_color( $atts['bg_color_end'] );
        if ( $color ) {
            $inline_style .= '--paulus-ab-bg-color-end: ' . $color . '; ';
        }
        $color = sanitize_hex_color( $atts['text_color'] );
        if ( $color ) {
            $inline_style .= '--paulus-ab-text-color: ' . $color . '; ';
        }
        $color = sanitize_hex_color( $atts['title_color'] );
        if ( $color ) {
            $inline_style .= '--paulus-ab-title-color: ' . $color . '; ';
        }
        $color = sanitize_hex_color( $atts['accent_color'] );
        if ( $color ) {
            $inline_style .= '--paulus-ab-accent-color: ' . $color . '; ';
        }

        ob_start();
        include PAULUS_ABSTRACT_BOX_DIR . 'templates/shortcode.php';
        return ob_get_clean();
    }
}
