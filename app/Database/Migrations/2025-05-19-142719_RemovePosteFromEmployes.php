<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemovePosteFromEmployes extends Migration
{
    public function up()
    {
        $this->forge->dropColumn('employes', 'poste');
    }

    public function down()
    {
        $this->forge->addColumn('employes', [
            'poste' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
        ]);
    }
}
