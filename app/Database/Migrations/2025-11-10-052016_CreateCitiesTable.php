<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCitiesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT','constraint' => 11,'unsigned' => true,'auto_increment' => true],
            'state_id' => ['type' => 'INT','constraint' => 11,'unsigned' => true],
            'name' => ['type' => 'VARCHAR','constraint' => 100],
            'population' => ['type' => 'INT','null' => true],
            'is_active' => ['type' => 'BOOLEAN','default' => true],
            'created_at' => ['type' => 'DATETIME','null' => true],
            'updated_at' => ['type' => 'DATETIME','null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('state_id', 'states', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('cities');
    }

    public function down()
    {
        //
    }
}
