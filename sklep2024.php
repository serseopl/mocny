<?php
/**
 * Plugin Name: sklep2024
 * Description: Interfejs HERO: Selektor ton, przyciski zakupu.
 * Version: 2.0
 * Author: Serseo
 * 
 * Security features:
 * - WooCommerce activation check
 * - Parameter validation with sane ranges
 * - CSRF protection via nonces
 * - Scoped JavaScript functions to avoid collisions
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// KONFIGURACJA ID PRODUKTÓW
define( 'SERSEO_ID_TONA', 69 );
define( 'SERSEO_ID_WOREK', 77 );

// 1. SHORTCODE: SELEKTOR ILOŚCI TON [- 1 TONA +]
add_shortcode( 'serseo_ilosc_ton', function() {
    ob_start(); ?>
    <div class="serseo-hero-wrapper">
        <div class="serseo-qty-selector">
            <button type="button" class="qty-btn minus" onclick="serseo_changeTons(-1)">−</button>
            <div class="qty-display">
                <span id="serseo_display_ton_val">1</span> <span id="serseo_display_ton_txt">TONA</span>
            </div>
            <button type="button" class="qty-btn plus" onclick="serseo_changeTons(1)">+</button>
            <input type="hidden" id="serseo_input_ton_val" value="1">
        </div>
    </div>
    
    <script>
    function serseo_changeTons(delta) {
        let input = document.getElementById('serseo_input_ton_val');
        let val = parseInt(input.value) + delta;
        if(val < 1) val = 1;
        if(val > 20) val = 20; // Limit górny (opcjonalnie)
        
        input.value = val;
        document.getElementById('serseo_display_ton_val').innerText = val;
        
        // Odmiana słowa TONA
        let label = 'TON';
        if(val === 1) label = 'TONA';
        else if(val >= 2 && val <= 4) label = 'TONY';
        
        document.getElementById('serseo_display_ton_txt').innerText = label;
    }
    </script>

    <style>
        .serseo-qty-selector {
            display: flex; align-items: center; justify-content: space-between;
            background: #fff; border: 2px solid #000; border-radius: 50px;
            width: 200px; padding: 5px; margin: 0 auto;
        }
        .qty-btn {
            width: 40px; height: 40px; border-radius: 50%; border: none;
            background: #000; color: #fff; font-size: 20px; cursor: pointer;
        }
        .qty-display { font-weight: bold; font-size: 18px; }
    </style>
    <?php return ob_get_clean();
});

// 2. SHORTCODE: PRZYCISK "KUP TERAZ" (TONY)
add_shortcode( 'serseo_kup_tony', function() {
    // Generate nonce for CSRF protection
    $nonce = wp_create_nonce('serseo_buy_action');
    ob_start(); ?>
    <button onclick="serseo_buyTons()" class="serseo-btn-buy">KUP TERAZ</button>
    <script>
    function serseo_buyTons() {
        let qty = document.getElementById('serseo_input_ton_val').value;
        // Przekierowanie do logiki buy_now z nonce
        window.location.href = "<?php echo home_url('/?serseo_buy=1&pid='.SERSEO_ID_TONA.'&_wpnonce='.$nonce.'&qty='); ?>" + qty;
    }
    </script>
    <style>
        .serseo-btn-buy {
            background: #ff6600; color: white; padding: 15px 30px; 
            border: none; border-radius: 10px; font-size: 18px; font-weight: bold;
            width: 100%; cursor: pointer; margin-top: 10px;
        }
    </style>
    <?php return ob_get_clean();
});

// 3. SHORTCODE: PRZYCISK "KUP 1 WOREK"
add_shortcode( 'serseo_kup_worek', function() {
    // Generate nonce for CSRF protection
    $nonce = wp_create_nonce('serseo_buy_action');
    $url = home_url('/?serseo_buy=1&pid=' . SERSEO_ID_WOREK . '&qty=1&_wpnonce=' . $nonce);
    return '<a href="'.$url.'" class="serseo-link-test">Worek 25 kg na <u>test</u><br />przekonaj się o&nbsp;jakości<br /><strong>Zamów - 90 zł.</strong></a>
    <style>.serseo-link-test { display:block; text-align:center; margin-top:0px; color: #000; text-decoration: none; }</style>';
});

// 4. LOGIKA PRZEKIEROWANIA (BEZ KOSZYKA)
add_action('template_redirect', function() {
    if(isset($_GET['serseo_buy'])) {
        // Check if WooCommerce is active
        if ( ! function_exists('WC') || ! WC() ) {
            wp_die('WooCommerce is not active. Please install and activate WooCommerce.', 'WooCommerce Required', array('response' => 503));
            return;
        }
        
        // Verify nonce for CSRF protection
        if ( ! isset($_GET['_wpnonce']) || ! wp_verify_nonce($_GET['_wpnonce'], 'serseo_buy_action') ) {
            wp_die('Security check failed. Please try again.', 'Security Error', array('response' => 403));
            return;
        }
        
        // Validate and sanitize parameters
        $pid = isset($_GET['pid']) ? intval($_GET['pid']) : 0;
        $qty = isset($_GET['qty']) ? intval($_GET['qty']) : 0;
        
        // Enforce sane ranges
        if ($pid <= 0) {
            wp_die('Invalid product ID.', 'Invalid Request', array('response' => 400));
            return;
        }
        
        if ($qty < 1 || $qty > 999) {
            wp_die('Invalid quantity. Please choose between 1 and 999.', 'Invalid Request', array('response' => 400));
            return;
        }
        
        // Proceed with cart operations
        WC()->cart->empty_cart();
        WC()->cart->add_to_cart($pid, $qty);
        wp_redirect(wc_get_checkout_url());
        exit;
    }
});
