Contao Form Designer
====================

[![Code Quality Diagnostics](https://img.shields.io/github/actions/workflow/status/netzmacht/contao-form-designer/diagnostics.yml?branch=master&style=flat-square&label=diagnostics)](https://github.com/netzmacht/contao-form-designer/actions/workflows/diagnostics.yml)
[![Version](https://img.shields.io/packagist/v/netzmacht/contao-form-designer.svg?style=flat-square)](https://packagist.org/packages/netzmacht/contao-form-designer)
[![License](https://img.shields.io/packagist/l/netzmacht/contao-form-designer.svg?style=flat-square)](https://packagist.org/packages/netzmacht/contao-form-designer)
[![Downloads](https://img.shields.io/packagist/dt/netzmacht/contao-form-designer.svg?style=flat-square)](https://packagist.org/packages/netzmacht/contao-form-designer)

The Contao Form Designer provides more flexibility to customize form rendering

 - Splitting form templates into separate template for the layout, label, control, help and error messages
 - Defining customized form layouts in the theme
 - Choose a custom form layout in the form, module or content element
 - Additional help message feature.
 - Custom css class for form control element.

The default form layout of a theme is applied to classic page layouts and, since Contao 5.7, to modern layouts as well.


Changelog
---------

See the [CHANGELOG.md](CHANGELOG.md)

Requirements
------------

 - Contao ^5.3 (modern layouts require Contao 5.7)
 - PHP ^8.3


Install
-------

### Managed edition

When using the managed edition it's pretty simple to install the contao form designer. Just search for the package in the
Contao Manager and install it. Alternatively you can use the CLI.

```bash
# Using the contao manager
$ php contao-manager.phar.php composer require netzmacht/contao-form-designer

# Using composer directly
$ php composer.phar require netzmacht/contao-form-designer
```
