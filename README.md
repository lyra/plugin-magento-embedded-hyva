## Hyvä Themes - Payzen Embedded Integration

This module enables the use of Payzen embedded payment module with Hyvä Checkout.

## Installation & upgrade

- Require the plugin with composer

```
composer require lyranetwork/plugin-magento-embedded-hyva dev-payzen
```
- Enable module

```
php bin/magento module:enable --clear-static-content Lyranetwork_PayzenEmbeddedHyva
```
- Upgrade database

```
php bin/magento setup:upgrade
```
- Re-run compile command

```
php bin/magento setup:di:compile
```
- Update static files

```
php bin/magento setup:static-content:deploy [locale]
```
- In order to deactivate the module

```
php bin/magento module:disable --clear-static-content Lyranetwork_PayzenEmbeddedHyva
```

- In order to remove the module

```
composer remove lyranetwork/plugin-magento-embedded-hyva dev-payzen
```

## License

Each Payzen embedded payment module source file included in this distribution is licensed under the Open Software License (OSL 3.0).

Please see LICENSE.txt for the full text of the OSL 3.0 license. It is also available through the world-wide-web at this URL: https://opensource.org/licenses/osl-3.0.php.
