<?php

namespace Tests\Unit;

use App\Services\RomanConverterService;
use App\Exceptions\RomanConversionException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class RomanConverterTest extends TestCase
{
    protected RomanConverterService $converter;

    protected function setUp(): void
    {
        parent::setUp();
        $this->converter = new RomanConverterService();
    }

    #[Test]
    public function it_converts_single_digits(): void
    {
        $this->assertEquals('I', $this->converter->convert(1));
        $this->assertEquals('V', $this->converter->convert(5));
        $this->assertEquals('IX', $this->converter->convert(9));
    }

    #[Test]
    public function it_converts_double_digits(): void
    {
        $this->assertEquals('X', $this->converter->convert(10));
        $this->assertEquals('XL', $this->converter->convert(40));
        $this->assertEquals('XC', $this->converter->convert(90));
    }

    #[Test]
    public function it_converts_triple_digits(): void
    {
        $this->assertEquals('C', $this->converter->convert(100));
        $this->assertEquals('CD', $this->converter->convert(400));
        $this->assertEquals('CM', $this->converter->convert(900));
    }

    #[Test]
    public function it_converts_four_digit_numbers(): void
    {
        $this->assertEquals('MCMXCIX', $this->converter->convert(1999));
        $this->assertEquals('MMXXV', $this->converter->convert(2025));
        $this->assertEquals('MMMCMXCIX', $this->converter->convert(3999));
    }

    #[Test]
    public function it_throws_exception_for_zero_or_negative(): void
    {
        $this->expectException(RomanConversionException::class);
        $this->converter->convert(0);

        $this->expectException(RomanConversionException::class);
        $this->converter->convert(-5);
    }

    #[Test]
    public function it_throws_exception_for_above_3999(): void
    {
        $this->expectException(RomanConversionException::class);
        $this->converter->convert(4000);

        $this->expectException(RomanConversionException::class);
        $this->converter->convert(9999);
    }
}
