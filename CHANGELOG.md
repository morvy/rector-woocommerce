# Changelog

## 0.2.0

### Fixed

- The sets load again with Rector 2.9 and newer. Rector 2.9 removed `Rector\Transform\ValueObject\MethodCallToFuncCall`, so every level set and the 3.0, 3.1 and 3.3 sets stopped with a fatal "class not found" error. The method-to-function rules now use the package's own `Morvy\RectorWooCommerce\ValueObject\MethodCallToFuncCall`. Tested with Rector 2.8.4 and 2.9.2.

### Added

- WooCommerce 11.4 set (`WooCommerceSetList::WC_11_4`, `WooCommerceLevelSetList::UP_TO_WC_11_4`), mined from the 11.4 release branch:
  - `wc_page_noindex()` calls are removed. The function has done nothing since WordPress 5.7; `wc_page_no_robots()` on `wp_robots` does the job.
  - `Automattic\WooCommerce\StoreApi\Utilities\UcpUtils` → `Automattic\WooCommerce\StoreApi\Utilities\Ucp\Utils`.
  - TODO: `WC_Comments::clear_transients()` (no public replacement) and `MiniCartFooterBlock::get_cart_instance()` (use `WC()->cart`).
- 11.3 set TODO: WooCommerce 11.3.1 no longer fires `woocommerce_store_api_cart_update_order_from_request`, because cart routes stopped syncing draft orders. Callbacks on it never run.

### Changed

- Requires Rector 2.8.4 or newer (was 2.0), which needs PHPStan 2.3.5 or newer. Older Rector releases break with the current PHPStan: Rector 2.3 to 2.8.0 fail on PHPStan 2.3.7, because Rector never caps the PHPStan version it accepts. Rector 2.0 to 2.2 also rewrote property reads that the same function writes (`$order->billing_email` next to `$order->billing_email = …`), since they have no `FileNode`.
- `woocommerce.targetVersion` defaults to 11.4.
- The 11.4 set is built from the 11.4 release branch. 0.2.1 will recheck it against the final 11.4.0.
- `composer generate` deletes the previous release's level-set test by itself.

## 0.1.1

### Fixed

- Static method renames work again with Rector 2.8 and newer. Rector 2.8 deprecated `RenameStaticMethodRector` and its `refactor()` now throws, so the 16 static renames (for example `WC_Cache_Helper::incr_cache_prefix()` → `invalidate_cache_group()` and the PayPal helper moves in 10.5) were not applied. The sets now use the package's own `RenameStaticMethodRector`, which works on every Rector 2.x.
- Like the method rules, a static call through a subclass that overrides the deprecated method (`self::`/`static::` or the subclass name) is left alone. `static::` is only renamed inside a final class, since a subclass further down could override the method.
- `$object::method()` is renamed when the method keeps its class; it is left alone when the replacement lives on another class.

### Changed

- Checked against the WooCommerce 11.3.0 release: it adds no deprecations beyond the ones already in the 11.3 set.

## 0.1.0

First release.

### Rector upgrade sets

- One set per WooCommerce minor release from 3.0 to 11.3 (`WooCommerceSetList`), plus cumulative level sets (`WooCommerceLevelSetList`). Deprecations from before 3.0 are in the 3.0 set.
- 527 rules, mined from the WooCommerce sources (3.0.9 through the 11.3 release branch) and limited to behaviour-preserving changes:
  - renamed functions, methods, static methods, classes and class constants;
  - methods moved to functions, and replacements with different arguments (`$product->get_price_including_tax()` → `wc_get_price_including_tax( $product, [...] )`);
  - reads of the legacy WooCommerce 3.0 CRUD properties (`$order->id` → `$order->get_id()`);
  - deprecated hooks whose replacement gets identical arguments;
  - removal of deprecated no-op calls.
- Method rules leave overrides in your subclasses alone, and calls are never dropped when an argument or receiver has side effects.
- 409 cases that need a human decision are listed as TODO comments in each set file.

### PHPStan feature compatibility checks

- New `extension.neon` reports code that stops working once a WooCommerce feature is the default, gated by `woocommerce.targetVersion`:
  - HPOS (8.2)
  - Cart and Checkout blocks (8.3)
  - Legacy REST API removal (9.0)
  - Brands in core (9.6)
  - product block editor removal (11.0)
- Code that already handles both paths is recognised and not reported.

### HPOS migration set

- Opt-in `WooCommerceFeatureSetList::HPOS`: `get_post_type( $id ) === 'shop_order'` → `OrderUtil::get_order_type()`, and screen-id checks extended to the HPOS order screen.

### Setup

- The WordPress and WooCommerce stubs are bundled and scanned automatically for both Rector and PHPStan.
