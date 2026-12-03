<?php

namespace Tests\Unit;

use App\Services\ScholarshipCalculator;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ScholarshipCalculatorTest extends TestCase
{
    #[DataProvider('scholarshipCases')]
    public function test_it_calculates_scholarship_for_average(?float $average, float $expectedAmount): void
    {
        $result = app(ScholarshipCalculator::class)->calculate($average);

        $this->assertSame($expectedAmount, $result->amount);
    }

    public static function scholarshipCases(): array
    {
        return [
            'bez atzīmēm' => [null, 0.0],
            'zem četrām' => [3.99, 0.0],
            'pirmā diapazona sākums' => [4.0, 16.0],
            'pirmā diapazona vidus' => [4.5, 16.0],
            'pirmā diapazona beigas' => [5.99, 16.0],
            'otrā diapazona sākums' => [6.0, 41.0],
            'otrā diapazona vidus' => [6.5, 41.0],
            'otrā diapazona beigas' => [7.99, 41.0],
            'trešā diapazona sākums' => [8.0, 81.0],
            'trešā diapazona vidus' => [8.5, 81.0],
            'trešā diapazona beigas' => [9.99, 81.0],
            'desmit punkti' => [10.0, 81.0],
            'noapalošana uz leju' => [5.994, 16.0],
            'noapalošana uz augšu' => [5.995, 41.0],
        ];
    }
}
