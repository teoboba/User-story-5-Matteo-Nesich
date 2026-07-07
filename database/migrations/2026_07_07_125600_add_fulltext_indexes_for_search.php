<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            return;
        }

        DB::statement('ALTER TABLE announcements ADD FULLTEXT INDEX announcements_title_description_fulltext (title, description)');
        DB::statement('ALTER TABLE categories ADD FULLTEXT INDEX categories_name_fulltext (name)');
    }

    public function down()
    {
        if (DB::connection()->getDriverName() === 'sqlite') {
            return;
        }

        DB::statement('ALTER TABLE announcements DROP INDEX announcements_title_description_fulltext');
        DB::statement('ALTER TABLE categories DROP INDEX categories_name_fulltext');
    }
};
