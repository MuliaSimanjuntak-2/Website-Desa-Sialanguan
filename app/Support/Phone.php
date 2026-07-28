<?php

namespace App\Support;

class Phone
{
    public static function whatsappUrl(?string $number): ?string
    {
        $normalized = self::forWhatsApp($number);

        return $normalized ? 'https://wa.me/'.$normalized : null;
    }

    public static function telUrl(?string $number): ?string
    {
        $clean = preg_replace('/[^\d+]/', '', (string) $number);

        return $clean ? 'tel:'.$clean : null;
    }

    private static function forWhatsApp(?string $number): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $number);

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        return $digits;
    }
}
