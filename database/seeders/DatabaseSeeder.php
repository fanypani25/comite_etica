<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Committee;
use App\Models\SubmissionStatus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Crear Estados (si no existen)
        $statuses = [
            ['nombre' => 'Pendiente', 'color' => 'warning', 'orden' => 1, 'es_final' => false],
            ['nombre' => 'En Revisión', 'color' => 'primary', 'orden' => 2, 'es_final' => false],
            ['nombre' => 'Aprobado', 'color' => 'success', 'orden' => 3, 'es_final' => true],
            ['nombre' => 'Aprobado con Modificaciones', 'color' => 'info', 'orden' => 4, 'es_final' => false],
            ['nombre' => 'Rechazado', 'color' => 'danger', 'orden' => 5, 'es_final' => true],
        ];

        foreach ($statuses as $status) {
            SubmissionStatus::firstOrCreate(
                ['nombre' => $status['nombre']],
                $status
            );
        }

        // 2. Crear Usuarios
        
        // presidente
        User::updateOrCreate(
            ['email' => 'presidente@unca.edu.py'],
            [
                'name' => 'presidente General',
                'password' => Hash::make('password'),
                'role' => 'presidente',
                'email_verified_at' => now(),
                'institucion' => 'UNCA',
            ]
        );

        // Coordinador
        $coordinador = User::updateOrCreate(
            ['email' => 'coordinador@unca.edu.py'],
            [
                'name' => 'Dr. Juan Pérez (Coordinador)',
                'password' => Hash::make('password'),
                'role' => 'miembro_comite',
                'email_verified_at' => now(),
                'especialidad' => 'Bioética',
                'institucion' => 'UNCA',
            ]
        );

        // Miembro
        $miembro = User::updateOrCreate(
            ['email' => 'miembro@unca.edu.py'],
            [
                'name' => 'Dra. María González',
                'password' => Hash::make('password'),
                'role' => 'miembro_comite',
                'email_verified_at' => now(),
                'especialidad' => 'Metodología',
                'institucion' => 'UNCA',
            ]
        );

        // Alumno
        User::updateOrCreate(
            ['email' => 'alumno@unca.edu.py'],
            [
                'name' => 'Carlos Estudiante',
                'password' => Hash::make('password'),
                'role' => 'investigador',
                'email_verified_at' => now(),
                'institucion' => 'Facultad de Ciencias',
            ]
        );

        // Docente
        User::updateOrCreate(
            ['email' => 'docente@unca.edu.py'],
            [
                'name' => 'Prof. Laura Docente',
                'password' => Hash::make('password'),
                'role' => 'investigador',
                'email_verified_at' => now(),
                'institucion' => 'Facultad de Salud',
            ]
        );

        // 3. Crear Comité de Ejemplo y asignar miembros
        $comite = Committee::firstOrCreate(
            ['nombre' => 'Comité de Ética Científica'],
            [
                'descripcion' => 'Comité principal para evaluación de proyectos científicos.',
                'coordinador_id' => $coordinador->id,
                'activo' => true,
            ]
        );

        // Asignar miembros al comité (pivote)
        // syncWithoutDetaching evita duplicados
        $comite->members()->syncWithoutDetaching([$coordinador->id, $miembro->id]);

        $this->command->info('Usuarios, Estados y Comité creados exitosamente.');
    }
}
