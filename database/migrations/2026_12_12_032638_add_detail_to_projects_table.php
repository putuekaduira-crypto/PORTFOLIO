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
    Schema::table('projects', function (Blueprint $table) {
        $table->text('home_detail')->nullable();
        $table->text('about_detail')->nullable();
        $table->text('projects_detail')->nullable();
        $table->text('contact_detail')->nullable();
    });
}

public function down(): void
{
    Schema::table('projects', function (Blueprint $table) {
        $table->dropColumn(['home_detail', 'about_detail', 'projects_detail', 'contact_detail']);
    });
}
};
