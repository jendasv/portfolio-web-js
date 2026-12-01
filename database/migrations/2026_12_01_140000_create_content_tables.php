<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Columns marked "translatable" hold {"en": …, "de": …, "cs": …} (spatie/laravel-translatable).
        Schema::create('projects', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->jsonb('kind'); // translatable
            $table->jsonb('title'); // translatable
            $table->jsonb('summary'); // translatable
            $table->jsonb('points')->nullable(); // translatable, list of strings per locale
            $table->string('stack')->nullable();
            $table->string('url')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();

            $table->index(['is_published', 'sort']);
        });

        Schema::create('case_studies', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->unique()->constrained()->cascadeOnDelete();
            $table->jsonb('title'); // translatable
            $table->jsonb('lead')->nullable(); // translatable
            $table->string('client')->nullable();
            $table->jsonb('role')->nullable(); // translatable
            $table->string('period')->nullable();
            $table->string('stack')->nullable();
            $table->jsonb('problem')->nullable(); // translatable, Markdown
            $table->jsonb('solution')->nullable(); // translatable, Markdown
            $table->jsonb('diagram')->nullable(); // {source, hub, targets[]} — technical labels, not translated
            $table->jsonb('diagram_caption')->nullable(); // translatable
            $table->jsonb('decisions')->nullable(); // translatable, list of Markdown lines per locale
            $table->jsonb('result')->nullable(); // translatable, Markdown
            $table->jsonb('metrics')->nullable(); // list of {value, label: {en, de, cs}}
            $table->jsonb('takeaway')->nullable(); // translatable, Markdown
            $table->timestamps();
        });

        Schema::create('references', function (Blueprint $table): void {
            $table->id();
            $table->jsonb('quote'); // translatable
            $table->string('name');
            $table->string('role')->nullable();
            $table->string('company')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('faqs', function (Blueprint $table): void {
            $table->id();
            $table->string('page')->default('services');
            $table->jsonb('question'); // translatable
            $table->jsonb('answer'); // translatable
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();

            $table->index(['page', 'is_published', 'sort']);
        });

        // No IP address is stored (privacy). Rows are pruned after 12 months.
        Schema::create('contact_messages', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('company')->nullable();
            $table->string('topic');
            $table->text('message');
            $table->string('locale', 2);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('references');
        Schema::dropIfExists('case_studies');
        Schema::dropIfExists('projects');
    }
};
