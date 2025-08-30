<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Category;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('courses', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('description')->nullable();
        $table->date('start_date');
        $table->date('end_date');
        $table->string('location'); 
        $table->foreignIdFor(User::class, 'instructor_id')->constrained()->onDelete('cascade');
        $table->decimal('fee', 8, 2)->default(0);
        $table->foreignIdFor(Category::class)->nullable()->constrained()->onDelete('set null');;
        $table->boolean('is_public')->default(true);
        $table->enum('status', ['active', 'completed'])->default('active');
        $table->boolean('archived')->default(false);
        $table->integer('capacity')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
