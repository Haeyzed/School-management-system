<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up(): void
	{
		Schema::create('students', function (Blueprint $table) {
			$table->id();
			$table->foreignId('user_id')->constrained()->cascadeOnDelete();
			$table->string('student_number')->unique();
			$table->enum('status', ['active', 'suspended', 'graduated', 'withdrawn'])->default('active');
			$table->foreignId('program_id')->nullable()->constrained()->nullOnDelete();
			$table->date('admission_date');
			$table->date('graduation_date')->nullable();
			$table->timestamps();
		});

		Schema::create('program_courses', function (Blueprint $table) {
			$table->id();
			$table->foreignId('program_id')->constrained()->cascadeOnDelete();
			$table->foreignId('course_id')->constrained()->cascadeOnDelete();
			$table->unique(['program_id', 'course_id']);
		});

		Schema::create('enrollments', function (Blueprint $table) {
			$table->id();
			$table->foreignId('student_id')->constrained()->cascadeOnDelete();
			$table->foreignId('course_offering_id')->constrained()->cascadeOnDelete();
			$table->enum('status', ['enrolled', 'waitlisted', 'dropped'])->default('enrolled');
			$table->timestamps();
		});

		Schema::create('grades', function (Blueprint $table) {
			$table->id();
			$table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
			$table->string('letter', 2);
			$table->decimal('points', 3, 2);
			$table->string('remarks')->nullable();
			$table->timestamps();
		});

		Schema::create('attendance_records', function (Blueprint $table) {
			$table->id();
			$table->foreignId('enrollment_id')->constrained()->cascadeOnDelete();
			$table->date('session_date');
			$table->enum('status', ['present', 'absent', 'late', 'excused']);
			$table->string('notes')->nullable();
			$table->timestamps();
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('attendance_records');
		Schema::dropIfExists('grades');
		Schema::dropIfExists('enrollments');
		Schema::dropIfExists('program_courses');
		Schema::dropIfExists('students');
	}
};