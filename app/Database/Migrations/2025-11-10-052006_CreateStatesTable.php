<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStatesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT','constraint' => 11,'unsigned' => true,'auto_increment' => true],
            'country_id' => ['type' => 'INT','constraint' => 11,'unsigned' => true],
            'name' => ['type' => 'VARCHAR','constraint' => 100],
            'code' => ['type' => 'VARCHAR','constraint' => 10],
            'created_at' => ['type' => 'DATETIME','null' => true],
            'updated_at' => ['type' => 'DATETIME','null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('country_id', 'countries', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('states');
    }

    public function down()
    {
        //
    }
}
