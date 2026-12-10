<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFotoToBuku extends Migration
{
    public function up()
    {
        $this->forge->addColumn('buku', [
            'foto' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'created_by', 
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('buku', 'foto');
    }
}