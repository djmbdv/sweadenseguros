<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEstadoToPolizas extends Migration
{
    public function up()
    {
        $this->forge->addColumn('polizas', [
            'estado' => [
                'type' => 'VARCHAR',
                'constraint' => 30,
                'null' => false,
                'default' => 'No pagado',
                'after' => 'embarcado_por',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('polizas', 'estado');
    }
}