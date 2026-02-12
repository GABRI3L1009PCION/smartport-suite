<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::create([
            'uuid' => Str::uuid()->toString(),
            'name' => 'Santo Tomás Demo',
            'slug' => 'santo-tomas-demo',
            'port_code' => 'GTSTC',
            'settings' => ['timezone' => 'America/Guatemala'],
        ]);

        $organization = Organization::create([
            'tenant_id' => $tenant->id,
            'name' => 'Operador Portuario Demo',
            'type' => 'terminal_operator',
            'external_code' => 'OP-DEMO',
        ]);

        $permissionCodes = [
            'core.events.read',
            'dashboard.read',
            'gate.appointments.read',
            'gate.appointments.write',
            'gate.appointments.checkin',
            'gate.appointments.checkout',
            'tracktrace.events.read',
            'tracktrace.events.write',
        ];

        foreach ($permissionCodes as $code) {
            [$module, $resource, $action] = array_pad(explode('.', $code), 3, 'manage');
            Permission::firstOrCreate(
                ['code' => $code],
                ['module' => $module.'.'.$resource, 'action' => $action]
            );
        }

        $role = Role::create([
            'tenant_id' => $tenant->id,
            'name' => 'Tenant Admin',
            'code' => 'tenant_admin',
            'scope' => 'tenant',
        ]);

        $role->permissions()->sync(Permission::pluck('id')->all());

        $user = User::factory()->create([
            'tenant_id' => $tenant->id,
            'organization_id' => $organization->id,
            'name' => 'Admin SmartPort',
            'email' => 'admin@smartport.local',
            'password' => 'SmartPort123!',
        ]);

        $user->roles()->sync([$role->id]);
    }
}
