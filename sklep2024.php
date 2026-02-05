<?php
/**
 * Plugin Name: Serseo MocnyOpal Hero
 * Description: Interfejs HERO: Selektor ton, przyciski zakupu.
 * Version: 2.0
 * Author: Serseo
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
            <button type="button" class="qty-btn minus" onclick="changeTons(-1)">−</button>
            <div class="qty-display">
                <span id="display_ton_val">1</span> <span id="display_ton_txt">TONA</span>
            </div>
            <button type="button" class="qty-btn plus" onclick="changeTons(1)">+</button>
            <input type="hidden" id="input_ton_val" value="1">
        </div>
    </div>
    
    <script>
    function changeTons(delta) {
        let input = document.getElementById('input_ton_val');
        let val = parseInt(input.value) + delta;
        if(val < 1) val = 1;
        if(val > 20) val = 20; // Limit górny (opcjonalnie)
        
        input.value = val;
        document.getElementById('display_ton_val').innerText = val;
        
        // Odmiana słowa TONA
        let label = 'TON';
        if(val === 1) label = 'TONA';
        else if(val >= 2 && val <= 4) label = 'TONY';
        
        document.getElementById('display_ton_txt').innerText = label;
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
    ob_start(); ?>
    <button onclick="buyTons()" class="serseo-btn-buy">KUP TERAZ</button>
    <script>
    function buyTons() {
        let qty = document.getElementById('input_ton_val').value;
        // Przekierowanie do logiki buy_now
        window.location.href = "<?php echo home_url('/?serseo_buy=1&pid='.SERSEO_ID_TONA.'&qty='); ?>" + qty;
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
    $url = home_url('/?serseo_buy=1&pid=' . SERSEO_ID_WOREK . '&qty=1');
    return '<a href="'.$url.'" class="serseo-link-test">Worek 25 kg na <u>test</u><br />przekonaj się o&nbsp;jakości<br /><strong>Zamów - 90 zł.</strong></a>
    <style>.serseo-link-test { display:block; text-align:center; margin-top:0px; color: #000; text-decoration: none; }</style>';
});

// 4. LOGIKA PRZEKIEROWANIA (BEZ KOSZYKA)
add_action('template_redirect', function() {
    if(isset($_GET['serseo_buy'])) {
        $pid = intval($_GET['pid']);
        $qty = intval($_GET['qty']);
        
        if($pid && $qty) {
            WC()->cart->empty_cart();
            WC()->cart->add_to_cart($pid, $qty);
            wp_redirect(wc_get_checkout_url());
            exit;
        }
    }
});