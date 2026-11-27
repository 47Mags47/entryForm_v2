<?php

use App\Models\Administrate\Division;
use App\Models\Base\User;
use App\Models\Auth\Role;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('base__user_pivot_division', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained(User::getTableName());
            $table->foreignId('division_id')->constrained(Division::getTableName());
            $table->foreignId('role_id')->constrained(Role::getTableName());

            // У пользователя только одна роль в каждой организации
            $table->unique(['user_id', 'division_id']);

            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('base__user_pivot_division');
    }
};
