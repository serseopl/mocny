# mocny

WordPress plugin dla WooCommerce - interfejs zakupu ton i worków z bezpośrednim przekierowaniem do kasy.

## Funkcjonalność

- **Selektor ilości ton** - interaktywny kontroler z przyciskami +/-
- **Przyciski zakupu** - bezpośrednie przekierowanie do kasy WooCommerce
- **Zabezpieczenia** - ochrona CSRF, walidacja parametrów, sprawdzenie WooCommerce

## Dokumentacja

Pełna dokumentacja (PL) dostępna w: [`docs/sklep2024.md`](docs/sklep2024.md)

## Krótka instrukcja

1. Zainstaluj i aktywuj WooCommerce
2. Zaktualizuj ID produktów w `sklep2024.php`:
   ```php
   define( 'SERSEO_ID_TONA', 69 );   // Twoje ID produktu "tona"
   define( 'SERSEO_ID_WOREK', 77 );  // Twoje ID produktu "worek"
   ```
3. Użyj shortcodów na stronach lub w Breakdance:
   - `[serseo_ilosc_ton]` - selektor ilości
   - `[serseo_kup_tony]` - przycisk zakupu ton
   - `[serseo_kup_worek]` - link do zakupu worka

## Changelog

Zobacz [`CHANGES.md`](CHANGES.md) dla szczegółów zmian w wersji 2.0.

## Autor

Serseo

