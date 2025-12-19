<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProyekAkhirTables extends Migration
{
    public function up()
    {
        // --- 1. TABEL CV (BIODATA) ---
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nim'         => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true], // KUNCI UTAMA: Link ke user login
            'nama'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'alamat'      => ['type' => 'TEXT', 'null' => true],
            'email'       => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'no_hp'       => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'deskripsi'   => ['type' => 'TEXT', 'null' => true],
            'foto'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true], // Buat nyimpen nama file upload
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('tb_cv');

        // --- 2. TABEL PENDIDIKAN ---
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nim'          => ['type' => 'VARCHAR', 'constraint' => 20], // Link ke user
            'jenjang'      => ['type' => 'VARCHAR', 'constraint' => 50], // SD, SMP, SMA, Kuliah
            'nama_sekolah' => ['type' => 'VARCHAR', 'constraint' => 100],
            'tahun_masuk'  => ['type' => 'YEAR', 'constraint' => 4, 'null' => true],
            'tahun_lulus'  => ['type' => 'YEAR', 'constraint' => 4, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('tb_pendidikan');

        // --- 3. TABEL AKTIVITAS (REALTIME CRUD) ---
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nim'            => ['type' => 'VARCHAR', 'constraint' => 20], // Link ke user
            'tanggal'        => ['type' => 'DATE'],
            'jam'            => ['type' => 'TIME'],
            'nama_aktivitas' => ['type' => 'VARCHAR', 'constraint' => 200],
            'keterangan'     => ['type' => 'TEXT', 'null' => true],
            'file_bukti'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true], // Foto/Video
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('tb_aktivitas');
    }

    public function down()
    {
        // Kalo mau rollback/hapus tabel
        $this->forge->dropTable('tb_aktivitas');
        $this->forge->dropTable('tb_pendidikan');
        $this->forge->dropTable('tb_cv');
    }
}
