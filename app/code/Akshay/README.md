# Akshay Magento 2.4.8 Assessment Modules

Custom modules for MAG-001, MAG-002, and MAG-003. Built for **Magento Open Source 2.4.8** (PHP 8.2 / 8.3).

Copy `app/code/Akshay` into a Magento 2.4.8 project (this repo’s Docker stack is an older 2.3.1 image and will not run these modules).

| Task | Module | Magento pattern |
| --- | --- | --- |
| MAG-001 Dynamic Discount 5%–20% | `Akshay_DynamicDiscount` | Plugin + Checkout session + Cart UI |
| MAG-002 Special Instruction per product | `Akshay_SpecialInstruction` | Observer + Layout + Declarative schema |
| MAG-003 Flat ₹10 Platform Fee | `Akshay_PlatformFee` | Quote/invoice total + Config + Knockout UI |

## Install

```bash
bin/magento module:enable Akshay_DynamicDiscount Akshay_SpecialInstruction Akshay_PlatformFee
bin/magento setup:upgrade
bin/magento setup:di:compile
bin/magento setup:static-content:deploy -f en_US
bin/magento cache:flush
```

Admin: **Stores → Configuration → Akshay Assessment**.

Set the store **base currency to INR** if you want the platform fee to display as ₹10.

## MAG-001 — Dynamic Discount

- Random percent is generated once per quote and stored in checkout session (keyed by quote ID).
- Request-level cache avoids regenerating during repeated `collectTotals` calls.
- Applied via an `afterCollect` plugin on `Magento\SalesRule\Model\Quote\Discount` so Magento’s existing Discount total, checkout, and order discount flow stay intact.
- Amount is rounded with `PriceCurrencyInterface` and distributed across items so invoices stay in balance.
- Resets when the cart is emptied (`checkout_cart_save_after` / `sales_quote_remove_item`) or when **Remove Discount** is posted.

## MAG-002 — Special Instruction

- Cart textarea is injected through Magento’s `additional.product.info` layout hook (no core `default.phtml` copy).
- AJAX save (form key) writes `quote_item.special_instruction` and `additional_options`.
- `Magento\Quote\Model\Quote\Item\ToOrderItem::convert` copies `quote_item.special_instruction` onto `sales_order_item` (Magento 2.4 does not dispatch `sales_convert_quote_item_to_order_item`). Admin/customer order views then show the note.
- REST (customer token / guest cart mask):
  - `PUT /V1/carts/mine/items/:itemId/special-instruction`
  - `PUT /V1/guest-carts/:cartId/items/:itemId/special-instruction`
  - Body: `{"instruction":"Please gift wrap"}`

## MAG-003 — Platform Fee

- Quote total `platform_fee` (sort order 150) adds a flat amount from config (default `10` in base currency).
- Collected once (shipping address, or billing for virtual quotes) so multi-address quotes are not charged twice.
- `fieldset.xml` copies quote → order. Invoice and creditmemo collectors add the remaining uninvoiced / unrefunded amount to grand total.
- Knockout components render the line on cart and checkout. Sales layouts + `pdf.xml` show it on order/invoice/creditmemo views, emails, and PDFs.

## Test plan

1. Add products to the cart. Confirm a lucky 5–20% discount banner, a stable percent after refresh/qty change, and that **Remove Discount** clears it. Empty the cart and add items again — a new percent is generated.
2. Enter a per-item note, blur or click Save, place the order. Confirm the note on **Admin → Sales → Orders** item options and on the customer order view.
3. Confirm **Platform Fee** on cart, checkout, placed order, invoice, credit memo, and PDF. Grand total includes the fee.

Each module can be disabled independently with `bin/magento module:disable`.
