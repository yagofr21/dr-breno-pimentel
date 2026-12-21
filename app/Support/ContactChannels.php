<?php

namespace App\Support;

final readonly class ContactChannels
{
    public ?string $whatsapp;
    public ?string $booking;
    public bool $demo;

    public function __construct(SiteSeo $seo)
    {
        $phone = (string) config('clinic.phone');
        $this->whatsapp = preg_match('/^\+?(?:55[1-9]{2}(?:9\d{8}|[2-5]\d{7})|(?!55)[1-9]\d{7,14})$/D', $phone)
            ? 'https://wa.me/'.ltrim($phone, '+') : null;

        $booking = config('clinic.booking');
        $this->booking = filter_var($booking, FILTER_VALIDATE_URL)
            && parse_url($booking, PHP_URL_SCHEME) === 'https'
            && parse_url($booking, PHP_URL_USER) === null ? $booking : null;

        $this->demo = ! $this->whatsapp && ! $this->booking && ! $seo->approved();
    }
}
