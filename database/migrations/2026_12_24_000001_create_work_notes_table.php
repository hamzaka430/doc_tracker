<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mysql_chat';

    public function up(): void
    {
        if (!Schema::connection('mysql_chat')->hasTable('work_notes')) {
            Schema::connection('mysql_chat')->create('work_notes', function (Blueprint $table) {
                $table->id();
                $table->text('title')->nullable();
                $table->longText('body')->nullable();
                $table->timestamps();
                $table->index('updated_at');
            });
        }
    }

    public function down(): void
    {
        Schema::connection('mysql_chat')->dropIfExists('work_notes');
    }
};
