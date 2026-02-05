# sklep2024.php - Dokumentacja

## Opis

`sklep2024.php` to wtyczka WordPress zaprojektowana do współpracy z WooCommerce i Breakdance, która zapewnia interfejs "hero" do sprzedaży produktów (konkretnie: tony i worki) z bezpośrednim przekierowaniem do kasy.

## Funkcjonalność

Plugin oferuje:
- **Selektor ilości ton** - interaktywny kontroler z przyciskami +/- do wyboru ilości (1-20 ton)
- **Przycisk "Kup teraz" (tony)** - dodaje wybraną ilość ton do koszyka i przekierowuje do kasy
- **Przycisk "Kup worek"** - dodaje 1 worek testowy do koszyka i przekierowuje do kasy
- **Bezpośrednie przekierowanie do kasy** - omija standardowy widok koszyka dla szybszego procesu zakupu

## Wymagania

- WordPress 5.0+
- WooCommerce 3.0+
- PHP 7.0+
- (Opcjonalnie) Breakdance Page Builder

## Konfiguracja

### ID Produktów

Plugin wykorzystuje dwie stałe definiujące ID produktów WooCommerce:

```php
define( 'SERSEO_ID_TONA', 69 );   // ID produktu "tona"
define( 'SERSEO_ID_WOREK', 77 );  // ID produktu "worek 25kg"
```

**Ważne:** Przed użyciem pluginu musisz zaktualizować te wartości, aby odpowiadały rzeczywistym ID produktów w Twoim sklepie WooCommerce.

Aby znaleźć ID produktu:
1. Przejdź do WooCommerce → Produkty
2. Edytuj wybrany produkt
3. ID produktu znajdziesz w URL przeglądarki (np. `post=69`)

## Shortcody

Plugin rejestruje trzy shortcody, które można używać w stronach WordPress lub w blokach Breakdance:

### 1. `[serseo_ilosc_ton]` - Selektor ilości ton

Wyświetla interaktywny selektor z przyciskami +/- do wyboru ilości ton.

**Użycie:**
```
[serseo_ilosc_ton]
```

**Funkcjonalność:**
- Wyświetla aktualną ilość ton (domyślnie: 1)
- Przyciski `-` i `+` do zmiany ilości
- Zakres: 1-20 ton
- Automatyczna odmiana słowa "TONA" / "TONY" / "TON"
- Zapisuje wartość w ukrytym polu `serseo_input_ton_val`

**Przykład wyjścia:**
```
[ − ]  1 TONA  [ + ]
```

### 2. `[serseo_kup_tony]` - Przycisk "Kup teraz" (tony)

Wyświetla przycisk, który dodaje wybraną ilość ton do koszyka i przekierowuje do kasy.

**Użycie:**
```
[serseo_kup_tony]
```

**Funkcjonalność:**
- Odczytuje ilość z selektora ton (`[serseo_ilosc_ton]`)
- Przekierowuje do URL z parametrami zakupu
- Automatycznie opróżnia koszyk i dodaje produkt

**Wymagania:**
- Musi być użyty na tej samej stronie co `[serseo_ilosc_ton]`

### 3. `[serseo_kup_worek]` - Link do zakupu worka testowego

Wyświetla stylizowany link do zakupu pojedynczego worka testowego.

**Użycie:**
```
[serseo_kup_worek]
```

**Funkcjonalność:**
- Dodaje 1 worek (25kg) do koszyka
- Przekierowuje bezpośrednio do kasy
- Wyświetla sformatowany tekst promocyjny

## Parametry URL

Plugin obsługuje następujące parametry GET do obsługi procesu zakupu:

### `?serseo_buy=1&pid=X&qty=Y`

**Parametry:**
- `serseo_buy=1` - aktywuje logikę przekierowania
- `pid` - ID produktu WooCommerce (integer)
- `qty` - ilość produktu (integer, zakres: 1-999)
- `_wpnonce` - token zabezpieczający (automatycznie generowany)

**Przykład:**
```
https://example.com/?serseo_buy=1&pid=69&qty=5&_wpnonce=abc123
```

**Zachowanie:**
1. Walidacja parametrów (typ, zakres)
2. Sprawdzenie aktywności WooCommerce
3. Weryfikacja nonce (CSRF protection)
4. Opróżnienie koszyka
5. Dodanie produktu z wybraną ilością
6. Przekierowanie do strony kasy

**Zabezpieczenia:**
- Walidacja typu danych (intval)
- Sprawdzenie zakresu ilości (1-999)
- Weryfikacja nonce dla ochrony CSRF
- Sprawdzenie istnienia WooCommerce przed użyciem API

## Zachowanie Przekierowania do Kasy

Plugin implementuje przepływ "bezpośrednio do kasy" (direct-to-checkout):

