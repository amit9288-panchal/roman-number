<?php

namespace App\Interfaces;

interface RomanConverterInterface
{
    public function convert(int $number): string;
}
