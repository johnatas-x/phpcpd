# PHP Copy/Paste Detector (PHPCPD)

[![CI](https://github.com/johnatas-x/phpcpd/actions/workflows/ci.yml/badge.svg)](https://github.com/johnatas-x/phpcpd/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/johnatas-x/phpcpd)](https://packagist.org/packages/johnatas-x/phpcpd)
[![License](https://img.shields.io/packagist/l/johnatas-x/phpcpd)](LICENSE)

`phpcpd` is a Copy/Paste Detector (CPD) for PHP code.

> [!NOTE]
> This is the maintained fork of [sebastianbergmann/phpcpd](https://github.com/sebastianbergmann/phpcpd), created by
> [Sebastian Bergmann](https://github.com/sebastianbergmann) and archived in 2023. It is a drop-in replacement
> (same `phpcpd` binary and namespace, it `replace`s `sebastian/phpcpd`), installable with Composer and compatible with
> current versions of PHPUnit's components, so it can live next to PHPUnit 10 to 13 in your project.

## Installation

```sh
composer require --dev johnatas-x/phpcpd
```

Requires PHP 8.1+ with the `dom` and `mbstring` extensions.

## Usage

```sh
vendor/bin/phpcpd [options] <directory>
```

| Option                  | Description                                                                         | Default      |
|-------------------------|-------------------------------------------------------------------------------------|--------------|
| `--suffix <suffix>`     | Include files with names ending in `<suffix>` (repeatable).                         | `.php`       |
| `--exclude <path>`      | Exclude files with `<path>` in their path (repeatable).                             |              |
| `--fuzzy`               | Fuzz variable names.                                                                |              |
| `--min-lines <N>`       | Minimum number of identical lines.                                                  | `5`          |
| `--min-tokens <N>`      | Minimum number of identical tokens.                                                 | `70`         |
| `--algorithm <name>`    | `rabin-karp` or `suffixtree`.                                                       | `rabin-karp` |
| `--edit-distance <N>`   | Distance in number of edits between two clones (`suffixtree` only).                 | `5`          |
| `--head-equality <N>`   | Minimum equality at the start of a clone (`suffixtree` only).                       | `10`         |
| `--log-pmd <file>`      | Write a PMD-CPD XML report to `<file>`.                                             |              |

The exit code is `1` when clones are found, `0` otherwise.

```
$ vendor/bin/phpcpd --fuzzy wordpress-5.5
phpcpd 6.1.0 by Sebastian Bergmann (fork maintained by Johnatas).

Found 121 clones with 8137 duplicated lines in 69 files:

  - /home/sb/wordpress-5.5/wp-includes/sodium_compat/src/Core/Curve25519/H.php:19-1466 (1447 lines)
    /home/sb/wordpress-5.5/wp-includes/sodium_compat/src/Core32/Curve25519/H.php:19-1466
  ...

1.82% duplicated lines out of 446676 total lines of code.
Average size of duplication is 67 lines, largest clone has 1447 of lines
```

With [GrumPHP](https://github.com/phpro/grumphp), use its built-in [`phpcpd` task](https://github.com/phpro/grumphp/blob/master/doc/tasks/phpcpd.md).

## Migrating from sebastian/phpcpd

```sh
composer remove --dev sebastian/phpcpd
composer require --dev johnatas-x/phpcpd
```

## Development

```sh
composer update
vendor/bin/phpunit
```

CI runs the tests on PHP 8.1 to 8.6, with both the lowest and the latest versions of the dependencies.
See [ChangeLog.md](ChangeLog.md) for the history.

## License

BSD-3-Clause, see [LICENSE](LICENSE).
