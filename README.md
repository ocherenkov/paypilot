## Payment API Laravel Application

This is a Laravel 12 application that provides a payment processing API with webhook.

### Quick Setup with Laravel Sail

#### Prerequisites

- Docker and Docker Compose
- Git
- Composer
- PHP 8.2

#### Installation

1. **Clone the repository:**

```bash
git clone https://github.com/ocherenkov/paypilot.git
cd paypilot
```

2. **Install dependencies:**

```bash
composer install
```

3. **Copy environment file:**

```bash
cp .env.example .env
```

4. **Start the application with Sail:**

```bash
./vendor/bin/sail up -d
```

5. **Generate application key:**

```bash
./vendor/bin/sail artisan key:generate
```

6. **Run database migrations:**

```bash
./vendor/bin/sail artisan migrate
```

### Queue Management

Application uses Laravel queues for processing webhooks async.

#### Start queue worker:

```bash
./vendor/bin/sail artisan queue:work --queue=webhooks
```

### Testing

#### Run tests:

```bash
./vendor/bin/sail artisan test
```

#### Test webhook signature generation:

```bash
# Generate webhook signature for testing
php -r '$body=json_encode(["payment_id"=>"test_123","status"=>"payment_succeeded"]); $secret="secret"; echo hash_hmac("sha256",$body,$secret);'
```

### API Endpoints

- `POST /api/v1/payments/{provider}` - Create payment
- `GET /api/v1/payments/{id}` - Get payment details
- `POST /api/v1/payments/{provider}/webhook` - Process webhook (requires signature)

### Environment Configuration

Key environment variables:

```env
FAKEPAY_SECRET=secret
```
