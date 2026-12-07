
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registros_chamadas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('triagem_id')
                ->nullable()
                ->constrained('triagens')
                ->nullOnDelete();

            $table->foreignId('paciente_id')
                ->nullable()
                ->constrained('pacientes')
                ->nullOnDelete();

            $table->foreignId('funcionario_id')
                ->nullable()
                ->constrained('funcionarios')
                ->nullOnDelete();

            $table->string('acao');

            $table->string('status_anterior')->nullable();

            $table->string('status_novo')->nullable();

            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registros_chamadas');
    }
};