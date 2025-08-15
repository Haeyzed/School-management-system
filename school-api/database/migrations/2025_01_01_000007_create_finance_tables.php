<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
	public function up(): void
	{
		Schema::create('fees', function (Blueprint $table) {
			$table->id();
			$table->string('code')->unique();
			$table->string('name');
			$table->decimal('amount', 12, 2);
			$table->string('currency', 3)->default('USD');
			$table->timestamps();
		});

		Schema::create('invoices', function (Blueprint $table) {
			$table->id();
			$table->foreignId('student_id')->constrained()->cascadeOnDelete();
			$table->decimal('total_amount', 12, 2);
			$table->string('currency', 3)->default('USD');
			$table->enum('status', ['draft', 'issued', 'paid', 'overdue', 'void'])->default('draft');
			$table->date('due_date')->nullable();
			$table->timestamps();
		});

		Schema::create('invoice_items', function (Blueprint $table) {
			$table->id();
			$table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
			$table->string('description');
			$table->decimal('amount', 12, 2);
			$table->timestamps();
		});

		Schema::create('payments', function (Blueprint $table) {
			$table->id();
			$table->foreignId('invoice_id')->constrained()->cascadeOnDelete();
			$table->decimal('amount', 12, 2);
			$table->string('method')->default('cash');
			$table->string('reference')->nullable();
			$table->timestamp('paid_at')->nullable();
			$table->enum('status', ['pending', 'confirmed', 'failed', 'refunded'])->default('pending');
			$table->timestamps();
		});

		Schema::create('scholarships', function (Blueprint $table) {
			$table->id();
			$table->foreignId('student_id')->constrained()->cascadeOnDelete();
			$table->string('name');
			$table->decimal('amount', 12, 2);
			$table->date('starts_at');
			$table->date('ends_at')->nullable();
			$table->timestamps();
		});
	}

	public function down(): void
	{
		Schema::dropIfExists('scholarships');
		Schema::dropIfExists('payments');
		Schema::dropIfExists('invoice_items');
		Schema::dropIfExists('invoices');
		Schema::dropIfExists('fees');
	}
};