<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->enum('role', ['student','company','admin'])->default('student');
            $t->string('formation')->nullable();
            $t->string('skills')->nullable();
            $t->string('cv_url')->nullable();
            $t->string('company_name')->nullable();
            $t->string('city')->nullable();
        });
        Schema::create('offers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('company_id')->constrained('users')->cascadeOnDelete();
            $t->string('title'); $t->text('description');
            $t->string('domain'); $t->string('city'); $t->string('duration');
            $t->string('skills_required')->nullable();
            $t->date('deadline');
            $t->enum('status', ['open','closed'])->default('open');
            $t->timestamps();
        });
        Schema::create('applications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('offer_id')->constrained()->cascadeOnDelete();
            $t->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $t->enum('status', ['sent','seen','interview','accepted','refused'])->default('sent');
            $t->text('message')->nullable();
            $t->timestamps();
            $t->unique(['offer_id','student_id']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('applications');
        Schema::dropIfExists('offers');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['role','formation','skills','cv_url','company_name','city']));
    }
};
