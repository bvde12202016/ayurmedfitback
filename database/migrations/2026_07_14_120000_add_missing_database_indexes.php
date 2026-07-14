<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddMissingDatabaseIndexes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 1. product_disease product_id
        try {
            Schema::table('product_disease', function (Blueprint $table) {
                $table->index('product_id');
            });
        } catch (\Throwable $e) {
            // Index might already exist
        }

        // 2. product_disease disease_id
        try {
            Schema::table('product_disease', function (Blueprint $table) {
                $table->index('disease_id');
            });
        } catch (\Throwable $e) {
            // Index might already exist
        }

        // 3. size_variant product_id
        try {
            Schema::table('size_variant', function (Blueprint $table) {
                $table->index('product_id');
            });
        } catch (\Throwable $e) {
            // Index might already exist
        }

        // 4. gallery product_id
        try {
            Schema::table('gallery', function (Blueprint $table) {
                $table->index('product_id');
            });
        } catch (\Throwable $e) {
            // Index might already exist
        }

        // 5. product_attribute product_id
        try {
            Schema::table('product_attribute', function (Blueprint $table) {
                $table->index('product_id');
            });
        } catch (\Throwable $e) {
            // Index might already exist
        }

        // 6. user_details user_id
        try {
            Schema::table('user_details', function (Blueprint $table) {
                $table->index('user_id');
            });
        } catch (\Throwable $e) {
            // Index might already exist
        }

        // 7. shipping_cost shipping_id & weight (with invalid date default fix)
        try {
            DB::statement("ALTER TABLE `shipping_cost` MODIFY `created_at` timestamp NULL DEFAULT NULL, MODIFY `updated_at` timestamp NULL DEFAULT NULL");
            Schema::table('shipping_cost', function (Blueprint $table) {
                $table->index(['shipping_id', 'weight']);
            });
        } catch (\Throwable $e) {
            // Index might already exist
        }

        // 8. carts user_id & order_id
        try {
            Schema::table('carts', function (Blueprint $table) {
                $table->index(['user_id', 'order_id']);
            });
        } catch (\Throwable $e) {
            // Index might already exist
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // 1. carts user_id & order_id
        try {
            Schema::table('carts', function (Blueprint $table) {
                $table->dropIndex(['user_id', 'order_id']);
            });
        } catch (\Throwable $e) {
            // Index might not exist
        }

        // 2. shipping_cost shipping_id & weight
        try {
            Schema::table('shipping_cost', function (Blueprint $table) {
                $table->dropIndex(['shipping_id', 'weight']);
            });
        } catch (\Throwable $e) {
            // Index might not exist
        }

        // 3. user_details user_id
        try {
            Schema::table('user_details', function (Blueprint $table) {
                $table->dropIndex(['user_id']);
            });
        } catch (\Throwable $e) {
            // Index might not exist
        }

        // 4. product_attribute product_id
        try {
            Schema::table('product_attribute', function (Blueprint $table) {
                $table->dropIndex(['product_id']);
            });
        } catch (\Throwable $e) {
            // Index might not exist
        }

        // 5. gallery product_id
        try {
            Schema::table('gallery', function (Blueprint $table) {
                $table->dropIndex(['product_id']);
            });
        } catch (\Throwable $e) {
            // Index might not exist
        }

        // 6. size_variant product_id
        try {
            Schema::table('size_variant', function (Blueprint $table) {
                $table->dropIndex(['product_id']);
            });
        } catch (\Throwable $e) {
            // Index might not exist
        }

        // 7. product_disease product_id
        try {
            Schema::table('product_disease', function (Blueprint $table) {
                $table->dropIndex(['product_id']);
            });
        } catch (\Throwable $e) {
            // Index might not exist
        }

        // 8. product_disease disease_id
        try {
            Schema::table('product_disease', function (Blueprint $table) {
                $table->dropIndex(['disease_id']);
            });
        } catch (\Throwable $e) {
            // Index might not exist
        }
    }
}
