# Mage2Expert Free Gift – Hyvä Compatibility

Makes [Mage2Expert Free Gift](https://magentoexpert.co.in/extensions/free-gift.html) work on stores that use
the [Hyvä Theme](https://www.hyva.io/).

The base module stays responsible for all features, gift rules and admin settings. This module only
replaces its Luma (RequireJS / jQuery / Knockout) storefront code with a Hyvä version built on Alpine.js
and Tailwind CSS, so no RequireJS is loaded on Hyvä pages.

## Requirements

- Magento Open Source / Adobe Commerce 2.4.4 or later, PHP 8.1 – 8.5
- [Mage2Expert Free Gift](https://magentoexpert.co.in/extensions/free-gift.html) (`mage2expert/module-free-gift`) 1.x
- Hyvä Theme with `hyva-themes/magento2-compat-module-fallback`

## Installation

```bash
composer require mage2expert/hyva-compat-free-gift
bin/magento setup:upgrade
bin/magento setup:di:compile          # production mode
bin/magento hyva:config:generate
```

Then rebuild your Hyvä theme's CSS so the module's styles are included:

```bash
cd app/design/frontend/<Vendor>/<theme>/web/tailwind
npm run build
```

In production mode, finish with `bin/magento setup:static-content:deploy` and `bin/magento cache:flush`.

## What it supports on Hyvä

Everything configured under **Stores → Configuration → Magento Expert → Free Gift** and the gift rules:

- Gifts are added and removed automatically as the cart qualifies (handled by the base module)
- Cart page: progress bar and text towards the next free gift ("Show on Cart Page", "Show Progress Bar",
  progress bar text)
- Cart page: "Free Gift" badge (label text and badge image) on gift line items; the gift quantity is
  read-only and the gift can't be edited or moved to the wishlist
- Cart drawer (mini cart): progress messages ("Show in Mini Cart") and the gift badge; gift items
  have no edit link
- Updates live after AJAX cart changes
- Works with Hyvä's Content Security Policy (strict CSP) mode

## How it works

On Hyvä themes the cart page template is replaced by a Tailwind version, a small script marks gift
quantities read-only, and the cart drawer gets the progress messages and badges from the cart section
data. Luma themes keep using the base module unchanged; the extra section data is only added on Hyvä
store views.

## Support

Magento Expert – <https://magentoexpert.co.in> – sukumargorai@gmail.com
