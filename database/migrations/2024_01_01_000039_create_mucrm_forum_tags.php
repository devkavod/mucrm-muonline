<?php

use MUCRM\engine\database\migrations\migration;
use MUCRM\engine\schema\blueprint;
use MUCRM\engine\schema\schema;

return new class extends migration
{
    public function up(): void
    {
        schema::create_if_not_exists('mucrm_forum_tags', function (blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 40);
            $table->string('slug', 40);
            $table->string('color', 20)->nullable();
            $table->integer('sort_order')->default(0);
            $table->tiny_integer('is_active')->default(1);
            $table->date_time('created_at')->use_current()->nullable();
            $table->date_time('updated_at')->use_current()->nullable();

            $table->unique(['slug']);
            $table->index(['sort_order']);
            $table->index(['is_active']);
        });

        if (schema::has_table('mucrm_forum_topics') && !schema::has_column('mucrm_forum_topics', 'tag_id')) {
            schema::table('mucrm_forum_topics', function (blueprint $table) {
                $table->uuid('tag_id')->nullable();
                $table->index(['tag_id']);
            });
        }

        try {
            \MUCRM\modules\forum\support\forum_service::ensure_tags();
        } catch (\Throwable) {
        }
    }

    public function down(): void
    {
        if (schema::has_table('mucrm_forum_topics') && schema::has_column('mucrm_forum_topics', 'tag_id')) {
            schema::table('mucrm_forum_topics', function (blueprint $table) {
                $table->drop_column('tag_id');
            });
        }

        schema::drop_if_exists('mucrm_forum_tags');
    }
};
