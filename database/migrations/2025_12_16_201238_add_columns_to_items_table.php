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
    Schema::table('items', function (Blueprint $table) {
        $table->string('category')->nullable();
        $table->text('experience')->nullable();
        $table->string('image')->nullable();
        $table->string('firstname')->nullable();
        $table->string('lastname')->nullable();
    });
}

public function down(): void
{
    Schema::table('items', function (Blueprint $table) {
        $table->dropColumn([
            'category',
            'experience',
            'image',
            'firstname',
            'lastname',
        ]);
    });
}
};
