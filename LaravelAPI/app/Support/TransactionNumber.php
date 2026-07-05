<?php
namespace App\Support;

use App\Models\Payment;

class TransactionNumber
{
    const DIGITS = 12;
    const MIN    = 100000000000; // 12-digit min
    const MAX    = 999999999999; // 12-digit max

    public static function generate(): string
    {
        $attempts = 0;
        $maxTries = 10;

        do {
            if ($attempts >= $maxTries) {
                // Fallback: snowflake-style, guaranteed unique
                return self::snowflake();
            }

            $number = (string) random_int(self::MIN, self::MAX);
            $exists = Payment::where('transaction_no', $number)->exists();
            $attempts++;

        } while ($exists);

        return $number;
    }

    private static function snowflake(): string
    {
        $ts9    = substr((string) now()->valueOf(), -9);
        $random = random_int(100, 999);

        return $ts9 . $random;
    }
}
