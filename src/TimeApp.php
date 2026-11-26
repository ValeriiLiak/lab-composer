<?php

namespace LabComposer;

use Carbon\Carbon;

class TimeApp
{
    public function __construct()
    {
        Carbon::setLocale('uk');
    }

    /** Поточні дата й час у зручному форматі */
    public function now(): string
    {
        return Carbon::now('Europe/Kyiv')->isoFormat('dddd, D MMMM YYYY [р.], HH:mm:ss');
    }

    /** Скільки залишилось до вказаної дати (людською мовою) */
    public function until(string $date): string
    {
        return Carbon::parse($date)->diffForHumans();
    }

    /** Дата через вказану кількість днів */
    public function addDays(int $days): string
    {
        return Carbon::now('Europe/Kyiv')->addDays($days)->format('d.m.Y');
    }
}
