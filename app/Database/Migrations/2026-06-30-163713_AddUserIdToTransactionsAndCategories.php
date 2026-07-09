<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUserIdToTransactionsAndCategories extends Migration
{
    public function up()
    {
        // Tambah kolom user_id ke tabel categories
        $this->forge->addColumn('categories', [
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true, // nullable agar data existing tidak bermasalah
                'after'      => 'id',
            ],
        ]);

        // Tambah index dan foreign key user_id ke categories via raw SQL
        $prefix = $this->db->DBPrefix;
        $this->db->query("ALTER TABLE `{$prefix}categories` ADD INDEX `idx_categories_user_id` (`user_id`)");
        $this->db->query("ALTER TABLE `{$prefix}categories` ADD CONSTRAINT `fk_categories_user_id` FOREIGN KEY (`user_id`) REFERENCES `{$prefix}users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE");

        // Tambah kolom user_id ke tabel transactions
        $this->forge->addColumn('transactions', [
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true, // nullable agar data existing tidak bermasalah
                'after'      => 'id',
            ],
        ]);

        // Tambah index dan foreign key user_id ke transactions via raw SQL
        $this->db->query("ALTER TABLE `{$prefix}transactions` ADD INDEX `idx_transactions_user_id` (`user_id`)");
        $this->db->query("ALTER TABLE `{$prefix}transactions` ADD CONSTRAINT `fk_transactions_user_id` FOREIGN KEY (`user_id`) REFERENCES `{$prefix}users`(`id`) ON DELETE CASCADE ON UPDATE CASCADE");
    }

    public function down()
    {
        // Hapus foreign key constraints terlebih dahulu
        $prefix = $this->db->DBPrefix;
        $this->db->query("ALTER TABLE `{$prefix}categories` DROP FOREIGN KEY `fk_categories_user_id`");
        $this->db->query("ALTER TABLE `{$prefix}transactions` DROP FOREIGN KEY `fk_transactions_user_id`");

        // Hapus kolom user_id dari kedua tabel
        $this->forge->dropColumn('categories', 'user_id');
        $this->forge->dropColumn('transactions', 'user_id');
    }
}