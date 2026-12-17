<?php
/**
 * Shortcode view template.
 */
defined( 'ABSPATH' ) || exit;
?>
<div class="<?php echo esc_attr( $class_attr ); ?>" <?php if ( ! empty( $inline_style ) ) { echo 'style="' . esc_attr( $inline_style ) . '"'; } ?>>
    <<?php echo tag_escape( $title_tag ); ?> class="paulus-abstract-box__title"><?php echo esc_html( $atts['title'] ); ?></<?php echo tag_escape( $title_tag ); ?>>
    <?php if ( ! empty( $atts['subtitle'] ) ) : ?>
        <div class="paulus-abstract-box__subtitle"><?php echo esc_html( $atts['subtitle'] ); ?></div>
    <?php endif; ?>
    <div class="paulus-abstract-box__content">
        <?php echo wp_kses_post( do_shortcode( $content ) ); ?>
    </div>
</div>
