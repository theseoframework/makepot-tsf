# MakePOT for TSF files via WP-CLI i18n

This package helps you generate POT files for TSF product family, using WP-CLI i18n without WordPress.

## Installation

1. Import this Git's files to a private folder location.
1. Open Terminal.
1. `cd` to folder.
1. Enter: `composer install`.

## Updating

1. Open Terminal.
1. `cd` to folder.
1. Enter: `git pull`.
1. Enter: `composer install`.

If Composer reports that your lock file pins an older version of Gettext or Peast, run `composer update gettext/gettext mck89/peast` once to install the PHP 8.6 fixes.

## Usage

1. Open Terminal.
1. `cd` to folder.
1. Enter: `php run.php <source> <destination> [-- extra make-pot args]`.

Example:

```
php run.php C:\path\to\plugin C:\path\to\plugin\language\plugin.pot --slug=plugin
```

## Issues

PHP must be on your PATH. The mbstring extension (`ext-mbstring`) is required.
