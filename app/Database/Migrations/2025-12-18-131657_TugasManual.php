<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TugasManual extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nim' => [
                'type'       => 'VARCHAR', // Relasi ke tabel users pake NIM
                'constraint' => '20',
            ],
            'judul_tugas' => [
                'type'       => 'VARCHAR',
                'constraint' => '200',
            ],
            'matkul' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'deskripsi' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'deadline' => [
                'type' => 'DATETIME',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['Belum', 'Proses', 'Selesai'],
                'default'    => 'Belum',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('tugas_manual');
    }

    public function down()
    {
        $this->forge->dropTable('tugas_manual');
    }
}
