## Supports:
- Cart & Checkout totals
- Order totals
- Invoice totals
- Credit Memo totals
- PDF (Invoice + Credit Memo)

--------------------------------------------------------------------------------------------------------------------------------------------------------------------

## Requirements
- Magento 2.4.x
- PHP 8.1+

--------------------------------------------------------------------------------------------------------------------------------------------------------------------

## Magento 2 Module Installation Steps

## Installation

Step 1: Copy Module
    Copy the module to Magento directory: app/code/Akshay/CustomFee

Step 2: Enable Module
    php bin/magento module:enable Akshay_CustomFee

Step 3: Run Setup Upgrade
    php bin/magento setup:upgrade

Step 4: Compile (Production Mode)
    php bin/magento setup:di:compile

Step 5: Deploy Static Content
    php bin/magento setup:static-content:deploy -f

Step 6: Clear Cache
    php bin/magento cache:flush

--------------------------------------------------------------------------------------------------------------------------------------------------------------------

## Upgrade Module

php bin/magento setup:upgrade
php bin/magento cache:flush

--------------------------------------------------------------------------------------------------------------------------------------------------------------------

## Disable Module (optional)

php bin/magento module:disable Akshay_CustomFee
php bin/magento setup:upgrade
php bin/magento cache:flush

--------------------------------------------------------------------------------------------------------------------------------------------------------------------

## Uninstall Module

php bin/magento module:uninstall Akshay_CustomFee

--------------------------------------------------------------------------------------------------------------------------------------------------------------------

## (Optional) Installation via Composer

If installed via Composer:
    composer require akshay/module-custom-fee
Then run:
    php bin/magento setup:upgrade

--------------------------------------------------------------------------------------------------------------------------------------------------------------------