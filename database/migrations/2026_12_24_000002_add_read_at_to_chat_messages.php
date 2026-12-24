<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
    public function up(): void {
        $c = Schema::connection('mysql_chat');
        if (!$c->hasColumn('chat_messages','read_at')) {
            $c->table('chat_messages', fn(Blueprint $t) => $t->timestamp('read_at')->nullable()->after('is_read'));
        }
        // Existing seen messages: life starts from last update time.
        DB::connection('mysql_chat')->table('chat_messages')->where('is_read', true)->whereNull('read_at')
            ->update(['read_at' => DB::raw('updated_at')]);
    }
    public function down(): void {
        Schema::connection('mysql_chat')->table('chat_messages', fn(Blueprint $t) => $t->dropColumn('read_at'));
    }
};
