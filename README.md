# module-activation-2FA

Magento 2 module (`GDMexico_TwoFactorToggle`) that adds a switch to enable or disable admin Two-Factor Authentication
from **Stores > Configuration > GDMexico > Two-Factor Authentication**.

Default is **No** (2FA skipped for all admin users). Set to **Yes** to use Magento's 2FA as usual; the admin who saves the change keeps the current session.

## Requirements
- Magento 2.4.x with `Magento_TwoFactorAuth` enabled.

## Install (composer)
```bash
composer config repositories.gd-2fa vcs git@github.com:Grupo-Dico/module-activation-2FA.git
composer require grupo-dico/module-activation-2fa:dev-main
bin/magento module:enable GDMexico_TwoFactorToggle
bin/magento setup:upgrade
bin/magento cache:flush
```

## Install (manual)
Copy the repo to `app/code/GDMexico/TwoFactorToggle`, then run the `module:enable`, `setup:upgrade` and `cache:flush` commands above.

## Usage
Stores > Configuration > GDMexico > Two-Factor Authentication > General > *Enable Admin Two-Factor Authentication*.
Scope: default only. Run `bin/magento cache:clean config` after changing it from CLI.
