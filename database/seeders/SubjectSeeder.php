<?php

namespace Database\Seeders;

use App\Models\Subject;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [
            ['name' => 'Human-Computer Interaction',        'day' => 'Monday',    'time' => '07:30 AM - 09:00 AM', 'room' => 'Room 101'],
            ['name' => 'Networking',  'day' => 'Tuesday',   'time' => '09:00 AM - 10:30 AM', 'room' => 'Room 102'],
            ['name' => 'Web Development',   'day' => 'Wednesday', 'time' => '10:30 AM - 12:00 PM', 'room' => 'Room 103'],
            ['name' => 'Artificial Intelligence',       'day' => 'Thursday',  'time' => '01:00 PM - 02:30 PM', 'room' => 'Room 104'],
            ['name' => 'History & Culture',       'day' => 'Friday',    'time' => '02:30 PM - 04:00 PM', 'room' => 'Room 105'],
            ['name' => 'Computer Programming',   'day' => 'Monday',    'time' => '01:00 PM - 02:30 PM', 'room' => 'Lab 201'],
            ['name' => 'Physical Education',     'day' => 'Wednesday', 'time' => '07:30 AM - 09:00 AM', 'room' => 'Gymnasium'],
         
        ];

        foreach ($subjects as $subject) {
            Subject::firstOrCreate(['name' => $subject['name']], $subject);
        }
    }
}