1. **Opróżnienie koszyka** - `WC()->cart->empty_cart()`
   - Usuwa wszystkie poprzednie produkty z koszyka
   - Zapewnia czysty stan zakupu

2. **Dodanie produktu** - `WC()->cart->add_to_cart($pid, $qty)`
   - Dodaje wybrany produkt z określoną ilością
   - Wykorzystuje API WooCommerce

3. **Przekierowanie** - `wp_redirect(wc_get_checkout_url())`
   - Przekierowuje użytkownika bezpośrednio do strony kasy
   - Omija standardowy widok koszyka

**Zalety tego podejścia:**
- Szybszy proces zakupu (mniej kliknięć)
- Lepsze UX dla produktów typu "hero"
- Mniej porzuconych koszyków

## Bezpieczeństwo

Plugin implementuje następujące mechanizmy bezpieczeństwa:

### 1. Sprawdzenie aktywności WooCommerce
```php
if ( ! function_exists('WC') || ! WC() ) {
    return; // Wyjdź, jeśli WooCommerce nie jest aktywny
}
```

### 2. Walidacja parametrów
- `pid` i `qty` są konwertowane na integer (`intval`)
- Sprawdzenie, czy wartości są większe od 0
- Ograniczenie ilości do maksymalnie 999 sztuk

### 3. Ochrona CSRF
- Wykorzystanie nonce WordPress (`wp_create_nonce`, `wp_verify_nonce`)
- Nonce jest dodawany do URL przy generowaniu linków
- Nonce jest weryfikowany przed wykonaniem akcji zakupu

### 4. Unikanie kolizji nazw JavaScript
- Funkcje JavaScript używają unikalnych nazw z prefiksem `serseo_`
- Zapobiega konfliktom z innymi skryptami na stronie
- Szczególnie ważne w środowisku Breakdance z wieloma blokami

## Integracja z Breakdance

Plugin jest zaprojektowany do pracy z Breakdance Page Builder:

1. **Dodaj shortcody do bloku Code/HTML** w Breakdance
2. Możesz umieścić wszystkie trzy shortcody na jednej stronie
3. Upewnij się, że kolejność to:
   - Najpierw: `[serseo_ilosc_ton]`
   - Następnie: `[serseo_kup_tony]`
   - Opcjonalnie: `[serseo_kup_worek]` (może być w osobnej sekcji)

**Przykładowy układ:**
```html
<!-- Sekcja Hero - Zakup ton -->
[serseo_ilosc_ton]
[serseo_kup_tony]

<!-- Sekcja alternatywna - Zakup testowy -->
[serseo_kup_worek]
```

## Stylowanie

Plugin zawiera wbudowane style CSS dla każdego shortcodu. Możesz je nadpisać w swoim motywie:

### Klasy CSS:

**Selektor ton:**
- `.serseo-hero-wrapper` - kontener główny
- `.serseo-qty-selector` - kontener selektora
- `.qty-btn` - przyciski +/-
- `.qty-display` - wyświetlacz ilości

**Przycisk "Kup teraz":**
- `.serseo-btn-buy` - przycisk zakupu

**Link do worka:**
- `.serseo-link-test` - stylizowany link

## Troubleshooting

### Plugin nie działa
- Sprawdź, czy WooCommerce jest aktywny
- Sprawdź, czy ID produktów są poprawne
- Sprawdź konsolę JavaScript w przeglądarce

### Przekierowanie nie działa
- Sprawdź, czy URL zawiera parametry `serseo_buy`, `pid`, `qty`
- Sprawdź, czy nonce jest poprawny
- Sprawdź logi błędów WordPress/PHP

### JavaScript nie działa
- Sprawdź konsolę przeglądarki (kolizje nazw)
- Upewnij się, że shortcody są na tej samej stronie
- Sprawdź, czy JavaScript nie jest blokowany przez cache/CDN

## Dostosowywanie

### Zmiana limitu ilości ton

Edytuj funkcję `serseo_changeTons()` w shortcodzie `[serseo_ilosc_ton]`:

```javascript
if(val > 20) val = 20; // Zmień 20 na inną wartość
```

### Zmiana maksymalnej ilości w URL

Edytuj walidację w funkcji `template_redirect`:

```php
if ($qty < 1 || $qty > 999) return; // Zmień 999 na inną wartość
```

### Dodanie własnych produktów

1. Zdefiniuj nową stałą z ID produktu
2. Stwórz nowy shortcode wzorowany na istniejących
3. Wykorzystaj tę samą logikę `template_redirect`

## Changelog

### v2.0
- Dodano zabezpieczenia CSRF (nonce)
- Dodano walidację parametrów
- Dodano sprawdzenie aktywności WooCommerce
- Naprawiono potencjalne kolizje nazw JavaScript
- Dodano dokumentację

## Licencja

Plugin jest własnością Serseo.

## Wsparcie

W przypadku pytań lub problemów, skontaktuj się z Serseo.
