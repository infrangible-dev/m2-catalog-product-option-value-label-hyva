# Infrangible Catalog Product Option Value Label Hyvä

Shows the texts before and after the values of custom options, for example "New" or "2 weeks delivery time", in stores with a
Hyvä theme, like [Catalog Product Option Value Label](https://www.infrangible.dev/modules/catalog-product-option-value-label)
in Luma.

## Features

- Works for drop-downs, multiple selects, radio buttons and checkboxes on the product page.
- The titles in the cart, in orders and in emails stay unchanged.
- No JavaScript and no styles of its own; works with the CSP version of the theme, too.

## How it works

The texts and their fields in the admin are in the base module. This module adds them to the titles of the values while Hyvä
renders an option. The price follows after the texts, for example "New Blue (2 weeks) +10.00"; in Luma, the suffix is after
the price.

## Configuration

There are no settings. Enter the texts at the custom options of a product, see the base module.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer
- Hyvä Theme 1.3.11 or newer
- `infrangible/m2-catalog-product-option-value-label` 2.0

## Installation

```bash
composer require infrangible/m2-catalog-product-option-value-label-hyva
bin/magento module:enable Infrangible_CatalogProductOptionValueLabelHyva
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Catalog Product Option Value Label Hyvä is licensed under the MIT License - see the LICENSE file for details.
