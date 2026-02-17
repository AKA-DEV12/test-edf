<?php
/**
 * Solar Power Energy: Customizer
 *
 * @subpackage Solar Power Energy
 * @since 1.0
 */

function solar_power_energy_customize_register( $wp_customize ) {

    wp_enqueue_style('customizercustom_css', esc_url( get_template_directory_uri() ). '/inc/customizer/customizer.css');

    // Pro Section
    $wp_customize->add_section('solar_power_energy_pro', array(
        'title'    => __('SOLAR POWER PREMIUM', 'solar-power-energy'),
        'priority' => 1,
    ));
    $wp_customize->add_setting('solar_power_energy_pro', array(
        'default'           => null,
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control(new Solar_Power_Energy_Pro_Control($wp_customize, 'solar_power_energy_pro', array(
        'label'    => __('SOLAR POWER PREMIUM', 'solar-power-energy'),
        'section'  => 'solar_power_energy_pro',
        'settings' => 'solar_power_energy_pro',
        'priority' => 1,
    )));
}
add_action( 'customize_register', 'solar_power_energy_customize_register' );


define('SOLAR_POWER_ENERGY_PRO_LINK',__('https://www.ovationthemes.com/products/solar-energy-wordpress-theme','solar-power-energy'));

define('SOLAR_POWER_ENERGY_BUNDLE_BTN',__('https://www.ovationthemes.com/products/wordpress-bundle','solar-power-energy'));

/* Pro control */
if (class_exists('WP_Customize_Control') && !class_exists('Solar_Power_Energy_Pro_Control')):
    class Solar_Power_Energy_Pro_Control extends WP_Customize_Control{

    public function render_content(){?>
        <label style="overflow: hidden; zoom: 1;">
            <div class="col-md upsell-btn">
                <a href="<?php echo esc_url( SOLAR_POWER_ENERGY_PRO_LINK ); ?>" target="blank" class="btn btn-success btn"><?php esc_html_e('UPGRADE SOLAR POWER PREMIUM','solar-power-energy');?> </a>
            </div>
            <div class="col-md">
                <img class="solar_power_energy_img_responsive " src="<?php echo esc_url(get_template_directory_uri()); ?>/screenshot.png">
            </div>
            <div class="col-md">
                <ul style="padding-top:10px">
                    <li class="upsell-solar_power_energy"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Responsive Design', 'solar-power-energy');?> </li>                 
                    <li class="upsell-solar_power_energy"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Demo Importer', 'solar-power-energy');?> </li>
                    <li class="upsell-solar_power_energy"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Section Reordering', 'solar-power-energy');?> </li>
                    <li class="upsell-solar_power_energy"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Contact Page Template', 'solar-power-energy');?> </li>
                    <li class="upsell-solar_power_energy"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Multiple Blog Layouts', 'solar-power-energy');?> </li>
                    <li class="upsell-solar_power_energy"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Unlimited Color Options', 'solar-power-energy');?> </li>
                    <li class="upsell-solar_power_energy"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Cross Browser Support', 'solar-power-energy');?> </li>
                    <li class="upsell-solar_power_energy"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Detailed Documentation Included', 'solar-power-energy');?> </li>
                    <li class="upsell-solar_power_energy"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('WPML Compatible (Translation Ready)', 'solar-power-energy');?> </li>
                    <li class="upsell-solar_power_energy"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Woo-commerce Compatible', 'solar-power-energy');?> </li>
                    <li class="upsell-solar_power_energy"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Full Support', 'solar-power-energy');?> </li>
                    <li class="upsell-solar_power_energy"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('10+ Sections', 'solar-power-energy');?> </li>
                    <li class="upsell-solar_power_energy"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('SEO Friendly', 'solar-power-energy');?> </li>
                    <li class="upsell-solar_power_energy"> <div class="dashicons dashicons-yes"></div> <?php esc_html_e('Supper Fast', 'solar-power-energy');?> </li>
                </ul>
            </div>
            <div class="col-md upsell-btn upsell-btn-bottom">
                <a href="<?php echo esc_url( SOLAR_POWER_ENERGY_BUNDLE_BTN ); ?>" target="blank" class="btn btn-success btn"><?php esc_html_e('WP Theme Bundle (125+ Themes)','solar-power-energy');?> </a>
            </div>
        </label>
    <?php } }
endif;