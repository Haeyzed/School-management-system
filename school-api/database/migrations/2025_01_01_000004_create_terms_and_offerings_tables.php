<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up(): void
	{
		Schema::create('terms', function (Blueprint $table) {
			$table->id();
			$table->string('name');
			$table->string('type');
			$table->string('academic_year');
			$table->timestamp('registration_opens_at')->nullable();
			$table->timestamp('registration_closes_at')->nullable();
			$table->timestamps();
		});

		Schema::create('instructors', function (Blueprint $table) {
			$table->id();
			$table->foreignId('user_id')->constrained()->cascadeOnDelete();
			$table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
			$table->string('employee_number')->unique();
			$table->string('title')->nullable();
			$table->timestamps();
		});

		Schema::create('course_offerings', function (Blueprint $table) {
			$table->id();
			$table->foreignId('course_id')->constrained()->cascadeOnDelete();
			$table->foreignId('term_id')->constrained()->cascadeOnDelete();
			$table->foreignId('instructor_id')->nullable()->constrained()->nullOnDelete();
			$table->unsignedInteger('capacity')->default(50);
			$table->string('room')->nullable();
			$table->json('schedule_json')->nullable();
			$table->timestamps();
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('course_offerings');
		Schema::dropIfExists('instructors');
		Schema::dropIfExists('terms');
	}
};