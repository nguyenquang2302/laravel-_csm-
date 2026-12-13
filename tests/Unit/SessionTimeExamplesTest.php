<?php

namespace Tests\Unit;

use App\Support\SessionTimeExamples;
use PHPUnit\Framework\TestCase;

final class SessionTimeExamplesTest extends TestCase
{
    public function test_synthetic_examples_preserve_duration(): void
    {
        $rows = SessionTimeExamples::rows();
        $this->assertCount(8, $rows);
        foreach ($rows as $row) {
            if ($row['new'] === null) {
                $this->assertNull($row['shift_us']);
                continue;
            }
            $this->assertSame($row['duration_us'], $row['new_duration_us']);
            foreach (array_filter($row['new']) as $point) {
                $this->assertGreaterThanOrEqual('01/01 08:00:00.000000', $point);
                $this->assertLessThanOrEqual('01/01 22:00:00.000000', $point);
            }
        }
        $this->assertSame(3599876544, $rows[0]['shift_us']);
        $this->assertSame(0, $rows[1]['shift_us']);
        $this->assertSame(-3600000000, $rows[2]['shift_us']);
        $this->assertSame(-14400000000, $rows[3]['shift_us']);
        $this->assertNull($rows[4]['new']);
        $this->assertNull($rows[5]['new']);
        $this->assertNull($rows[6]['new'][2]);
        $this->assertSame('01/01 22:00:00.000000', $rows[7]['new'][1]);
    }
}
