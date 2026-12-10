<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // العهد والصيانة تُدار عبر API الشؤون. لا تُنشأ views على قاعدة البوابة.
    }

    public function down(): void
    {
        //
    }
};
