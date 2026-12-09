<?php

namespace App\Services;

class PhoneNumberNormalizer
{
    public static function normalize(?string $phone): ?string
    {
        if (empty($phone)) {
            return null;
        }

        // Remove spaces, brackets, hyphens and other symbols.
        $number = preg_replace('/\D+/', '', $phone);

        if (empty($number)) {
            return null;
        }

        // Convert international Pakistan prefix 0092 to 92.
        if (str_starts_with($number, '0092')) {
            $number = substr($number, 2);
        }

        // Convert Pakistani mobile format 03XXXXXXXXX to 923XXXXXXXXX.
        elseif (str_starts_with($number, '03') && strlen($number) === 11) {
            $number = '92' . substr($number, 1);
        }

        return $number;
    }
}
