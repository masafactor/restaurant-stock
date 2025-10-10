<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // 両方許容（closed / completed）を一時的に共存させる
        DB::statement("
            ALTER TABLE purchase_orders
            MODIFY status ENUM('draft','submitted','received','closed','completed')
            NOT NULL DEFAULT 'draft'
        ");

        // completed → closed に戻す
        DB::statement("
            UPDATE purchase_orders
            SET status = 'closed'
            WHERE status = 'completed'
        ");

        // completed を削除して確定
        DB::statement("
            ALTER TABLE purchase_orders
            MODIFY status ENUM('draft','submitted','received','closed')
            NOT NULL DEFAULT 'draft'
        ");
    }

    public function down(): void
    {
        // 逆手順（また completed を導入し直す）
        DB::statement("
            ALTER TABLE purchase_orders
            MODIFY status ENUM('draft','submitted','received','closed','completed')
            NOT NULL DEFAULT 'draft'
        ");

        DB::statement("
            UPDATE purchase_orders
            SET status = 'completed'
            WHERE status = 'closed'
        ");

        DB::statement("
            ALTER TABLE purchase_orders
            MODIFY status ENUM('draft','submitted','received','completed')
            NOT NULL DEFAULT 'draft'
        ");
    }
};
