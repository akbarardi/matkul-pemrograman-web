<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AlterNews extends Migration
{
    public function up()
    {
        $this->forge->addColumn('news', [
            'slug' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'unique'     => true,
                'after'      => 'title'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('news', 'slug');
    }
}
