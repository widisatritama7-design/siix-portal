<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_uty_finding_abnormality', function (Blueprint $table) {
            $table->id();
            $table->text('problem');                              // deskripsi masalah (wajib)
            $table->text('desc')->nullable();                     // detail tambahan
            $table->text('remarks')->nullable();                  // catatan
            $table->string('status')->default('Open');            // Open / On Progress / Closed
            $table->date('due_date')->nullable();                 // target penyelesaian
            $table->json('photo_before')->nullable();             // array path foto sebelum
            $table->json('photo_after')->nullable();              // array path foto sesudah
            $table->string('process_status')->default('Pending'); // Pending / In Process / Done
            $table->string('closure_status')->default('Open');    // Open / Closed
            $table->foreignId('created_by')->nullable();
            $table->foreignId('updated_by')->nullable();
            $table->timestamps();

            $table->index(['status', 'due_date']);
            $table->index('closure_status');
            $table->index('process_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_uty_finding_abnormality');
    }
};