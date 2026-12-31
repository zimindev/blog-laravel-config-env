# Laravel Config and .env: Settings Without Leaks ⚙️

![Laravel Config and .env: Settings Without Leaks](cover.png)

> How .env and the config folder work together in Laravel, why env() returns null after config:cache, and how to keep secrets safe.

📖 Read on the blog: [blog.zimin.dev/laravel-config-env-files-explained](https://blog.zimin.dev/laravel-config-env-files-explained/)

▶️ Live demo: [zimindev.github.io/blog-laravel-config-env](https://zimindev.github.io/blog-laravel-config-env/)

Hi, friends! "It works on my computer, and on the server `env()` returns null." This is the most popular question about Laravel settings, and the answer to it is one rule.

```php
<?php
config(['shop' => [
    'currency' => 'UAH',
    'delivery' => ['price' => 60, 'free_from' => 1000],
]]);

function delivery(int $sum): int
{
    return $sum >= config('shop.delivery.free_from') ? 0 : config('shop.delivery.price');
}

echo 'Delivery for 300:  ', delivery(300), ' ', config('shop.currency'), "\n";
echo 'Delivery for 1500: ', delivery(1500), "\n";
echo 'Unknown key:       ', config('shop.phone', 'not set'), "\n\n";

echo 'Name:        ', config('app.name'), "\n";
echo 'Environment: ', app()->environment(), "\n";
echo 'Debug:       ', config('app.debug') ? 'on' : 'off', "\n";
echo 'Database:    ', config('database.default'), "\n";
```

## Two levels

- **`.env`**: values that differ on each computer: passwords, keys, addresses. It is not in Git.
- **`config/*.php`**: the structure of the settings and default values. It is in Git.

`.env`:

```text
APP_NAME="Coffee Shop"
APP_ENV=local
APP_DEBUG=true

SHOP_FREE_FROM=1000
WEATHER_KEY=secret
```

`config/shop.php`:

```php
<?php

return [
    'currency' => 'UAH',
    'delivery' => [
        'price' => 60,
        'free_from' => (int) env('SHOP_FREE_FROM', 1000),
    ],
];
```

## The main rule

Call `env()` **only inside the `config` folder**. Everywhere else use `config()`.

```php
env('SHOP_FREE_FROM');               // wrong: null on the server
config('shop.delivery.free_from');   // right
```

On a server you run `php artisan config:cache`. All the settings are collected in one file, and Laravel stops reading `.env`. So `env()` in a controller suddenly returns `null`.

## Quotes and types

```text
APP_NAME=Coffee Shop      # error: a space without quotes
APP_NAME="Coffee Shop"

FEATURE=true              # becomes a boolean
FEATURE="false"           # also becomes a boolean false
EMPTY=null
```

Numbers stay strings, hence the `(int)` in the config.

## Different behaviour in different places

```php
if (app()->isProduction()) {
    URL::forceHttps();
}

if (app()->environment(['local', 'testing'])) {
    // only while developing
}
```

## Safety

- `APP_DEBUG=false` on a live site. Otherwise an error page shows your code and queries to everyone.
- The site must open the `public` folder and not the root of the project. Check: `https://your-site.com/.env` must give 404.
- Add new keys to `.env.example` without values, so that a colleague knows what to fill in.
- If a key got into Git, do not just delete it: it stays in the history. Issue a new one.
- `APP_KEY` encrypts cookies and data. Do not change it on a live site without need: everyone will be logged out, and encrypted fields will become unreadable.

`.env`:

```text
APP_KEY=base64:new-key
APP_PREVIOUS_KEYS=base64:old-key
```

With `APP_PREVIOUS_KEYS` a change of the key goes smoothly.

## Useful commands

```bash
php artisan about               # environment, versions, caches
php artisan config:show shop    # what is really in the settings
php artisan config:clear        # forget the cache
```

Read more: [Configuration in the Laravel documentation](https://laravel.com/docs/13.x/configuration).

## Code examples

The demo is in `index.html`, `style.css` and `script.js`. It runs a real Laravel application in the browser with [php-wasm](https://github.com/seanmorris/php-wasm) and [blog-laravel-playground](https://github.com/zimindev/blog-laravel-playground). All snippets from the article as separate files:

- [01-intro.php](examples/01-intro.php)
- [02-two-levels.txt](examples/02-two-levels.txt)
- [03-two-levels.php](examples/03-two-levels.php)
- [04-the-main-rule.php](examples/04-the-main-rule.php)
- [05-quotes-and-types.txt](examples/05-quotes-and-types.txt)
- [06-different-behaviour-in-different-places.php](examples/06-different-behaviour-in-different-places.php)
- [07-safety.txt](examples/07-safety.txt)
- [08-useful-commands.sh](examples/08-useful-commands.sh)

---

Author: [Sasha Zimin](https://zimin.dev) · Blog: [blog.zimin.dev](https://blog.zimin.dev)
