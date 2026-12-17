<?php

defined( 'ABSPATH' ) || exit;

class Paulus_Abstract_Box_Settings {

    public function init() {
        if ( ! is_admin() ) {
            return;
        }
        add_action( 'admin_menu', [ $this, 'add_settings_page' ] );
        add_action( 'admin_init', [ $this, 'register_settings' ] );
    }

    public function add_settings_page() {
        add_options_page(
            __( 'Abstract Box Settings', 'paulus' ),
            __( 'Abstract Box', 'paulus' ),
            'manage_options',
            'paulus-abstract-box',
            [ $this, 'render_settings_page' ]
        );
    }

    public function register_settings() {
        register_setting( 'paulus_abstract_box_group', 'paulus_abstract_box', array(
            'sanitize_callback' => [ $this, 'sanitize_options' ],
            'default'           => Paulus_Abstract_Box_Helpers::get_defaults(),
        ) );
    }

    public function sanitize_options( $input ) {
        $defaults  = Paulus_Abstract_Box_Helpers::get_defaults();
        $sanitized = array();

        // Migrate legacy style values saved before v2.2.0.
        $raw_style = $input['style'] ?? '';
        if ( 'default' === $raw_style ) { $raw_style = 'modern'; }
        if ( 'custom'  === $raw_style ) { $raw_style = 'academic'; }

        $valid_styles       = array( 'modern', 'academic', 'minimal', 'card', 'ruled', 'editorial', 'summary', 'bulletin', 'default', 'custom' );
        $sanitized['style'] = in_array( $raw_style, $valid_styles, true ) ? $raw_style : $defaults['style'];

        $sanitized['enabled'] = ! empty( $input['enabled'] );
        $sanitized['use_theme_css'] = ! empty( $input['use_theme_css'] );

        $color_keys = array( 'title_color', 'text_color', 'bg_color', 'bg_color_end', 'accent_color', 'bullet_color', 'stripe_color' );
        foreach ( $color_keys as $ck ) {
            $sanitized[ $ck ] = sanitize_hex_color( $input[ $ck ] ?? '' ) ?: $defaults[ $ck ];
        }

        $sanitized['border_radius'] = absint( $input['border_radius'] ?? $defaults['border_radius'] );
        $sanitized['border_radius'] = min( 50, max( 0, $sanitized['border_radius'] ) );

        $valid_fonts              = array( 'sans-serif', 'serif', 'humanist', 'monospace', 'slab', 'system' );
        $sanitized['font_family'] = in_array( $input['font_family'] ?? '', $valid_fonts, true )
                                        ? $input['font_family'] : $defaults['font_family'];

        $sanitized['enable_schema'] = ! empty( $input['enable_schema'] );

        $valid_schema_types       = array( 'CreativeWork', 'ScholarlyArticle', 'Article' );
        $sanitized['schema_type'] = in_array( $input['schema_type'] ?? '', $valid_schema_types, true )
                                        ? $input['schema_type'] : $defaults['schema_type'];

        $sanitized['custom_css_class'] = sanitize_html_class( $input['custom_css_class'] ?? '' );
        $sanitized['hover_effect']     = ! empty( $input['hover_effect'] );

        return $sanitized;
    }

    public function render_settings_page() {
        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }

        $tabs = array(
            'appearance' => __( 'Appearance', 'paulus' ),
            'schema'     => __( 'Schema', 'paulus' ),
            'advanced'   => __( 'Advanced', 'paulus' ),
            'usage'      => __( 'Usage', 'paulus' ),
        );

        $active_tab = 'appearance';
        if ( isset( $_GET['tab'] ) ) {
            $requested = sanitize_key( wp_unslash( $_GET['tab'] ) );
            if ( array_key_exists( $requested, $tabs ) ) {
                $active_tab = $requested;
            }
        }

