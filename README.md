# PHP Code Analyzer

[![Build](https://github.com/DevAndreNarcizo/php-code-analyzer/actions/workflows/ci.yml/badge.svg)](https://github.com/DevAndreNarcizo/php-code-analyzer/actions)
[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

CLI analyzer for PHP and Laravel projects.

## Install

```bash
composer require --dev devandrenarcizo/php-code-analyzer
```

## Usage

```bash
vendor/bin/php-code-analyzer analyze app
vendor/bin/php-code-analyzer analyze app --format=json --output=report.json
```

## Rules

- Cyclomatic complexity per method.
- Methods without parameter or return type hints.
- Classes with more than five constructor dependencies as a possible SRP violation.
- Coverage file support is planned for the next minor release.

## Contributing

Issues and pull requests are welcome. Please include tests for new rules.
