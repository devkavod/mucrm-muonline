<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::create_if_not_exists('mucrm_donations', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('account', 10)->nullable();
            $table->integer('price');
            $table->string('institution', 50)->default('mercadopago')->nullable();
            $table->string('external_reference', 100)->nullable()->unique();
            $table->string('payment_id', 100)->nullable();
            $table->string('status', 50)->default('pending')->nullable();
            $table->integer('coin_id');
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();
        });

        schema::create_if_not_exists('mucrm_finance_entries', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type', 20);
            $table->string('title', 150);
            $table->string('description', 500)->nullable();
            $table->string('category', 50)->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('status', 20)->default('paid');
            $table->date('due_date')->nullable();
            $table->date_time('paid_at')->nullable();
            $table->string('payment_method', 50)->nullable();
            $table->string('receipt')->nullable();
            $table->string('reference', 100)->nullable();
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->index(['type', 'status']);
            $table->index(['created_at']);
        });
    }

    public function down(): void
    {
        schema::drop_if_exists('mucrm_finance_entries');
        schema::drop_if_exists('mucrm_donations');
    }
};
