<?php
// database/seeders/RolePermissionSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // Master Office
            'divisi.manage', 'jabatan.manage',
            'sdm.manage', 'user.manage',
            // Master Operasional
            'armada.manage', 'trayek.manage', 'rute.manage',
            'tarif.manage', 'kategori-operasional.manage',
            // Penjadwalan
            'penjadwalan.manage',
            // Setoran
            'setoran.manage', 'setoran.terima',
            // Laporan
            'laporan.keuangan.view', 'dashboard.view',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        $superadmin = Role::firstOrCreate(['name' => 'superadmin']);
        $superadmin->givePermissionTo(Permission::all()); // akses penuh

        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->givePermissionTo([
            'sdm.manage', 'user.manage',
            'setoran.manage', 'setoran.terima',
        ]);

        $manajemen = Role::firstOrCreate(['name' => 'manajemen']);
        $manajemen->givePermissionTo([
            'divisi.manage', 'jabatan.manage',
            'laporan.keuangan.view', 'dashboard.view',
        ]);

        $operasional = Role::firstOrCreate(['name' => 'operasional']);
        $operasional->givePermissionTo([
            'armada.manage', 'trayek.manage', 'rute.manage',
            'tarif.manage', 'kategori-operasional.manage',
            'penjadwalan.manage',
        ]);
    }
}