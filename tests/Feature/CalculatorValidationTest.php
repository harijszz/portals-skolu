<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CalculatorValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_what_if_value_must_be_a_whole_number(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();

        $this->actingAs($user)
            ->get(route('calculator', [
                'subject_id' => $subject->id,
                'what_if_value' => 7.5,
            ]))
            ->assertSessionHasErrors('what_if_value');
    }

    public function test_what_if_value_must_be_between_one_and_ten(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();

        $this->actingAs($user)
            ->get(route('calculator', [
                'subject_id' => $subject->id,
                'what_if_value' => 11,
            ]))
            ->assertSessionHasErrors('what_if_value');
    }

    public function test_calculator_accepts_a_whole_number_what_if_value(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();
        Grade::factory()->for($subject)->create(['value' => 8]);

        $this->actingAs($user)
            ->get(route('calculator', [
                'subject_id' => $subject->id,
                'what_if_value' => 6,
            ]))
            ->assertOk()
            ->assertSee('7.00');
    }
}
