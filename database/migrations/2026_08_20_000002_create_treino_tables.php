<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exercicios', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('grupo_muscular');
            $table->string('equipamento')->nullable();
            $table->text('descricao')->nullable();
            $table->string('video_url')->nullable();
            $table->string('imagem_url')->nullable();
            $table->foreignId('criado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('fichas_treino', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aluno_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('personal_id')->constrained('users')->cascadeOnDelete();
            $table->string('nome');
            $table->string('objetivo')->nullable();
            $table->date('data_inicio');
            $table->date('data_fim')->nullable();
            $table->boolean('ativa')->default(true);
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });

        Schema::create('dias_treino', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ficha_treino_id')->constrained('fichas_treino')->cascadeOnDelete();
            $table->string('nome');
            $table->unsignedInteger('ordem')->default(1);
            $table->unsignedTinyInteger('dia_semana')->nullable()->comment('1=segunda ... 7=domingo, null=sequencial');
            $table->timestamps();
        });

        Schema::create('dia_treino_exercicios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dia_treino_id')->constrained('dias_treino')->cascadeOnDelete();
            $table->foreignId('exercicio_id')->constrained('exercicios')->cascadeOnDelete();
            $table->unsignedInteger('ordem')->default(1);
            $table->unsignedInteger('series');
            $table->string('repeticoes');
            $table->string('carga')->nullable();
            $table->unsignedInteger('descanso_segundos')->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });

        Schema::create('execucoes_treino', function (Blueprint $table) {
            $table->id();
            $table->foreignId('aluno_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('dia_treino_id')->constrained('dias_treino')->cascadeOnDelete();
            $table->date('data_execucao');
            $table->boolean('concluido')->default(true);
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('execucoes_treino');
        Schema::dropIfExists('dia_treino_exercicios');
        Schema::dropIfExists('dias_treino');
        Schema::dropIfExists('fichas_treino');
        Schema::dropIfExists('exercicios');
    }
};
