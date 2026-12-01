<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_uty_project_list', function (Blueprint $table) {
            $table->id();
            $table->text('desc');
            $table->text('remarks')->nullable();
            $table->date('due_date')->nullable();
            $table->string('status', 20)->default('Open'); // Open | Closed
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('status');
            $table->index('due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_uty_project_list');
    }
};