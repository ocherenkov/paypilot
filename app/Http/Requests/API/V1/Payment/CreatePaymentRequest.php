<?php

namespace App\Http\Requests\API\V1\Payment;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreatePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function validationData(): array
    {
        return array_merge($this->all(), ['provider' => $this->route('provider')]);
    }

    public function rules(): array
    {
        return [
            'provider' => ['required', Rule::in(['fakepay'])],
            'amount' => ['required', 'numeric', 'gt:0'],
            'currency' => ['required', 'string', 'size:3', Rule::in(['USD', 'EUR', 'UAH'])],
            // think: It is possible to make a config or table in the database for currencies, payment providers
        ];
    }
}
