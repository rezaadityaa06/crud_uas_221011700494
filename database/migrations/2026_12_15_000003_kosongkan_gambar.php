    <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // kosongkan gambar supaya pakai foto default
        DB::table('campaigns')->update(['gambar' => null]);
    }

    public function down(): void
    {
        //
    }
};