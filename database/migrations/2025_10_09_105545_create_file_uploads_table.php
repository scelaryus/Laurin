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
        Schema::create('file_uploads', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('interview_id')->nullable()->constrained()->onDelete('cascade');
            
            // File information
            $table->string('original_name');
            $table->string('filename');
            $table->string('file_path');
            $table->string('file_type');
            $table->string('mime_type');
            $table->bigInteger('file_size');
            $table->string('file_extension');
            
            // File categorization
            $table->enum('category', ['resume', 'portfolio', 'certificate', 'document', 'image', 'video', 'audio', 'other'])->default('document');
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->json('metadata')->nullable(); // Store additional file metadata
            
            // File status and processing
            $table->enum('status', ['uploading', 'processing', 'ready', 'error', 'deleted'])->default('uploading');
            $table->text('processing_error')->nullable();
            $table->timestamp('processed_at')->nullable();
            
            // Security and access
            $table->boolean('is_public')->default(false);
            $table->string('access_token')->nullable(); // For secure file access
            $table->timestamp('expires_at')->nullable(); // File expiration
            
            // File validation
            $table->boolean('is_validated')->default(false);
            $table->text('validation_errors')->nullable();
            $table->timestamp('validated_at')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['user_id', 'category']);
            $table->index(['interview_id', 'category']);
            $table->index('status');
            $table->index('file_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('file_uploads');
    }
};
