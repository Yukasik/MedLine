<?php

namespace Database\Seeders;

use App\Models\Doctor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Doctor::insert([
            ['name' => 'Смирнова Анна Сергеевна', 'specialization' => 'Терапевт'],
            ['name' => 'Кузнецов Дмитрий Олегович', 'specialization' => 'Стоматолог'],
            ['name' => 'Попова Елена Викторовна', 'specialization' => 'Дерматолог'],
            ['name' => 'Соколов Михаил Андреевич', 'specialization' => 'Невролог'],
        ]);
    }
}
