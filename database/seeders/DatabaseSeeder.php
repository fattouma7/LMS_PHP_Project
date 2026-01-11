<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    
    public function run(): void
    {
        

      $this->call([
            TeachersTableSeeder::class,
            CoursesTableSeeder::class,
             AssignmentsTableSeeder::class,
            StudentsTableSeeder::class,
            MaterialsTableSeeder::class,
            EnrollmentTableSeeder::class,
        
      ]);
    }
}
