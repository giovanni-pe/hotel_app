<?php

namespace Service\Payment\Web;

use Culqi\Culqi;
use Exception;

class CulqiService
{
    private Culqi $culqi;

    public function __construct(string $secretKey)
    {
        $this->culqi = new Culqi(['api_key' => $secretKey]);
    }


    public function createCharge(string $token, int $amountInCents, string $currency, string $email, string $description): array
    {
        try {
            $charge = $this->culqi->Charges->create([
                "amount" => $amountInCents,
                "currency_code" => $currency,
                "email" => $email,
                "source_id" => $token,
                "description" => $description
            ]);

            if (is_string($charge)) {
                $decodedCharge = json_decode($charge, true);
                if (isset($decodedCharge['object']) && $decodedCharge['object'] === 'error') {
                    return [
                        'status' => false,
                        'message' => $decodedCharge['user_message'] ?? $decodedCharge['merchant_message'],
                        'code' => $decodedCharge['code'] ?? null,
                        'data' => $decodedCharge
                    ];
                }
                $charge = $decodedCharge;
            } elseif (is_object($charge) && isset($charge->object) && $charge->object === 'error') {
                return [
                    'status' => false,
                    'message' => $charge->user_message ?? $charge->merchant_message,
                    'code' => $charge->code ?? null,
                    'data' => $charge
                ];
            }
            return [
                'status' => true,
                'data' => $charge
            ];
        } catch (Exception $e) {
            $errorMessage = $e->getMessage();
            $decodedError = json_decode($errorMessage, true);

            if (json_last_error() === JSON_ERROR_NONE && isset($decodedError['object']) && $decodedError['object'] === 'error') {
                return [
                    'status' => false,
                    'message' => $decodedError['user_message'] ?? $decodedError['merchant_message'],
                    'code' => $decodedError['code'] ?? null,
                    'data' => $decodedError
                ];
            }

            return [
                'status' => false,
                'message' => $errorMessage
            ];
        }
    }
}
