<?php

namespace App\Console\Commands;

use App\Models\Conversion;
use App\Services\RomanConverterService;
use Illuminate\Console\Command;

class ConvertRoman extends Command
{
    protected $signature = 'convert:roman {integer}';
    protected $description = 'Convert an integer to Roman numeral and track conversions';

    public function handle(RomanConverterService $converter)
    {
        $int = (int) $this->argument('integer');
        $roman = $converter->convert($int);

        Conversion::updateOrCreate(
            ['integer' => $int],
            ['roman' => $roman, 'last_converted_at' => now()]
        )->increment('count');

        $this->info("Roman numeral for {$int} is {$roman}");
    }
}