        include PAULUS_ABSTRACT_BOX_DIR . 'templates/admin-settings.php';
    }

    /* ── Card renderer helpers ────────────────────────────────────── */

    /**
     * Render a setting row as a flex card.
     *
     * @param string $label       Field label.
     * @param string $description Optional helper text (plain text, will be escaped).
     * @param string $control_html Already-escaped HTML for the control.
     * @param bool   $stacked     If true, control sits below label instead of inline-right.
     */
    private function render_card( $label, $description, $control_html, $stacked = false ) {
        $modifier = $stacked ? ' paulus-ab-field-card--stacked' : '';
        echo '<div class="paulus-ab-field-card' . esc_attr( $modifier ) . '">';
        echo '<div class="paulus-ab-field__meta">';
        echo '<span class="paulus-ab-field__label">' . esc_html( $label ) . '</span>';
        if ( $description ) {
            echo '<span class="paulus-ab-field__description">' . esc_html( $description ) . '</span>';
        }
        echo '</div>';
        echo '<div class="paulus-ab-field__control">' . $control_html . '</div>';
        echo '</div>';
    }

    /**
     * Render a toggle switch control.
     * Returns safe HTML — the markup is static, user value only affects the
     * checked attribute which is rendered via checked().
     *
     * @param string $name    options array key.
     * @param bool   $checked Current value.
     * @param string $label   The field label, as the accessible name.
     * @return string
     */
    private function toggle( $name, $checked, $label = '' ) {
        ob_start();
        ?>
        <label class="paulus-ab-toggle">
            <input type="checkbox"
                   name="paulus_abstract_box[<?php echo esc_attr( $name ); ?>]"
                   value="1"
                   aria-label="<?php echo esc_attr( $label ); ?>"
                   <?php checked( $checked ); ?> />
            <span class="paulus-ab-toggle__track" aria-hidden="true"></span>
        </label>
        <?php
        return ob_get_clean();
    }

    /* ── Tab: Appearance ──────────────────────────────────────────── */

    public function render_appearance_tab() {
        $opts = Paulus_Abstract_Box_Helpers::get_options();
        settings_fields( 'paulus_abstract_box_group' );
        ?>

        <p class="paulus-ab-section-label"><?php esc_html_e( 'Layout', 'paulus' ); ?></p>

        <?php
        /* Box Style — visual selector with 7 styles */
        ob_start();
        $style_opts = array(
            'modern'    => array(
                'label' => __( 'Modern', 'paulus' ),
                'sub'   => __( 'Gradient · left bar · shadow', 'paulus' ),
            ),
            'academic'  => array(
                'label' => __( 'Academic', 'paulus' ),
                'sub'   => __( 'Flat · dotted border · uppercase', 'paulus' ),
            ),
            'minimal'   => array(
                'label' => __( 'Minimal', 'paulus' ),
                'sub'   => __( 'White · top accent line · clean', 'paulus' ),
            ),
            'card'      => array(
                'label' => __( 'Card', 'paulus' ),
                'sub'   => __( 'Elevated · full border · shadow', 'paulus' ),
            ),
            'ruled'     => array(
                'label' => __( 'Ruled', 'paulus' ),
                'sub'   => __( 'Thick left bar · title rule', 'paulus' ),
            ),
            'editorial' => array(
                'label' => __( 'Editorial', 'paulus' ),
                'sub'   => __( 'Solid full border · flat · no shadow', 'paulus' ),
            ),
            'summary'   => array(
                'label' => __( 'Summary', 'paulus' ),
                'sub'   => __( 'Tinted background · no border · rounded', 'paulus' ),
            ),
            'bulletin'  => array(
                'label' => __( 'Bulletin', 'paulus' ),
                'sub'   => __( 'Full border · diagonal stripe accent', 'paulus' ),
            ),
        );

        // Normalise legacy saved value for selected state.
        $saved_style = $opts['style'];
        if ( 'default' === $saved_style ) { $saved_style = 'modern'; }
        if ( 'custom'  === $saved_style ) { $saved_style = 'academic'; }

        echo '<div class="paulus-ab-visual-selector paulus-ab-visual-selector--8col">';
        foreach ( $style_opts as $val => $opt ) {
            $checked = ( $saved_style === $val );
            ?>
            <label class="paulus-ab-visual-option">
                <input type="radio"
                       name="paulus_abstract_box[style]"
                       value="<?php echo esc_attr( $val ); ?>"
                       <?php checked( $checked ); ?> />
                <span class="paulus-ab-visual-option__card">
                    <span class="paulus-ab-style-preview paulus-ab-style-preview--<?php echo esc_attr( $val ); ?>" aria-hidden="true">
                        <span class="paulus-ab-style-preview__title"></span>
                        <span class="paulus-ab-style-preview__line"></span>
                        <span class="paulus-ab-style-preview__line paulus-ab-style-preview__line--short"></span>
                    </span>
                    <span class="paulus-ab-visual-option__label"><?php echo esc_html( $opt['label'] ); ?></span>
                    <span class="paulus-ab-visual-option__sub"><?php echo esc_html( $opt['sub'] ); ?></span>
                </span>
            </label>
            <?php
        }
        echo '</div>';
        $style_html = ob_get_clean();
        $this->render_card(
            __( 'Box Style', 'paulus' ),
            __( 'Choose the visual style of the abstract box.', 'paulus' ),
            $style_html,
            true
        );

        /* Use Theme CSS toggle */
        $this->render_card(
            __( 'Use Theme CSS', 'paulus' ),
            __( 'Leave out the styles of the box and rely on the CSS of the theme.', 'paulus' ),
            $this->toggle( 'use_theme_css', $opts['use_theme_css'], __( 'Use Theme CSS', 'paulus' ) )
        );

        ?>
        <p class="paulus-ab-section-label"><?php esc_html_e( 'Colours', 'paulus' ); ?></p>
        <?php

        /* Colour presets */
        ob_start();
        ?>
        <div class="paulus-abstract-box-presets">
            <button type="button" class="button paulus-abstract-box-preset-btn" data-preset="default"><?php esc_html_e( 'Default', 'paulus' ); ?></button>
            <button type="button" class="button paulus-abstract-box-preset-btn" data-preset="dark"><?php esc_html_e( 'Dark', 'paulus' ); ?></button>
            <button type="button" class="button paulus-abstract-box-preset-btn" data-preset="sepia"><?php esc_html_e( 'Sepia', 'paulus' ); ?></button>
            <button type="button" class="button paulus-abstract-box-preset-btn" data-preset="ocean"><?php esc_html_e( 'Ocean', 'paulus' ); ?></button>
            <button type="button" class="button paulus-abstract-box-preset-btn" data-preset="forest"><?php esc_html_e( 'Forest', 'paulus' ); ?></button>
            <button type="button" class="button paulus-abstract-box-preset-btn" data-preset="rose"><?php esc_html_e( 'Rose', 'paulus' ); ?></button>
            <button type="button" class="button paulus-abstract-box-preset-btn" data-preset="midnight"><?php esc_html_e( 'Midnight', 'paulus' ); ?></button>
            <button type="button" class="button paulus-abstract-box-preset-btn" data-preset="sand"><?php esc_html_e( 'Sand', 'paulus' ); ?></button>
        </div>
        <?php
        $presets_html = ob_get_clean();
        $this->render_card(
            __( 'Colour Presets', 'paulus' ),
            __( 'Apply a pre-configured palette to all colour fields at once.', 'paulus' ),
            $presets_html,
            true
        );

        /* All five colour pickers — one compact card */
        $color_fields = array(
            'title_color'  => __( 'Title', 'paulus' ),
            'text_color'   => __( 'Body Text', 'paulus' ),
            'bg_color'     => __( 'Background Start', 'paulus' ),
            'bg_color_end' => __( 'Background End', 'paulus' ),
            'accent_color' => __( 'Accent', 'paulus' ),
            'bullet_color' => __( 'Bullet Dots', 'paulus' ),
            'stripe_color' => __( 'Bulletin Stripe', 'paulus' ),
        );
        ?>
        <div class="paulus-ab-info-card paulus-ab-colour-grid">
            <?php foreach ( $color_fields as $key => $label ) : ?>
            <div class="paulus-ab-colour-row">
                <label class="paulus-ab-colour-row__label"
                       for="paulus-ab-color-<?php echo esc_attr( $key ); ?>">
                    <?php echo esc_html( $label ); ?>
                </label>
                <input type="text"
                       id="paulus-ab-color-<?php echo esc_attr( $key ); ?>"
                       name="paulus_abstract_box[<?php echo esc_attr( $key ); ?>]"
                       value="<?php echo esc_attr( $opts[ $key ] ); ?>"
                       class="paulus-abstract-box-color-picker"
                       data-default-color="<?php echo esc_attr( Paulus_Abstract_Box_Helpers::get_defaults()[ $key ] ); ?>" />
            </div>
            <?php endforeach; ?>
        </div>

        <p class="paulus-ab-section-label"><?php esc_html_e( 'Typography & Shape', 'paulus' ); ?></p>

        <!-- Border Radius + Font Family — one compact card -->
        <div class="paulus-ab-info-card paulus-ab-typo-grid">
            <div class="paulus-ab-typo-row">
                <label class="paulus-ab-typo-row__label" for="paulus-ab-border-radius">
                    <?php esc_html_e( 'Border Radius', 'paulus' ); ?>
                    <span class="paulus-ab-typo-row__hint"><?php esc_html_e( '0–50 px', 'paulus' ); ?></span>
                </label>
                <div class="paulus-ab-typo-row__control">
                    <input type="number"
                           id="paulus-ab-border-radius"
                           name="paulus_abstract_box[border_radius]"
                           value="<?php echo esc_attr( $opts['border_radius'] ); ?>"
                           min="0" max="50" step="1"
                           class="small-text" />
                    <span class="paulus-ab-unit">px</span>
                </div>
            </div>
            <div class="paulus-ab-typo-row paulus-ab-typo-row--bordered">
                <label class="paulus-ab-typo-row__label" for="paulus-ab-font-family">
                    <?php esc_html_e( 'Font Family', 'paulus' ); ?>
                </label>
                <div class="paulus-ab-typo-row__control">
                    <?php
                    $font_options = array(
                        'sans-serif' => __( 'Sans-Serif (Modernist)', 'paulus' ),
                        'serif'      => __( 'Serif (Traditional)', 'paulus' ),
                        'humanist'   => __( 'Humanist Sans', 'paulus' ),
                        'monospace'  => __( 'Monospace', 'paulus' ),
                        'slab'       => __( 'Slab Serif (Academic)', 'paulus' ),
                        'system'     => __( 'System Default', 'paulus' ),
                    );
                    ?>
                    <select name="paulus_abstract_box[font_family]" id="paulus-ab-font-family">
                        <?php foreach ( $font_options as $val => $lbl ) : ?>
                            <option value="<?php echo esc_attr( $val ); ?>" <?php selected( $opts['font_family'], $val ); ?>>
                                <?php echo esc_html( $lbl ); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        <?php

        /* ── Getting Started ─────────────────────────────────────── */
        ?>
        <p class="paulus-ab-section-label"><?php esc_html_e( 'Getting Started', 'paulus' ); ?></p>
        <div class="paulus-ab-info-card">
            <ol class="paulus-ab-usage-steps">
                <li><?php esc_html_e( 'Set your colours, font, and style above and save.', 'paulus' ); ?></li>
                <li><?php esc_html_e( 'Insert the Abstract Box block from the block inserter, or paste the shortcode into any post or page.', 'paulus' ); ?></li>
                <li><?php esc_html_e( 'Override colours per-instance via the block inspector or shortcode attributes — see the Usage tab for the full reference.', 'paulus' ); ?></li>
            </ol>
        </div>

        <p class="paulus-ab-section-label"><?php esc_html_e( 'Box Style Reference', 'paulus' ); ?></p>
        <div class="paulus-ab-info-card">
            <div class="paulus-ab-style-comparison paulus-ab-style-comparison--3col">
                <div class="paulus-ab-style-card">
                    <h4><?php esc_html_e( 'Modern', 'paulus' ); ?></h4>
                    <p><?php esc_html_e( 'Gradient background, left accent bar, soft shadow.', 'paulus' ); ?></p>
                </div>
                <div class="paulus-ab-style-card">
                    <h4><?php esc_html_e( 'Academic', 'paulus' ); ?></h4>
                    <p><?php esc_html_e( 'Flat background, dotted border, uppercase spaced title.', 'paulus' ); ?></p>
                </div>
                <div class="paulus-ab-style-card">
                    <h4><?php esc_html_e( 'Minimal', 'paulus' ); ?></h4>
                    <p><?php esc_html_e( 'White background, single top accent line, no shadow.', 'paulus' ); ?></p>
                </div>
                <div class="paulus-ab-style-card">
                    <h4><?php esc_html_e( 'Card', 'paulus' ); ?></h4>
                    <p><?php esc_html_e( 'Elevated white card, full border, strong shadow.', 'paulus' ); ?></p>
                </div>
                <div class="paulus-ab-style-card">
                    <h4><?php esc_html_e( 'Ruled', 'paulus' ); ?></h4>
                    <p><?php esc_html_e( 'Thick left bar, hairline rule under the title.', 'paulus' ); ?></p>
                </div>
                <div class="paulus-ab-style-card">
                    <h4><?php esc_html_e( 'Editorial', 'paulus' ); ?></h4>
                    <p><?php esc_html_e( 'Solid border on all sides, flat white background, no shadow.', 'paulus' ); ?></p>
                </div>
                <div class="paulus-ab-style-card">
                    <h4><?php esc_html_e( 'Summary', 'paulus' ); ?></h4>
                    <p><?php esc_html_e( 'Soft tinted background, no border, generous rounded corners.', 'paulus' ); ?></p>
                </div>
            </div>
        </div>
        <?php
    }

    /* ── Tab: Schema ──────────────────────────────────────────────── */

    public function render_schema_tab() {
        $opts = Paulus_Abstract_Box_Helpers::get_options();
        settings_fields( 'paulus_abstract_box_group' );

        ?>
        <p class="paulus-ab-section-label"><?php esc_html_e( 'Structured Data', 'paulus' ); ?></p>
        <?php

        $this->render_card(
            __( 'Enable Schema Output', 'paulus' ),
            __( 'Output schema.org JSON-LD structured data in the page head.', 'paulus' ),
            $this->toggle( 'enable_schema', $opts['enable_schema'], __( 'Enable Schema Output', 'paulus' ) )
        );

        ob_start();
        ?>
        <select name="paulus_abstract_box[schema_type]" id="paulus-ab-schema-type">
            <option value="CreativeWork" <?php selected( $opts['schema_type'], 'CreativeWork' ); ?>>CreativeWork</option>
            <option value="ScholarlyArticle" <?php selected( $opts['schema_type'], 'ScholarlyArticle' ); ?>>ScholarlyArticle</option>
            <option value="Article" <?php selected( $opts['schema_type'], 'Article' ); ?>>Article</option>
        </select>
        <?php
        $this->render_card(
            __( 'Schema Type', 'paulus' ),
            __( 'CreativeWork is recommended to avoid conflicts with SEO graphs.', 'paulus' ),
            ob_get_clean()
        );
    }

    /* ── Tab: Advanced ────────────────────────────────────────────── */

    public function render_advanced_tab() {
        $opts = Paulus_Abstract_Box_Helpers::get_options();
        settings_fields( 'paulus_abstract_box_group' );

        ?>
        <p class="paulus-ab-section-label"><?php esc_html_e( 'Output', 'paulus' ); ?></p>
        <?php

        $this->render_card(
            __( 'Enable the Abstract box', 'paulus' ),
            __( 'On: the [abstract] shortcode and block draw the box, with its styles and structured data. Off: they print their text without it.', 'paulus' ),
            $this->toggle( 'enabled', $opts['enabled'], __( 'Enable the Abstract box', 'paulus' ) )
        );

        ob_start();
        ?>
        <input type="text"
               name="paulus_abstract_box[custom_css_class]"
               value="<?php echo esc_attr( $opts['custom_css_class'] ); ?>"
               class="regular-text"
               placeholder="<?php esc_attr_e( 'e.g. my-abstract', 'paulus' ); ?>" />
        <?php
        $this->render_card(
            __( 'Custom CSS Class', 'paulus' ),
            __( 'Add an extra CSS class to every abstract box for targeted theme styling.', 'paulus' ),
            ob_get_clean()
        );

        $this->render_card(
            __( 'Hover Effect', 'paulus' ),
            __( 'Enable a subtle lift-and-shadow on hover (desktop only).', 'paulus' ),
            $this->toggle( 'hover_effect', $opts['hover_effect'], __( 'Hover Effect', 'paulus' ) )
        );

        /* ── CSS class reference ─────────────────────────────────── */
        ?>
        <p class="paulus-ab-section-label"><?php esc_html_e( 'CSS Class Reference', 'paulus' ); ?></p>
        <div class="paulus-ab-info-card">
            <table class="paulus-ab-usage-table">
                <thead>
                    <tr>
                        <th><?php esc_html_e( 'Class', 'paulus' ); ?></th>
                        <th><?php esc_html_e( 'Selects', 'paulus' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><code>.paulus-abstract-box</code></td>
                        <td><?php esc_html_e( 'Outer container of every abstract box.', 'paulus' ); ?></td>
                    </tr>
                    <tr>
                        <td><code>.paulus-abstract-box__title</code></td>
                        <td><?php esc_html_e( 'Title heading inside the box.', 'paulus' ); ?></td>
                    </tr>
                    <tr>
                        <td><code>.paulus-abstract-box__subtitle</code></td>
                        <td><?php esc_html_e( 'Optional subtitle line.', 'paulus' ); ?></td>
                    </tr>
                    <tr>
                        <td><code>.paulus-abstract-box__content</code></td>
                        <td><?php esc_html_e( 'Body text area inside the box.', 'paulus' ); ?></td>
                    </tr>
                    <tr>
                        <td><code>.paulus-abstract-box--custom</code></td>
                        <td><?php esc_html_e( 'Present when Academic style is active. Target this for Custom-only rules.', 'paulus' ); ?></td>
                    </tr>
                </tbody>
            </table>
            <p class="paulus-ab-usage-note"><?php esc_html_e( 'Enable "Use Theme CSS" on the Appearance tab to leave out the styles of the box entirely — CSS custom properties (--paulus-ab-title-color etc.) are still injected so your theme can reference them.', 'paulus' ); ?></p>
        </div>
        <?php
    }

    /* ── Hidden preservation fields for inactive tabs ─────────────── */

    public function hidden_fields_for_inactive_tabs( $active_tab ) {
        $options  = Paulus_Abstract_Box_Helpers::get_options();
        $defaults = Paulus_Abstract_Box_Helpers::get_defaults();

        $tab_keys = array(
            'appearance' => array( 'style', 'use_theme_css', 'title_color', 'text_color', 'bg_color', 'bg_color_end', 'accent_color', 'bullet_color', 'stripe_color', 'border_radius', 'font_family' ),
            'schema'     => array( 'enable_schema', 'schema_type' ),
            'advanced'   => array( 'enabled', 'custom_css_class', 'hover_effect' ),
        );

        foreach ( $tab_keys as $tab => $keys ) {
            if ( $tab === $active_tab ) {
                continue;
            }
            foreach ( $keys as $key ) {
                $value = isset( $options[ $key ] ) ? $options[ $key ] : ( $defaults[ $key ] ?? '' );

                if ( is_bool( $value ) ) {
                    if ( $value ) {
                        echo '<input type="hidden" name="paulus_abstract_box[' . esc_attr( $key ) . ']" value="1" />';
                    }
                    continue;
                }

                echo '<input type="hidden" name="paulus_abstract_box[' . esc_attr( $key ) . ']" value="' . esc_attr( $value ) . '" />';
            }
        }
    }

    /* ── Live preview renderer ────────────────────────────────────── */

    public function render_preview() {
        $options = Paulus_Abstract_Box_Helpers::get_options();

        $style_map = array(
            'modern'    => 'paulus-abstract-box--modern',
            'academic'  => 'paulus-abstract-box--academic',
            'minimal'   => 'paulus-abstract-box--minimal',
            'card'      => 'paulus-abstract-box--card',
            'ruled'     => 'paulus-abstract-box--ruled',
            'editorial' => 'paulus-abstract-box--editorial',
            'summary'   => 'paulus-abstract-box--summary',
            'bulletin'  => 'paulus-abstract-box--bulletin',
            'default'   => '',
            'custom'    => 'paulus-abstract-box--academic',
        );
        $modifier = $style_map[ $options['style'] ] ?? '';

        $classes  = 'paulus-abstract-box';
        if ( $modifier ) {
            $classes .= ' ' . $modifier;
        }

        $font_stack = Paulus_Abstract_Box_Helpers::font_stack( $options['font_family'] );
        $radius     = absint( $options['border_radius'] );

        $css_vars  = '--paulus-ab-bg-color: '     . sanitize_hex_color( $options['bg_color'] )     . '; ';
        $css_vars .= '--paulus-ab-bg-color-end: ' . sanitize_hex_color( $options['bg_color_end'] ) . '; ';
        $css_vars .= '--paulus-ab-accent-color: ' . sanitize_hex_color( $options['accent_color'] ) . '; ';
        if ( ! empty( $options['bullet_color'] ) ) {
            $css_vars .= '--paulus-ab-bullet-color: ' . sanitize_hex_color( $options['bullet_color'] ) . '; ';
        }
        if ( ! empty( $options['stripe_color'] ) ) {
            $css_vars .= '--paulus-ab-stripe-color: ' . sanitize_hex_color( $options['stripe_color'] ) . '; ';
        }
        $css_vars .= '--paulus-ab-title-color: '  . sanitize_hex_color( $options['title_color'] )  . '; ';
        $css_vars .= '--paulus-ab-text-color: '   . sanitize_hex_color( $options['text_color'] )   . '; ';
        $css_vars .= '--paulus-ab-border-radius: ' . $radius . 'px; ';
        $css_vars .= '--paulus-ab-font-family: '   . $font_stack . ';';

        $html  = '<div id="paulus-ab-live-preview" class="' . esc_attr( $classes ) . '" style="' . esc_attr( $css_vars ) . '">';
        $html .= '<div class="paulus-abstract-box__title">' . esc_html__( 'Abstract', 'paulus' ) . '</div>';
        $html .= '<div class="paulus-abstract-box__subtitle">' . esc_html__( 'Section 1.1', 'paulus' ) . '</div>';
        $html .= '<div class="paulus-abstract-box__content">';
        $html .= '<p>' . esc_html__( 'This is a live preview of the abstract box. Changes to style, colours, font, and border radius are reflected here immediately without saving.', 'paulus' ) . '</p>';
        $html .= '</div>';
        $html .= '</div>';

        return $html;
    }
}
