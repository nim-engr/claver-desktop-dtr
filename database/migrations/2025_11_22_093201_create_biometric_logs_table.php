<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up()
    {
    Schema::create('biometric_logs', function (Blueprint $table) {
        $table->id();

        // FK to employees table
        $table->foreignId('employee_id')
              ->nullable()
              ->constrained('employees')
              ->onDelete('cascade');

        // ZKTeco CSV raw fields
        $table->string('raw_pin');              // biometric number
        $table->dateTime('log_day_time');       // timestamp
        $table->integer('log_month');           // month category
        $table->integer('log_year');            // year category
        $table->string('verify_mode')->nullable();
        $table->string('in_out_mode')->nullable();
        $table->string('work_code')->nullable();
        $table->string('reserved')->nullable();

        $table->softDeletes();
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('biometric_logs');
    }
};
