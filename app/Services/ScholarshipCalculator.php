<?php

namespace App\Services;

use App\Data\ScholarshipResult;

class ScholarshipCalculator
{
    public function calculate(?float $average): ScholarshipResult
    {
        if ($average === null) {
            return new ScholarshipResult(null, 0);
        }

        $average = round($average, 2);
        $minimumAverage = (float) config('scholarships.minimum_average');

        if ($average < $minimumAverage) {
            return new ScholarshipResult($average, 0);
        }

        foreach (config('scholarships.bands', []) as $band) {
            if ($average < $band['minimum_average'] || $average > $band['maximum_average']) {
                continue;
            }

            return new ScholarshipResult($average, (float) $band['amount']);
        }

        return new ScholarshipResult($average, 0);
    }
}
