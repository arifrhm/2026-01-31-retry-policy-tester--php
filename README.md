# Retry Policy Tester

A production-ready PHP CLI tool for testing and validating retry policies with various strategies.

## Features

- **Multiple Retry Policies**:
  - Constant Delay
  - Exponential Backoff
  - Linear Backoff

- **Flexible Configuration**:
  - Custom maximum attempts
  - Verbose mode for detailed output
  - Display delay information

- **Well-Tested**: Comprehensive unit tests with PHPUnit

## Installation

1. Install dependencies:
```bash
composer install
```

## Usage

### Basic Usage

Run the tool with default settings:
```bash
php retry-policy-tester.php
```

### Command-Line Options

- `--max-attempts N`: Set the maximum number of attempts (default: 3)
- `--verbose`: Enable verbose output with detailed information
- `--show-delays`: Display delay times for each attempt

### Examples

Run with custom max attempts:
```bash
php retry-policy-tester.php --max-attempts 5
```

Enable verbose mode:
```bash
php retry-policy-tester.php --verbose
```

Show delays for each attempt:
```bash
php retry-policy-tester.php --show-delays
```

Combine options:
```bash
php retry-policy-tester.php --max-attempts 5 --verbose --show-delays
```

## Running Tests

Run all tests:
```bash
composer test
```

Run tests with code coverage:
```bash
composer test:coverage
```

## Project Structure

```
.
├── composer.json
├── phpunit.xml
├── retry-policy-tester.php      # CLI entry point
├── README.md
├── src/
│   └── Policies/
│       ├── ConstantRetryPolicy.php
│       ├── ExponentialBackoffPolicy.php
│       ├── LinearBackoffPolicy.php
│       └── RetryPolicyInterface.php
└── RetryPolicyTester.php
```

## Policies

### Constant Retry Policy

Implements a fixed delay between retries.

```php
$policy = new ConstantRetryPolicy(1000); // 1 second delay
```

### Exponential Backoff Policy

Implements exponential delay growth between retries.

```php
$policy = new ExponentialBackoffPolicy(1000); // 1s, 2s, 4s, 8s...
$policy = new ExponentialBackoffPolicy(500, 3.0); // 500ms, 1.5s, 4.5s...
```

### Linear Backoff Policy

Implements linear delay growth between retries.

```php
$policy = new LinearBackoffPolicy(1000); // 1s, 2s, 3s, 4s...
```

## Architecture

The tool follows the single responsibility principle:
- **RetryPolicyTester**: Main CLI orchestrator
- **RetryPolicyInterface**: Common interface for all policies
- **Policy Implementations**: Each policy handles its specific retry logic

## PHP Version

Requires PHP 8.1 or higher.

## License

MIT License