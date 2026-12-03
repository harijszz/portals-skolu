<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Factory as FakerFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class SchoolDemoSeeder extends Seeder
{
    public function run(): void
    {
        $faker = FakerFactory::create('lv_LV');
        $now = Carbon::now();
        $year = $now->year;
        $month = $now->month;

        if ($month >= 9 || $month === 1) {
            $currentKey = '1';
            $previousKey = '2';
            $currentStart = Carbon::create($month >= 9 ? $year : $year - 1, 9, 1);
            $currentEnd = Carbon::create($month >= 9 ? $year + 1 : $year, 1, 31);
            $previousStart = Carbon::create($currentStart->year, 2, 1);
            $previousEnd = Carbon::create($currentStart->year, 6, 30);
        } else {
            $currentKey = '2';
            $previousKey = '1';
            $currentStart = Carbon::create($year, 2, 1);
            $currentEnd = Carbon::create($year, 6, 30);
            $previousStart = Carbon::create($year - 1, 9, 1);
            $previousEnd = Carbon::create($year, 1, 31);
        }

        $semesters = collect([
            [
                'key' => $previousKey,
                'start' => $previousStart,
                'end' => $previousEnd,
            ],
            [
                'key' => $currentKey,
                'start' => $currentStart,
                'end' => $currentEnd->greaterThan($now) ? $now : $currentEnd,
            ],
        ])->filter(fn (array $semester) => $semester['start']->lessThanOrEqualTo($semester['end']));

        $students = [
            ['name' => 'Janis Berzins', 'email' => 'j.berzins@gmail.com', 'password' => 'janis123', 'ability' => 7.6],
            ['name' => 'Anna Ozolina', 'email' => 'anna.ozolina@gmail.com', 'password' => 'anna1234', 'ability' => 2.6],
            ['name' => 'Peteris Kalnins', 'email' => 'peteris.kalnins@gmail.com', 'password' => 'peteris123', 'ability' => 3.9],
            ['name' => 'Ilze Gaile', 'email' => 'ilze.gaile@gmail.com', 'password' => 'ilze1234', 'ability' => 5.1],
            ['name' => 'Maris Liepa', 'email' => 'maris.liepa@gmail.com', 'password' => 'maris123', 'ability' => 6.4],
            ['name' => 'Liga Dzintare', 'email' => 'liga.dzintare@gmail.com', 'password' => 'liga1234', 'ability' => 8.1],
            ['name' => 'Andris Vitols', 'email' => 'andris.vitols@gmail.com', 'password' => 'andris123', 'ability' => 9.2],
            ['name' => 'Santa Vitola', 'email' => 'santa.vitola@gmail.com', 'password' => 'santa123', 'ability' => 3.2],
            ['name' => 'Raimonds Lazda', 'email' => 'raimonds.lazda@gmail.com', 'password' => 'raimonds123', 'ability' => 7.0],
            ['name' => 'Kristine Silina', 'email' => 'kristine.silina@gmail.com', 'password' => 'kristine123', 'ability' => 5.7],
        ];
        $descriptions = config('curriculum.grade_descriptions');

        foreach ($students as $student) {
            $user = User::query()->firstOrNew(['email' => $student['email']]);
            $user->name = $student['name'];
            $user->email_verified_at = now();
            $user->password = Hash::make($student['password']);
            $user->save();
            $user->subjects()->delete();

            $studentAbility = $student['ability'] + $faker->randomFloat(1, -0.5, 0.5);

            foreach (config('curriculum.subjects') as $subjectData) {
                $subject = $user->subjects()->create([
                    'name' => $subjectData['name'],
                    'teacher' => $faker->name(),
                    'semester' => $faker->randomElement(['1', '2', 'whole_year']),
                    'credits' => $subjectData['credits'],
                    'passing_grade' => 4,
                ]);
                $subjectAbility = $studentAbility + $faker->randomFloat(1, -1.2, 1.2);
                $subjectSemesters = $semesters->filter(
                    fn (array $semester) => $subject->semester === 'whole_year' || $subject->semester === $semester['key'],
                );

                foreach ($subjectSemesters as $semester) {
                    $gradeCount = $faker->numberBetween(3, 5);
                    $isCurrentSemester = $semester['key'] === $currentKey
                        && $now->betweenIncluded($semester['start'], $semester['end']);

                    for ($gradeIndex = 0; $gradeIndex < $gradeCount; $gradeIndex++) {
                        $value = max(1, min(10, (int) round($subjectAbility + $faker->randomFloat(1, -2.5, 2.5))));
                        $description = $faker->boolean(65) && $subjectData['topics'] !== []
                            ? 'Kontroldarba: '.$faker->randomElement($subjectData['topics'])
                            : $faker->randomElement($descriptions);
                        $date = $isCurrentSemester && $gradeIndex === $gradeCount - 1
                            ? $faker->dateTimeBetween($now->copy()->startOfMonth()->toDateString(), $now->toDateString())
                            : $faker->dateTimeBetween(
                                $semester['start']->toDateString(),
                                $semester['end']->toDateString(),
                            );

                        $subject->grades()->create([
                            'value' => $value,
                            'description' => $description,
                            'date' => $date->format('Y-m-d'),
                        ]);
                    }
                }
            }
        }
    }
}
