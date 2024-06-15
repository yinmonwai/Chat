<?php

use App\Models\ChildCategory;
use App\Models\ParentCategory;
use App\Models\SubCategory;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('answers', function (Blueprint $table) {
            $table->id();
            $table->text('keyword')->nullable();
            $table->longText('name');
            $table->foreignIdFor(ParentCategory::class)->nullable()->constrained()->cascadeOnDelete();
            $table->foreignIdFor(ChildCategory::class)->nullable()->constrained()->cascadeOnDelete();
            $table->foreignIdFor(SubCategory::class)->nullable()->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
        DB::statement('ALTER TABLE answers ADD FULLTEXT(name)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('answers');
    }
};
