<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEmployes extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'   => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'auto_increment' => true],
            'nom'  => ['type' => 'VARCHAR', 'constraint' => 100 ],
            'prenom' => ['type' =>'VARCHAR', 'constraint' => 100],
            'email' => ['type' =>'VARCHAR', 'constraint' => 100],
            'poste' => ['type' => 'VARCHAR', 'constraint' => 100], 
            'departement_id' => ['type' => 'INT', 'unsigned' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('departement_id', 'departements', 'CASCADE', 'CASCADE');
        $this->forge->createTable('employes');

    }

    public function down()
    {
        $this->forge->dropTable('employes');
    }
}
