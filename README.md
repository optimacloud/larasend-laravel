> **Note**: This is [optimacloud's](https://github.com/optimacloud) temporarily maintained fork of
> [vijaythecoder/larasend-laravel](https://github.com/vijaythecoder/larasend-laravel). It adds
> attachment support to the mail transport
> ([upstream PR #1](https://github.com/vijaythecoder/larasend-laravel/pull/1)), wraps connection
> failures and 5xx API errors in Symfony `TransportException` so failover/round-robin mailers can
> engage (4xx rejections still fail fast), and surfaces the Larasend email `id` on the sent
> message (`SentMessage::getMessageId()`). It will be retired in favour of upstream once the
> fixes are merged. Install via a composer VCS repository pointing at
> this fork:
>
> ```json
> { "repositories": [ { "type": "vcs", "url": "https://github.com/optimacloud/larasend-laravel" } ] }
> ```

# Larasend Laravel

Laravel mail transport and API client for [Larasend](https://emails.savvyagents.ai).

## Installation

Until this package is published to Packagist, install it from GitHub as a VCS repository.

Add the repository to your Laravel application's `composer.json`:

```json
{
    "repositories": [
        {
            "type": "vcs",
            "url": "https://github.com/vijaythecoder/larasend-laravel"
        }
    ]
}
```

Then install the package:

```bash
composer require larasend/laravel:^0.1
```

## Configuration

Add the Larasend mailer to `config/mail.php`:

```php
'larasend' => [
    'transport' => 'larasend',
],
```

Configure your environment:

```env
MAIL_MAILER=larasend
MAIL_FROM_ADDRESS=receipts@mail.savvyagents.ai
MAIL_FROM_NAME="Savvy Agents"

LARASEND_ENDPOINT=https://emails.savvyagents.ai
LARASEND_API_KEY=ls_your_full_api_key
LARASEND_TIMEOUT=15
```

Clear cached configuration after changing mail settings:

```bash
php artisan config:clear
```

## Several mailers, several Larasend sources

A mailer can set its own `api_key` (and `endpoint` or `timeout`) in `config/mail.php`. It then sends
through the Larasend source that key belongs to, with that source's SES configuration set, while
mailers without their own key keep using `LARASEND_API_KEY`:

```php
'larasend-marketing' => [
    'transport' => 'larasend',
    'api_key' => env('LARASEND_MARKETING_API_KEY'),
],
```

## Usage

Use Laravel mail as usual:

```php
use Illuminate\Support\Facades\Mail;

Mail::raw('Hello from Laravel through Larasend.', function ($message) {
    $message
        ->to('person@example.com')
        ->subject('Larasend test');
});
```

Or call the Larasend API client directly:

```php
use Larasend\Laravel\Facades\Larasend;

$response = Larasend::emails()->send([
    'from' => 'Savvy Agents <receipts@mail.savvyagents.ai>',
    'to' => ['person@example.com'],
    'subject' => 'Direct Larasend API test',
    'text' => 'Hello from Larasend.',
]);
```

## License

The Larasend Laravel package is open-sourced software licensed under the MIT license.
