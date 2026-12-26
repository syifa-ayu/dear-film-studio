<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('booth_sessions', function (Blueprint $t) {
            $t->id();
            $t->string('path');
            $t->string('caption', 60)->nullable();
            $t->string('frame', 20);
            $t->string('filter', 20);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booth_sessions');
    }
};
