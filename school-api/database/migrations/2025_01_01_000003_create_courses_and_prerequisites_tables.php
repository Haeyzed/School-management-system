<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up(): void
	{
		Schema::create('courses', function (Blueprint $table) {
			$table->id();
			$table->string('code')->unique();
			$table->string('title');
			$table->text('description')->nullable();
			$table->unsignedInteger('credit_units');
			$table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
			$table->timestamps();
		});

		Schema::create('course_prerequisites', function (Blueprint $table) {
			$table->id();
			$table->foreignId('course_id')->constrained('courses')->cascadeOnDelete();
			$table->foreignId('prerequisite_course_id')->constrained('courses')->cascadeOnDelete();
			$table->unique(['course_id', 'prerequisite_course_id']);
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('course_prerequisites');
		Schema::dropIfExists('courses');
	}
};