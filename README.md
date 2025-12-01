# dompdf header/footer regression

This repository demonstrates a regression in how page headers and footers are rendered.

Run this by executing

```shell
composer install
php index.php
```

and it will produce a pdf file in this directory, that is named `dompdf_<installed dompdf version>_reproduction.pdf`.

Update the dompdf/dompdf version in `composer.json` and run `composer update` to switch to a different library version
and run `php index.php` again.

Further details are provided in the main issue.