<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();

            // Dati anagrafici
            $table->string('first_name', 80);
            $table->string('last_name', 120);
            $table->enum('gender', ['M', 'F', 'Altro'])->nullable();
            $table->string('fiscal_code', 16)->unique();

            // Età e date
            $table->date('birth_date')->nullable();                // per calcolare l’età
            $table->unsignedTinyInteger('age')->nullable();        // opzionale, utile per report veloci

            // Parametri clinici
            $table->decimal('bmi', 4, 1)->nullable();              // es. 23.4
            $table->decimal('hba1c', 3, 1)->nullable();            // es. 7.2 (%)
            $table->unsignedSmallInteger('fasting_glucose')->nullable(); // mg/dL
            $table->unsignedSmallInteger('sbp')->nullable();       // pressione sistolica
            $table->unsignedSmallInteger('dbp')->nullable();       // pressione diastolica
            $table->unsignedSmallInteger('cholesterol')->nullable(); // mg/dL

            $table->boolean('smoker')->default(false);
            $table->string('therapy')->nullable();                 // es. Metformina, Insulina, ecc.
            $table->string('diagnosis')->nullable();               // es. Diabete tipo 2
            $table->date('last_visit_at')->nullable();
            $table->text('notes')->nullable();

            // (Opzionale) Medico referente collegato agli utenti dell’app
            // Richiede la tabella "users" (Breeze/Jetstream la creano già).
            $table->foreignId('doctor_id')->nullable()
                  ->constrained('users')->nullOnDelete();

            // Indici utili per ricerche/ordinamenti frequenti
            $table->index(['last_name', 'first_name']);
            $table->index('age');
            $table->index('last_visit_at');

            $table->timestamps();
            // $table->softDeletes(); // se vuoi cancellazione “soft”, decommenta e aggiungi SoftDeletes nel Model
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
