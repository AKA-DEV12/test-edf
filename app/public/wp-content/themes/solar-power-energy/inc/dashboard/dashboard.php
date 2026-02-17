<?php

add_action( 'admin_menu', 'solar_power_energy_gettingstarted' );
function solar_power_energy_gettingstarted() {
	add_theme_page( esc_html__('Begin Installation', 'solar-power-energy'), esc_html__('Begin Installation', 'solar-power-energy'), 'edit_theme_options', 'solar-power-energy-guide-page', 'solar_power_energy_guide');
}

if ( ! defined( 'SOLAR_POWER_ENERGY_SUPPORT' ) ) {
define('SOLAR_POWER_ENERGY_SUPPORT',__('https://wordpress.org/support/theme/solar-power-energy/','solar-power-energy'));
}
if ( ! defined( 'SOLAR_POWER_ENERGY_REVIEW' ) ) {
define('SOLAR_POWER_ENERGY_REVIEW',__('https://wordpress.org/support/theme/solar-power-energy/reviews/','solar-power-energy'));
}
if ( ! defined( 'SOLAR_POWER_ENERGY_LIVE_DEMO' ) ) {
define('SOLAR_POWER_ENERGY_LIVE_DEMO',__('https://trial.ovationthemes.com/solar-power-energy/','solar-power-energy'));
}
if ( ! defined( 'SOLAR_POWER_ENERGY_BUY_PRO' ) ) {
define('SOLAR_POWER_ENERGY_BUY_PRO',__('https://www.ovationthemes.com/products/solar-energy-wordpress-theme','solar-power-energy'));
}
if ( ! defined( 'SOLAR_POWER_ENERGY_PRO_DOC' ) ) {
define('SOLAR_POWER_ENERGY_PRO_DOC',__('https://trial.ovationthemes.com/docs/ot-solar-power-energy-doc/','solar-power-energy'));
}
if ( ! defined( 'SOLAR_POWER_ENERGY_FREE_DOC' ) ) {
define('SOLAR_POWER_ENERGY_FREE_DOC',__('https://trial.ovationthemes.com/docs/ot-solar-power-energy-free-doc/','solar-power-energy'));
}
if ( ! defined( 'SOLAR_POWER_ENERGY_THEME_NAME' ) ) {
define('SOLAR_POWER_ENERGY_THEME_NAME',__('Premium Solar Power Energy Theme','solar-power-energy'));
}
if ( ! defined( 'SOLAR_POWER_ENERGY_BUNDLE_LINK' ) ) {
define('SOLAR_POWER_ENERGY_BUNDLE_LINK',__('https://www.ovationthemes.com/products/wordpress-bundle','solar-power-energy'));
}
/**
 * Theme Info Page
 */
function solar_power_energy_guide() {

	// Theme info
	$return = add_query_arg( array()) ;
	$theme = wp_get_theme( '' ); ?>

	<div class="getting-started__header">
		<div class="header-box-left">
			<h2><?php echo esc_html( $theme ); ?></h2>
			<p><?php esc_html_e('Version: ', 'solar-power-energy'); ?><?php echo esc_html($theme['Version']);?></p>
		</div>
		<div class="header-box-right">
			<div class="btn_box">
				<a class="button-primary" href="<?php echo esc_url( SOLAR_POWER_ENERGY_FREE_DOC ); ?>" target="_blank"><?php esc_html_e('Documentation', 'solar-power-energy'); ?></a>
				<a class="button-primary" href="<?php echo esc_url( SOLAR_POWER_ENERGY_SUPPORT ); ?>" target="_blank"><?php esc_html_e('Support', 'solar-power-energy'); ?></a>
				<a class="button-primary" href="<?php echo esc_url( SOLAR_POWER_ENERGY_REVIEW ); ?>" target="_blank"><?php esc_html_e('Review', 'solar-power-energy'); ?></a>
			</div>
		</div>
	</div>

	<div class="wrap getting-started">
		<div class="box-container">
			<div class="box-left-main">
				<div class="leftbox">
					<h3><?php esc_html_e('Documentation','solar-power-energy'); ?></h3>
					<p><?php $theme = wp_get_theme(); 
						echo wp_kses_post( apply_filters( 'description', esc_html( $theme->get( 'Description' ) ) ) );
					?></p>

					<h4><?php esc_html_e('Edit Your Site','solar-power-energy'); ?></h4>
					<p><?php esc_html_e('Now create your website with easy drag and drop powered by gutenburg.','solar-power-energy'); ?></p>
					<a class="button-primary" href="<?php echo esc_url( admin_url() . 'site-editor.php' ); ?>" target="_blank"><?php esc_html_e('Edit Your Site','solar-power-energy'); ?></a>

					<h4><?php esc_html_e('Visit Your Site','solar-power-energy'); ?></h4>
					<p><?php esc_html_e('To check your website click here','solar-power-energy'); ?></p>
					<a class="button-primary" href="<?php echo esc_url( home_url() ); ?>" target="_blank"><?php esc_html_e('Visit Your Site','solar-power-energy'); ?></a>

					<h4><?php esc_html_e('Theme Documentation','solar-power-energy'); ?></h4>
					<p><?php esc_html_e('Check the theme documentation to easily set up your website.','solar-power-energy'); ?></p>
					<a class="button-primary" href="<?php echo esc_url( SOLAR_POWER_ENERGY_FREE_DOC ); ?>" target="_blank"><?php esc_html_e('Documentation','solar-power-energy'); ?></a>
				</div>
       	</div>
			<div class="box-right-main">
				<h3><?php echo esc_html(SOLAR_POWER_ENERGY_THEME_NAME); ?></h3>
				<img class="solar_power_energy_img_responsive" style="width: 100%;" src="<?php echo esc_url( $theme->get_screenshot() ); ?>" />
				<div class="pro-links">
					<div class="pro-links-inner">
						<a class="button-primary livedemo" href="<?php echo esc_url( SOLAR_POWER_ENERGY_LIVE_DEMO ); ?>" target="_blank"><?php esc_html_e('Live Demo', 'solar-power-energy'); ?></a>
						<a class="button-primary buynow" href="<?php echo esc_url( SOLAR_POWER_ENERGY_BUY_PRO ); ?>" target="_blank"><?php esc_html_e('Buy Now', 'solar-power-energy'); ?></a>
						<a class="button-primary docs" href="<?php echo esc_url( SOLAR_POWER_ENERGY_PRO_DOC ); ?>" target="_blank"><?php esc_html_e('Documentation', 'solar-power-energy'); ?></a>
					</div>
						<a class="button-primary bundle-btn" href="<?php echo esc_url( SOLAR_POWER_ENERGY_BUNDLE_LINK ); ?>" target="_blank"><?php esc_html_e('WordPress Theme Bundle (125+ Themes at Just $99)', 'solar-power-energy'); ?></a>
				</div>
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
		</div>
	</div>

<?php }?>