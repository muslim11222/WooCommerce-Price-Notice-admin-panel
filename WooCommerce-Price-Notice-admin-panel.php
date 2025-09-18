<?php 

/**
 * Plugin Name: WooCommerce Price Notice admin panel
 * Description: Admin panel for WooCommerce Price Notice plugin
 * Version: 1.0
 * Author: Muslim khan
 * Author URI: https://profiles.wordpress.org/muslimkhan1996
 * License: GPL2
 * Text Domain: woo-price-notice
 * Domain Path: /languages
 * WC requires at least: 3.0
 * WC tested up to: 7.5
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Tags: woocommerce, price notice, admin panel
 * Requires PHP: 7.0
 * Requires at least: 5.0
 */

if( ! defined( 'ABSPATH') ) {
     exit; // Exit if accessed directly
}

class WooCommerce_Price_Notice_admin_panel {

     public function __construct() {
          add_action( 'admin_menu', array( $this, 'price_notice_admin_menu' ) );
          add_action( 'admin_init', array( $this, 'register_settings' ) );

          //Frontend display HOOK
           add_filter( 'woocommerce_get_price_html', array($this, 'woocommerce_get_price_html_code'),20,2 );
     }


     //price_notice_admin_menu
     public function price_notice_admin_menu() {
          add_options_page(
               'Price Notice Settings',
               'price Notice',
               'manage_options',
               'price-notice-settings',
               array( $this, 'price_notice_settings_page' )

          );
     }


     //price_notice_settings_page
     public function price_notice_settings_page() {
          ?>

          <div class="wrap">
               <h1> <?php esc_html_e('WooCommerce Price Notice', 'woo-price-notice' ); ?> </h1>

               <form action="options.php" method="post">
                    <?php settings_fields('woo_price_notice_group'); ?>
                    <?php do_settings_sections('woo_price_notice_group'); ?>

                    <label for="price_notice_option_name"> <?php esc_html_e('Notice Text:', 'woo-price-notice') ?> </label>

                    <input type="text" name="price_notice_option_name" id="price_notice_option_name" value="<?php echo esc_attr( get_option('price_notice_option_name') ) ?>" class="regular-text">

                    <?php submit_button(); ?>
               </form>
          </div>


          

          <?php
     }


     //register_settings
     public function register_settings() {
          register_setting('woo_price_notice_group', 'price_notice_option_name', [ 'sanitize_callback' => 'sanitize_text_field']);
     }


     //woocommerce_get_price_html

     public function woocommerce_get_price_html_code( $price, $product ) {
          $notice = get_option('price_notice_option_name', '');
          if( !empty($notice) ) {
               $price .= '<br><span class="woo-price-notice" style="font-size:12px;color:#666;">' . esc_html( $notice ) . '</span>';
          }
          return $price;
     }
}

new WooCommerce_Price_Notice_admin_panel();


?>