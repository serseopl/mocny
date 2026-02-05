# Changes Summary for sklep2024.php v2.0

## Overview
This document summarizes the security and compatibility improvements made to `sklep2024.php` while maintaining backward compatibility with existing functionality.

## Key Improvements

### 1. Security Enhancements

#### CSRF Protection (Nonce Implementation)
- **Added**: WordPress nonce generation and verification
- **Location**: All three shortcodes now generate nonces
- **Verification**: `template_redirect` hook verifies nonce before processing
- **Impact**: Prevents Cross-Site Request Forgery attacks
- **Breaking Change**: ❌ No - nonces are generated automatically

#### WooCommerce Activation Check
- **Added**: Function existence check before using WooCommerce API
- **Code**: `if ( ! function_exists('WC') || ! WC() )`
- **Impact**: Prevents fatal errors when WooCommerce is deactivated
- **Error Handling**: Returns user-friendly error message with HTTP 503 status
- **Breaking Change**: ❌ No - graceful degradation

#### Parameter Validation
- **Added**: Strict validation for `pid` and `qty` parameters
- **Validations**:
  - Product ID (`pid`) must be a positive integer (> 0)
  - Quantity (`qty`) must be between 1 and 999
- **Error Handling**: Returns user-friendly error messages with appropriate HTTP status codes (400, 403, 503)
- **Breaking Change**: ⚠️ Minimal - rejects invalid requests that would have caused errors anyway

### 2. JavaScript Collision Prevention

#### Function Name Scoping
- **Changed**: All JavaScript functions now use `serseo_` prefix
  - `changeTons()` → `serseo_changeTons()`
  - `buyTons()` → `serseo_buyTons()`
- **Impact**: Prevents naming conflicts in Breakdance environments with multiple blocks
- **Breaking Change**: ❌ No - functions are called from inline onclick handlers

#### Element ID Scoping
- **Changed**: All HTML element IDs now use `serseo_` prefix
  - `input_ton_val` → `serseo_input_ton_val`
  - `display_ton_val` → `serseo_display_ton_val`
  - `display_ton_txt` → `serseo_display_ton_txt`
- **Impact**: Prevents ID conflicts when multiple instances are on the same page
- **Breaking Change**: ❌ No - IDs are only used internally within the plugin

### 3. Documentation

#### New Documentation File
- **Created**: `docs/sklep2024.md`
- **Content**: Comprehensive guide covering:
  - Plugin description and functionality
  - Requirements and dependencies
  - Configuration instructions (product IDs)
  - Shortcode usage with examples
  - URL parameter documentation
  - Security features explanation
  - Breakdance integration guide
  - CSS customization guide
  - Troubleshooting section
  - Changelog

#### Updated Code Comments
- **Added**: Security feature documentation in plugin header
- **Added**: Inline comments for nonce generation and validation

## Backward Compatibility

### ✅ Fully Compatible
- All three shortcodes work exactly as before
- Existing behavior is preserved:
  - Quantity selector range (1-20 tons)
  - Buy button functionality
  - Direct-to-checkout flow
  - Cart emptying before adding products
- CSS classes unchanged
- Product ID constants unchanged

### ⚠️ Minor Changes (Non-Breaking)
- URLs now include `_wpnonce` parameter (automatically handled)
- Invalid requests now return proper error messages instead of silently failing
- JavaScript functions use namespaced names (internal change only)

### ❌ No Breaking Changes
- Existing pages using the shortcodes will continue to work
- No need to update existing Breakdance blocks
- No changes to product IDs or configuration

## Testing Recommendations

### Manual Testing Checklist
- [ ] Test `[serseo_ilosc_ton]` shortcode displays correctly
- [ ] Test +/- buttons change quantity (1-20 range)
- [ ] Test `[serseo_kup_tony]` button redirects to checkout with correct quantity
- [ ] Test `[serseo_kup_worek]` link redirects to checkout with 1 bag
- [ ] Test that cart is emptied before adding products
- [ ] Test with WooCommerce deactivated (should show error message)
- [ ] Test with invalid product IDs (should show error message)
- [ ] Test with invalid quantity values (should show error message)
- [ ] Test multiple instances on the same page (Breakdance)

### Security Testing
- [ ] Verify nonce is generated and included in URLs
- [ ] Verify nonce validation blocks requests with invalid nonces
- [ ] Verify requests without WooCommerce active are handled gracefully
- [ ] Verify parameter validation blocks out-of-range values

## Migration Guide

### For Existing Installations
1. **Backup**: Make a backup of the current `sklep2024.php` file
2. **Update**: Replace with the new version
3. **No Configuration Changes**: Product IDs and constants remain the same
4. **No Page Updates**: Existing pages with shortcodes work as-is
5. **Test**: Perform basic testing as outlined above

### For New Installations
1. **Install WooCommerce**: Ensure WooCommerce is installed and active
2. **Configure Product IDs**: Update `SERSEO_ID_TONA` and `SERSEO_ID_WOREK` constants
3. **Add Shortcodes**: Use shortcodes in pages or Breakdance blocks
4. **Review Documentation**: Read `docs/sklep2024.md` for full usage guide

## Technical Details

### Security Implementation

#### Nonce Generation (per request)
```php
$nonce = wp_create_nonce('serseo_buy_action');
```

#### Nonce Verification (on redirect)
```php
if ( ! isset($_GET['_wpnonce']) || ! wp_verify_nonce($_GET['_wpnonce'], 'serseo_buy_action') ) {
    wp_die('Security check failed. Please try again.', 'Security Error', array('response' => 403));
    return;
}
```

#### Parameter Validation
```php
$pid = isset($_GET['pid']) ? intval($_GET['pid']) : 0;
$qty = isset($_GET['qty']) ? intval($_GET['qty']) : 0;

if ($pid <= 0) {
    wp_die('Invalid product ID.', 'Invalid Request', array('response' => 400));
    return;
}

if ($qty < 1 || $qty > 999) {
    wp_die('Invalid quantity. Please choose between 1 and 999.', 'Invalid Request', array('response' => 400));
    return;
}
```

## Files Changed

- `sklep2024.php` - Main plugin file with security improvements
- `docs/sklep2024.md` - New comprehensive documentation (Polish)
- `CHANGES.md` - This file

## Version History

### v2.0 (Current)
- Added CSRF protection via WordPress nonces
- Added WooCommerce activation check
- Added parameter validation with sane ranges
- Fixed JavaScript naming collisions with `serseo_` prefix
- Added comprehensive documentation

### v1.0 (Previous)
- Initial implementation
- Three shortcodes for quantity selector and buy buttons
- Direct-to-checkout functionality

## Support

For questions or issues, please refer to:
1. `docs/sklep2024.md` for usage instructions
2. This document for technical details
3. Contact Serseo for additional support

---

**Document Version**: 1.0  
**Date**: 2024-02-05  
**Author**: GitHub Copilot Coding Agent
