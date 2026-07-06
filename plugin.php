<?php
/*
Plugin Name: Capital Admin Interface
Plugin URI: https://github.com/SachinSAgrawal/YOURLS-Capital-Admin-Int
Description: Fixes the lowercase "i" in "Admin interface" to avoid inconsistencies
Version: 1.0
Author: Sachin Agrawal
Author URI: https://sachinsagrawal.github.io/
*/

// No direct call
if ( !defined( 'YOURLS_ABSPATH' ) ) die();

// Hook into the footer to inject the JavaScript
yourls_add_action( 'html_footer', 'capitalize_admin_interface_ui' );

function capitalize_admin_interface_ui() {
    ?>
    <script type="text/javascript">
    $(document).ready(function() {
        // Iterate through all text nodes to safely replace the text without breaking HTML tags
        $('body *').contents().filter(function() {
            return this.nodeType === Node.TEXT_NODE && this.nodeValue.includes('Admin interface');
        }).each(function() {
            this.nodeValue = this.nodeValue.replace('Admin interface', 'Admin Interface');
        });
    });
    </script>
    <?php
}