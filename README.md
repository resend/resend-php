# Resend PHP

[![Tests](https://img.shields.io/github/actions/workflow/status/jayanratna/resend-php/tests.yml?label=tests&style=for-the-badge&labelColor=000000)](https://github.com/jayanratna/resend-php/actions/workflows/tests.yml)
[![Packagist Downloads](https://img.shields.io/packagist/dt/resend/resend-php?style=for-the-badge&labelColor=000000)](https://packagist.org/packages/resend/resend-php)
[![Packagist Version](https://img.shields.io/packagist/v/resend/resend-php?style=for-the-badge&labelColor=000000)](https://packagist.org/packages/resend/resend-php)
[![License](https://img.shields.io/github/license/jayanratna/resend-php?color=9cf&style=for-the-badge&labelColor=000000)](https://github.com/jayanratna/resend-php/blob/main/LICENSE)

---

## Examples

Send email with:

* [PHP](https://github.com/resend/resend-php-example)
* [Laravel](https://github.com/resend/resend-laravel-example)

## Getting started

> **Requires [PHP 8.1+](https://php.net/releases/)**

First, install Resend via the [Composer](https://getcomposer.org/) package manager:

```bash
composer require resend/resend-php
```

[Create an API key](https://resend.com/api-keys) and set `RESEND_API_KEY` in your server's environment before starting your app. Keep the key out of source code.

Then, interact with Resend's API:

```php
$resend = Resend::client(getenv('RESEND_API_KEY'));

$resend->emails->send([
    'from' => 'onboarding@resend.dev',
    'to' => 'user@gmail.com',
    'subject' => 'hello world',
    'text' => 'it works!',
]);
```

## Pagination

Paginated list methods accept `limit` (1-100) and the `after` / `before` cursors:

```php
$domains = $resend->domains->list(['limit' => 20]);
```

To get every item, page with `after` until `has_more` is false:

```php
$domains = [];
$params = ['limit' => 100];

do {
    $page = $resend->domains->list($params);
    foreach ($page as $domain) {
        $domains[] = $domain;
    }
    $params['after'] = end($domains)?->id;
} while ($page->has_more);
```

From March 9, 2027, listing API keys, audiences, broadcasts, domains, segments or segment contacts without `limit` returns only the first 20 items (check `has_more`) instead of every item. Calling those `list()` methods without `limit` triggers a one-time `E_USER_DEPRECATED` as a reminder. Frameworks such as Laravel log it instead of throwing.

> **Note**
> This client is inspired by [OpenAI PHP](https://github.com/openai-php).
