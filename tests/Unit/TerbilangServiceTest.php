<?php

namespace Tests\Unit;

use App\Services\TerbilangService;
use PHPUnit\Framework\TestCase;

class TerbilangServiceTest extends TestCase
{
    public function test_converts_sample_invoice_amount_to_indonesian_words(): void
    {
        $this->assertSame(
            'Tujuh juta empat ratus enam puluh dua ribu dua ratus tiga puluh rupiah',
            TerbilangService::rupiah(7_462_230),
        );
    }

    public function test_handles_zero_and_special_thousands(): void
    {
        $this->assertSame('Nol rupiah', TerbilangService::rupiah(0));
        $this->assertSame('Seribu seratus sebelas rupiah', TerbilangService::rupiah(1_111));
    }
}
