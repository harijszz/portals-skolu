<?php

namespace Tests\Feature;

use App\Models\Grade;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SchoolDemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_generates_complete_latvian_school_data(): void
    {
        $this->seed();

        $this->assertDatabaseCount('users', 10);
        $this->assertDatabaseCount('subjects', 120);
        $this->assertGreaterThanOrEqual(10 * 12, Grade::count());
        $this->assertDatabaseHas('users', ['email' => 'j.berzins@gmail.com', 'name' => 'Janis Berzins']);
        $this->assertSame(
            collect(config('curriculum.subjects'))->pluck('name')->sort()->values()->all(),
            Subject::query()->pluck('name')->unique()->sort()->values()->all(),
        );
        $this->assertSame(12, User::query()->where('email', 'j.berzins@gmail.com')->first()->subjects()->count());
        $this->assertGreaterThanOrEqual(6, Grade::query()->pluck('date')->map(
            fn ($date) => $date->format('Y-m'),
        )->unique()->count());
    }

    public function test_seeding_twice_does_not_duplicate_demo_data(): void
    {
        $this->seed();

        $this->seed();

        $this->assertDatabaseCount('users', 10);
        $this->assertDatabaseCount('subjects', 120);
        $this->assertSame(10, User::query()->distinct()->count('email'));
        $this->assertSame(120, Subject::query()->get()->unique(
            fn (Subject $subject) => $subject->user_id.':'.$subject->name,
        )->count());
    }

    public function test_each_subject_has_about_four_grades_per_semester(): void
    {
        $this->seed();

        foreach (Subject::query()->with('grades')->get() as $subject) {
            $gradeCount = $subject->grades->count();

            if ($subject->semester === 'whole_year') {
                $this->assertGreaterThanOrEqual(6, $gradeCount);
                $this->assertLessThanOrEqual(10, $gradeCount);
            } else {
                $this->assertGreaterThanOrEqual(3, $gradeCount);
                $this->assertLessThanOrEqual(5, $gradeCount);
            }
        }
    }

    public function test_demo_grades_are_diverse_and_not_all_high(): void
    {
        $this->seed();

        $values = Grade::query()->pluck('value');

        $this->assertLessThan(1100, $values->count());
        $this->assertTrue($values->every(fn ($value) => $value >= 1 && $value <= 10));
        $this->assertTrue($values->contains(fn ($value) => $value <= 3));
        $this->assertTrue($values->contains(fn ($value) => $value >= 9));
        $this->assertLessThan(7.5, round($values->avg(), 2));
    }

    public function test_each_demo_student_has_own_login(): void
    {
        $this->seed();

        $credentials = [
            'j.berzins@gmail.com' => 'janis123',
            'anna.ozolina@gmail.com' => 'anna1234',
            'peteris.kalnins@gmail.com' => 'peteris123',
            'ilze.gaile@gmail.com' => 'ilze1234',
            'maris.liepa@gmail.com' => 'maris123',
            'liga.dzintare@gmail.com' => 'liga1234',
            'andris.vitols@gmail.com' => 'andris123',
            'santa.vitola@gmail.com' => 'santa123',
            'raimonds.lazda@gmail.com' => 'raimonds123',
            'kristine.silina@gmail.com' => 'kristine123',
        ];

        foreach ($credentials as $email => $password) {
            $user = User::query()->where('email', $email)->firstOrFail();

            $this->assertTrue(Hash::check($password, $user->password));
            $this->assertSame(12, $user->subjects()->count());
            $this->assertTrue($user->grades()->exists());
        }

        $this->assertDatabaseMissing('users', ['email' => 'skolens@example.com']);

        $this->post(route('login'), [
            'email' => 'j.berzins@gmail.com',
            'password' => 'janis123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs(User::query()->where('email', 'j.berzins@gmail.com')->firstOrFail());
    }
}
