<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Resetar as permissões em cache
        app()['cache']->forget('spatie.permission.cache');

        // Criar permissions para Pacientes
        Permission::firstOrCreate(['name' => 'view_pacientes']);
        Permission::firstOrCreate(['name' => 'create_pacientes']);
        Permission::firstOrCreate(['name' => 'update_pacientes']);
        Permission::firstOrCreate(['name' => 'delete_pacientes']);

        // Criar permissions para Consultas
        Permission::firstOrCreate(['name' => 'view_consultas']);
        Permission::firstOrCreate(['name' => 'create_consultas']);
        Permission::firstOrCreate(['name' => 'update_consultas']);
        Permission::firstOrCreate(['name' => 'delete_consultas']);

        // Criar permissions para Prontuários
        Permission::firstOrCreate(['name' => 'view_prontuarios']);
        Permission::firstOrCreate(['name' => 'create_prontuarios']);
        Permission::firstOrCreate(['name' => 'update_prontuarios']);
        Permission::firstOrCreate(['name' => 'delete_prontuarios']);
        Permission::firstOrCreate(['name' => 'view_own_prontuarios']); // Paciente ver seu próprio

        // Criar role admin
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->syncPermissions([
            'view_pacientes',
            'create_pacientes',
            'update_pacientes',
            'delete_pacientes',
            'view_consultas',
            'create_consultas',
            'update_consultas',
            'delete_consultas',
            'view_prontuarios',
            'create_prontuarios',
            'update_prontuarios',
            'delete_prontuarios',
        ]);

        // Criar role paciente (autenticado pode agendar consultas)
        $pacienteRole = Role::firstOrCreate(['name' => 'paciente']);
        $pacienteRole->syncPermissions([
            'view_consultas',
            'create_consultas',
            'update_consultas',
            'view_own_prontuarios',
        ]);

        // Criar role profissional (médico, enfermeiro, etc)
        $profissionalRole = Role::firstOrCreate(['name' => 'profissional']);
        $profissionalRole->syncPermissions([
            'view_pacientes',
            'view_consultas',
            'view_prontuarios',
            'create_prontuarios',
            'update_prontuarios', // Só seus próprios registros (validado no service)
        ]);

        // Criar role user (usuário comum - legado)
        $userRole = Role::firstOrCreate(['name' => 'user']);
        $userRole->syncPermissions([
            'view_pacientes',
        ]);

        // Criar usuário admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('admin123456'),
            ]
        );

        // Atribuir role admin ao usuário
        $admin->assignRole('admin');

        $this->command->info('Admin user created with email: admin@example.com and password: admin123456');
    }
}
