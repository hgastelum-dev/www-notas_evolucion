<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class InsertarPermisoRecepcion extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permisosConsultorio = ['CitaGestionarTodas'];

        foreach($permisosConsultorio as $permisoConsultorio){

            $nuevoPermiso = Permission::create(['name' => $permisoConsultorio]);
        }
    }
}
