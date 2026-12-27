<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddClienteFacturacionFieldsToPolizas extends Migration
{
    public function up()
    {
        $this->forge->addColumn('polizas', [
            'cliente_ruc' => [
                'type' => 'VARCHAR',
                'constraint' => 32,
                'null' => true,
                'after' => 'a_favor',
            ],
            'cliente_email' => [
                'type' => 'VARCHAR',
                'constraint' => 160,
                'null' => true,
                'after' => 'cliente_ruc',
            ],
            'cliente_direccion' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'cliente_email',
            ],
            'cliente_telefono' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
                'after' => 'cliente_direccion',
            ],
            'cliente_ciudad' => [
                'type' => 'VARCHAR',
                'constraint' => 120,
                'null' => true,
                'after' => 'cliente_telefono',
            ],
            'cliente_observaciones_facturacion' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'cliente_ciudad',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('polizas', [
            'cliente_ruc',
            'cliente_email',
            'cliente_direccion',
            'cliente_telefono',
            'cliente_ciudad',
            'cliente_observaciones_facturacion',
        ]);
    }
}