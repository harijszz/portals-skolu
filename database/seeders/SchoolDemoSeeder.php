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
        $currentMonth = Carbon::now()->startOfMonth();
        $months = collect(range(5, 0))
            ->map(fn (int $monthsAgo) => $currentMonth->copy()->subMonths($monthsAgo));
        $students = [
            ['name' => 'Janis Berzins', 'email' => 'j.berzins@gmail.com', 'password' => 'janis123', 'ability' => 8.2],
            ['name' => 'Anna Ozolina', 'email' => 'anna.ozolina@gmail.com', 'password' => 'anna1234', 'ability' => 3.8],
            ['name' => 'Peteris Kalnins', 'email' => 'peteris.kalnins@gmail.com', 'password' => 'peteris123', 'ability' => 4.5],
            ['name' => 'Ilze Gaile', 'email' => 'ilze.gaile@gmail.com', 'password' => 'ilze1234', 'ability' => 5.4],
            ['name' => 'Maris Liepa', 'email' => 'maris.liepa@gmail.com', 'password' => 'maris123', 'ability' => 6.5],
            ['name' => 'Liga Dzintare', 'email' => 'liga.dzintare@gmail.com', 'password' => 'liga1234', 'ability' => 7.4],
            ['name' => 'Andris Vitols', 'email' => 'andris.vitols@gmail.com', 'password' => 'andris123', 'ability' => 8.5],
            ['name' => 'Santa Vitola', 'email' => 'santa.vitola@gmail.com', 'password' => 'santa123', 'ability' => 9.4],
            ['name' => 'Raimonds Lazda', 'email' => 'raimonds.lazda@gmail.com', 'password' => 'raimonds123', 'ability' => 7.8],
            ['name' => 'Kristine Silina', 'email' => 'kristine.silina@gmail.com', 'password' => 'kristine123', 'ability' => 6.2],
        ];
        $descriptions = config('curriculum.grade_descriptions');

        foreach ($students as $student) {
            $user = User::query()->firstOrNew(['email' => $student['email']]);
            $user->name = $student['name'];
            $user->email_verified_at = now();
            $user->password = Hash::make($student['password']);
            $user->save();
            $user->subjects()->delete();

            $studentAbility = $student['ability'] + $faker->randomFloat(1, -0.2, 0.2);

            foreach (config('curriculum.subjects') as $subjectData) {
                $subject = $user->subjects()->create([
                    'name' => $subjectData['name'],
                    'teacher' => $faker->name(),
                    'semester' => $faker->randomElement(['1', '2', 'whole_year']),
                    'credits' => $subjectData['credits'],
                    'passing_grade' => 4,
                ]);
                $subjectAbility = $studentAbility + $faker->randomFloat(1, -0.4, 0.4);

                foreach ($months as $month) {
                    $gradeCount = $faker->numberBetween(1, 3);

                    for ($gradeIndex = 0; $gradeIndex < $gradeCount; $gradeIndex++) {
                        $value = max(1, min(10, (int) round($subjectAbility + $faker->randomFloat(1, -1.1, 1.1))));
                        $description = $faker->boolean(65) && $subjectData['topics'] !== []
                            ? 'Kontroldarba: '.$faker->randomElement($subjectData['topics'])
                            : $faker->randomElement($descriptions);
                        $date = $faker->dateTimeBetween(
                            $month->copy()->startOfMonth()->format('Y-m-d'),
                            $month->copy()->endOfMonth()->format('Y-m-d'),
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
