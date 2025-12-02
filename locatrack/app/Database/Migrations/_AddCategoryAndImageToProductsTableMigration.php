<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class _AddCategoryAndImageToProductsTableMigration extends Migration
{
    public function up()
    {
        // Fields that need to be added to the 'products' table
        $fields = [
            // 1. Add 'category' column (required by the product form)
            'category' => [
                'type' => 'VARCHAR',
                'constraint' => '100',
                'after' => 'stock',
            ],
            // 2. Add 'image' column (the one causing the error)
            'image' => [
                'type' => 'VARCHAR',
                'constraint' => '255',
                'null' => true, // Allows products without an image
                'after' => 'category',
            ],
        ];

        $this->forge->addColumn('products', $fields);
    }

    public function down()
    {
        // When rolling back the migration, remove the added columns
        $this->forge->dropColumn('products', ['category', 'image']);
    }
}