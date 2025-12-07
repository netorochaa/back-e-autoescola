<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('instructors', function (Blueprint $table) {
            $table->renameColumn('document_photo_path', 'document_front_photo_path');
            $table->string('document_back_photo_path')->nullable()->after('document_photo_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('instructors', function (Blueprint $table) {
            $table->dropColumn('document_back_photo_path');
            $table->renameColumn('document_front_photo_path', 'document_photo_path');
        });
    }
};
