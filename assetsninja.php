<?php
/*
Plugin Name: AssetsNinja
Plugin URI:
Description: Assets Management In Depth
Version: 1.0
Author: Aminah
License: GPLv2 or later
Text Domain: assetsninja
Domain Path: /languages/
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

// Define plugin constants
define( 'ASN_ASSETS_DIR', plugin_dir_url( __FILE__ ) . 'assets/' );
define( 'ASN_ASSETS_PUBLIC_DIR', ASN_ASSETS_DIR . 'public/' );
define( 'ASN_ASSETS_ADMIN_DIR', ASN_ASSETS_DIR . 'admin/' );
define( 'ASN_VERSION', time() ); // You can replace time() with a fixed version number for caching

class AssetsNinja {

    private $version;

    public function __construct() {
        $this->version = ASN_VERSION;

        // Load translations
        add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );

        // Load front-end assets
        add_action( 'wp_enqueue_scripts', array( $this, 'load_front_assets' ) );
    }

    /**
     * Enqueue front-end styles and scripts
     */
    public function load_front_assets() {
        // Styles
        wp_enqueue_style(
            'asn-main-css',
            ASN_ASSETS_PUBLIC_DIR . 'css/main.css',
            array(), // dependencies
            $this->version
        );

        // Scripts
        wp_enqueue_script(
            'asn-more-js',
            ASN_ASSETS_PUBLIC_DIR . 'js/more.js',
            array( 'jquery' ),
            $this->version,
            true
        );

        wp_enqueue_script(
            'asn-another-js',
            ASN_ASSETS_PUBLIC_DIR . 'js/another.js',
            array( 'jquery', 'asn-more-js' ),
            $this->version,
            true
        );

        wp_enqueue_script(
            'asn-main-js',
            ASN_ASSETS_PUBLIC_DIR . 'js/main.js',
            array( 'jquery', 'asn-another-js' ),
            $this->version,
            true
        );

        // Localize scripts
        wp_localize_script( 'asn-more-js', 'sitedata', array(
            'name' => 'lwhh',
            'url'  => 'https://learnwith.hasinhayder.com'
        ) );

        wp_localize_script( 'asn-more-js', 'moredata', array(
            'name' => 'LearnWithHasinHayder',
            'url'  => 'https://learnwith.hasinhayder.com/wp/'
        ) );

        wp_localize_script( 'asn-more-js', 'translations', array(
            'greetings' => __( 'Hello World', 'assetsninja' )
        ) );
    }

    /**
     * Load plugin text domain for translations
     */
    public function load_textdomain() {
        load_plugin_textdomain( 'assetsninja', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
    }
}

// Initialize plugin
new AssetsNinja();