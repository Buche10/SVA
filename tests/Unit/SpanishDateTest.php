<?php

namespace Tests\Unit;

use App\Support\SpanishDate;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class SpanishDateTest extends TestCase
{
    public function test_formats_dates_in_spanish_without_leading_zero(): void
    {
        $this->assertSame('1 de enero de 2026', SpanishDate::long('2026-01-01'));
        $this->assertSame('1 de marzo de 2026', SpanishDate::long('2026-03-01'));
        $this->assertSame('31 de octubre de 2026', SpanishDate::long('2026-10-31'));
        $this->assertSame('18 de diciembre de 2026', SpanishDate::long('2026-12-18'));
    }

    public function test_rejects_invalid_format(): void
    {
        $this->expectException(InvalidArgumentException::class);
        SpanishDate::long('2026/12/18');
    }

    public function test_rejects_nonexistent_calendar_date(): void
    {
        $this->expectException(InvalidArgumentException::class);
        SpanishDate::long('2026-02-30');
    }
}
