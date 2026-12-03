<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_sees_only_own_data_in_listings(): void
    {
        $data = $this->usersWithGrades();
        $user = $data['user'];

        $this->actingAs($user)->get(route('grades.index'))
            ->assertOk()
            ->assertSee('Paša kontroldarbs')
            ->assertDontSee('Cita kontroldarbs');

        $this->actingAs($user)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Matematika')
            ->assertDontSee('Fizika');

        $this->actingAs($user)->get(route('scholarships.index'))
            ->assertOk()
            ->assertSee('Paša kontroldarbs')
            ->assertDontSee('Cita kontroldarbs');
    }

    public function test_user_cannot_view_or_change_other_users_subjects(): void
    {
        $data = $this->usersWithGrades();
        $user = $data['user'];
        $otherSubject = $data['otherSubject'];

        $this->actingAs($user)->get(route('subjects.show', $otherSubject))->assertNotFound();
        $this->actingAs($user)->get(route('subjects.edit', $otherSubject))->assertNotFound();
        $this->actingAs($user)->put(route('subjects.update', $otherSubject), [
            'name' => 'Pārrakstīts',
            'semester' => '1',
            'credits' => 1,
            'passing_grade' => 4,
        ])->assertNotFound();
        $this->actingAs($user)->delete(route('subjects.destroy', $otherSubject))->assertNotFound();
        $this->actingAs($user)->get(route('grades.subject', $otherSubject))->assertNotFound();

        $this->assertDatabaseHas('subjects', ['id' => $otherSubject->id, 'name' => 'Fizika']);
    }

    public function test_user_cannot_view_or_change_other_users_grades(): void
    {
        $data = $this->usersWithGrades();
        $user = $data['user'];
        $ownSubject = $data['ownSubject'];
        $otherSubject = $data['otherSubject'];
        $ownGrade = $data['ownGrade'];
        $otherGrade = $data['otherGrade'];

        $this->actingAs($user)->get(route('grades.edit', $ownGrade))->assertOk();
        $this->actingAs($user)->get(route('grades.edit', $otherGrade))->assertNotFound();
        $this->actingAs($user)->put(route('grades.update', $otherGrade), [
            'subject_id' => $ownSubject->id,
            'value' => 10,
        ])->assertNotFound();
        $this->actingAs($user)->delete(route('grades.destroy', $otherGrade))->assertNotFound();
        $this->actingAs($user)->get(route('calculator', [
            'subject_id' => $otherSubject->id,
            'what_if_value' => 5,
        ]))->assertNotFound();

        $this->assertDatabaseHas('grades', ['id' => $otherGrade->id, 'value' => 3]);
    }

    private function usersWithGrades(): array
    {
        $user = User::factory()->create();
        $ownSubject = Subject::factory()->for($user)->create(['name' => 'Matematika']);
        $ownGrade = Grade::factory()->for($ownSubject)->create([
            'value' => 8,
            'description' => 'Paša kontroldarbs',
            'date' => now()->format('Y-m-d'),
        ]);

        $other = User::factory()->create();
        $otherSubject = Subject::factory()->for($other)->create(['name' => 'Fizika']);
        $otherGrade = Grade::factory()->for($otherSubject)->create([
            'value' => 3,
            'description' => 'Cita kontroldarbs',
            'date' => now()->format('Y-m-d'),
        ]);

        return compact('user', 'other', 'ownSubject', 'otherSubject', 'ownGrade', 'otherGrade');
    }
}
