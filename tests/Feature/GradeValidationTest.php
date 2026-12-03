<?php

namespace Tests\Feature;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GradeValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_grade_value_must_be_a_whole_number(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();

        $this->actingAs($user)->post(route('grades.store'), [
            'subject_id' => $subject->id,
            'value' => 7.5,
            'description' => 'Testa atzīme',
            'date' => '2026-12-03',
        ])->assertSessionHasErrors('value');

        $this->assertDatabaseCount('grades', 0);
    }

    public function test_grade_value_must_be_between_one_and_ten(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();

        $this->actingAs($user)->post(route('grades.store'), [
            'subject_id' => $subject->id,
            'value' => 11,
            'description' => 'Testa atzīme',
            'date' => '2026-12-03',
        ])->assertSessionHasErrors('value');

        $this->assertDatabaseCount('grades', 0);
    }

    public function test_grade_value_accepts_whole_numbers(): void
    {
        $user = User::factory()->create();
        $subject = Subject::factory()->for($user)->create();

        $this->actingAs($user)->post(route('grades.store'), [
            'subject_id' => $subject->id,
            'value' => 7,
            'description' => 'Testa atzīme',
            'date' => '2026-12-03',
        ])->assertRedirect(route('grades.index'));

        $this->assertDatabaseHas('grades', [
            'subject_id' => $subject->id,
            'value' => 7,
        ]);
    }
}
