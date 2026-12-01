# Loclathon

![GitHub Tag](https://img.shields.io/github/v/tag/cisoun/Loclathon)

## Summary

Source repository for the website of [Le Loclathon](https://loclathon.ch).

*Le Loclathon* is an annual event organized by the *Association du Loclathon*
(which I'm part of) that brings absinthe lovers to a long walk across
the city of Le Locle (NE, Switzerland) for 12 hours. The goal is to enjoy a good
time with friends and discover the beautiful parts of the town by visiting each
of its fountains. There, we drink a glass of absinthe (or anything else) with
the fresh water they deliver.

This website is used to present the event and to sell the dedicated absinthe of
*Le Loclathon*, [La Locloise](https://loclathon.ch/#locloise).

## How it works

This website is built upon a custom framework inspired by Laravel, that handles
pages rendering, routing, caching, requests management, responses, requests
validation, localization and so on... It uses a functional paradigm based on
static classes loaded at runtime when necessary. No external underlying system,
but to be used with caution as it does not handle all the security for you.
Every request has to be passed to the [index.php](index.php) file.

For the frontend, you'll find a custom CSS library that handles the layout
and the JS usage is very limited in order to be supported by no-JS browsers.

## Requirements

- apache >=2
- composer
- graphicsmagick
- php >=7.2.5
- php-curl
- php-sqlite3
- sqlite3

Modules:
- [PHPMailer](https://github.com/PHPMailer/PHPMailer) (via Composer)
- [PayPal PHP Server SDK](https://github.com/paypal/PayPal-PHP-Server-SDK) (via Composer)

## Installation

```sh
# Initialize project.
./ctl init

# Configure project.
$EDITOR config.php
```

### Tweaks

- Add a cron job to remove old order caches.
- Mount the `cache` and `statics` folders in *tmpfs* to speed up data transfers.
  - Consider at least 100 Mb for `cache`.

## Development

Use the PHP internal server:

```sh
./ctl serve
```

## Roadmap

Please refer to [TODO.md](TODO.md).

## Contact

For feedbacks or questions, please open a ticket or find my email address
on https://drowned.ch.
