# Laravel Kafka Queue Driver 🚀

[![Latest Version on Packagist](https://img.shields.io/packagist/v/smartcoder01/laravel-queue-kafka.svg?style=flat-square)](https://packagist.org/packages/smartcoder01/laravel-queue-kafka)
[![Total Downloads](https://img.shields.io/packagist/dt/smartcoder01/laravel-queue-kafka.svg?style=flat-square)](https://packagist.org/packages/smartcoder01/laravel-queue-kafka)
[![License](https://img.shields.io/packagist/l/smartcoder01/laravel-queue-kafka.svg?style=flat-square)](https://packagist.org/packages/smartcoder01/laravel-queue-kafka)

Power up your Laravel application with high-performance, distributed messaging. This package provides a robust and seamless integration for Apache Kafka as a first-class Laravel Queue driver.

Built for scale, designed for simplicity.

## Why Choose This Driver?

- **Native Laravel Experience**: Works exactly like `redis` or `sqs` drivers. Zero learning curve.
- **High Performance**: Built on top of `php-rdkafka` for maximum throughput and low latency.
- **Queue Management**: Full support for `php artisan queue:clear` to easily manage your Kafka topics.
- **Flexible Configuration**: Full control over Kafka Producers and Consumers via standard Laravel config.
- **Auto-Discovery**: Zero-config installation with Laravel's package auto-discovery.
- **Production Ready**: Includes advanced handling for producer acknowledgments and consumer commits.

## Installation

You can install the package via Composer:

```bash
composer require smartcoder01/laravel-queue-kafka
```

> **Requirements**: This package requires the `rdkafka` PHP extension.

## Configuration

### 1. Setup Connection
Add a new connection to your `config/queue.php` file:

```php
'connections' => [
    // ...
    'kafka' => [
        'driver' => 'kafka',
        'broker_list' => env('KAFKA_BROKER_LIST', 'localhost:9092'),
        'group_id' => env('KAFKA_GROUP_ID', 'laravel-queue-group'),
        'auto_offset_reset' => env('KAFKA_AUTO_OFFSET_RESET', 'earliest'),
        'queue' => env('KAFKA_QUEUE', 'default'),
        'default_configuration' => [
            'enable.auto.commit' => 'true',
        ],
        'consumer_configuration' => [
            // Extra librdkafka consumer options
            'max.poll.interval.ms' => '300000', 
        ],
    ],
],
```

### 2. Update `.env`

```env
QUEUE_CONNECTION=kafka

KAFKA_BROKER_LIST=localhost:9092
KAFKA_GROUP_ID=my-app-group
KAFKA_QUEUE=default
```

## Usage

### Standard Queue Operations
Everything works exactly as you expect:

```php
// Dispatch a job
ProcessOrder::dispatch($order);

// Dispatch to a specific topic (queue)
ProcessOrder::dispatch($order)->onQueue('high-priority');

// Run the worker
php artisan queue:work kafka
```

### Clearing the Queue
Need to purge a topic? We've got you covered:

```bash
php artisan queue:clear kafka --queue=default
```

## Advanced Features

### Customizing Producer/Consumer
You can extend or override the Kafka dependencies by binding your own instances in a Service Provider:

```php
$this->app->bind('queue.kafka.producer', function ($app, $parameters) {
    // Return a custom \RdKafka\Producer
});
```

### Deadlock & Retry Handling
The driver is designed to handle common Kafka edge cases, including basic deadlock detection and automated retries for transient producer failures.

## Troubleshooting

1.  **"Class RdKafka\Conf not found"**: Ensure the `rdkafka` PHP extension is installed and enabled for your CLI.
2.  **Timeout issues**: If your jobs are long-running, increase `max.poll.interval.ms` in `consumer_configuration`.
3.  **Broker unreachable**: Verify your `KAFKA_BROKER_LIST` and network connectivity.

## Contributing

We love contributions! Please feel free to submit Pull Requests or report Issues.

## License

The MIT License (MIT). Please see [License File](LICENSE) for more information.

---

Crafted with ❤️ for the Laravel community. If you like this package, please ⭐️ the repo!
