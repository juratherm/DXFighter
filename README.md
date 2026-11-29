# DXFighter [![tests](https://github.com/juratherm/DXFighter/actions/workflows/tests.yml/badge.svg)](https://github.com/juratherm/DXFighter/actions/workflows/tests.yml)
![DXFighter](logo.png)

A DXF writer and reader in PHP which outputs AC1012 (R15) DXF files.
Fork of [enjoping/DXFighter](https://github.com/enjoping/DXFighter), maintained by juratherm.
The original is based on [@digitalfotografen/DXFwriter](https://github.com/digitalfotografen/DXFwriter).

Requires PHP 8.1 or newer. See [example.php](example.php) for usage, and the upstream
[Getting started guide](https://github.com/enjoping/DXFighter/wiki/GettingStarted) and
[Documentation](https://github.com/enjoping/DXFighter/wiki/Documentation), which still apply.

## Supported entity types

| Entity     | Write | Read |
|------------|:-----:|:----:|
| Arc        |   ✓   |  ✓   |
| Circle     |   ✓   |  ✓   |
| Ellipse    |   ✓   |  ✓   |
| Insert     |   ✓   |  ✓   |
| Line       |   ✓   |  ✓   |
| LWPolyline |   ✓   |  ✓   |
| Point      |   ✓   |      |
| Polyline   |   ✓   |  ✓   |
| Spline     |   ✓   |  ✓   |
| Text       |   ✓   |  ✓   |

Files are written in Windows-1252. Characters it lacks become `\U+XXXX` escapes.
The reader takes UTF-8 or Windows-1252.

## Tests

```
composer install
vendor/bin/phpunit
```

## License
This project is published under BSD 3-Clause licence. More information can be found in [the LICENSE file](LICENSE).
