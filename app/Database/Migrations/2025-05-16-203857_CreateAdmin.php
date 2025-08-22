<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAdmin extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'  => ['type' => 'INT', 'constriant' => 5, 'unsigned' => true, 'auto_increment'],
            'nom' => ['type' => 'varchar', 'constraint' => 100],
            'email' => ['type' => 'varchar', 'constraint' => 100],
            'motdepass' => ['type' => 'varchar', 'constraint' => 255],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('admin');
    }

    public function down()
    {
        $this->forge->dropTable('admin');
    }
}
