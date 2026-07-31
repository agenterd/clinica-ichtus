<?php

declare(strict_types=1);

function ichtus_whatsapp_digits(string $phone): string
{
    $digits = preg_replace('/\D+/', '', $phone) ?? '';
    if ($digits === '') {
        return '';
    }
    if (str_starts_with($digits, '56')) {
        return $digits;
    }
    if (strlen($digits) === 9 && $digits[0] === '9') {
        return '56'.$digits;
    }

    return $digits;
}

function ichtus_whatsapp_href(string $phone, string $fallback = ''): string
{
    $digits = ichtus_whatsapp_digits($phone);
    if ($digits === '' && $fallback !== '') {
        $digits = ichtus_whatsapp_digits($fallback);
    }

    return $digits !== '' ? 'https://wa.me/'.$digits : '#';
}
