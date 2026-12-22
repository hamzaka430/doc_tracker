<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        $c = Schema::connection('mysql_chat');
        $c->table('chat_messages', function (Blueprint $t) use ($c) {
            if (!$c->hasColumn('chat_messages','attachment_name')) $t->string('attachment_name')->nullable();
            if (!$c->hasColumn('chat_messages','attachment_mime')) $t->string('attachment_mime')->nullable();
            if (!$c->hasColumn('chat_messages','attachment_data')) $t->longText('attachment_data')->nullable();
        });
    }
    public function down(): void {
        Schema::connection('mysql_chat')->table('chat_messages', function (Blueprint $t) {
            $t->dropColumn(['attachment_name','attachment_mime','attachment_data']);
        });
    }
};
