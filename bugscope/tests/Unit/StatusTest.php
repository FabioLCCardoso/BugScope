<?php

namespace Tests\Unit;

use App\Enums\Status;
use PHPUnit\Framework\TestCase;

class StatusTest extends TestCase
{
    public function test_status_values_have_distinct_portuguese_labels(): void
    {
        $this->assertSame(['Aberto', 'Em andamento', 'Em revisão', 'Resolvido'], array_map(fn (Status $s) => $s->label(), Status::cases()));
    }
}
