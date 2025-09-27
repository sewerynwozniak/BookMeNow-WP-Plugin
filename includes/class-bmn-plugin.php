<?php
if ( ! defined( 'ABSPATH' ) ) exit;

class BMN_Plugin {

    public function run() {
        // Load admin functionality
        if ( is_admin() ) {
            new BMN_Admin();
        }
    }
}
