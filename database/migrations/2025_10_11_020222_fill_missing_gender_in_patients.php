<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $patients = DB::table('patients')
            ->select('id')
            ->whereNull('gender')
            ->orWhereNotIn('gender', ['F', 'M'])
            ->orderBy('id')
            ->get();

        $toggle = true;

        foreach ($patients as $patient) {
            DB::table('patients')
                ->where('id', $patient->id)
                ->update(['gender' => $toggle ? 'F' : 'M']);

            $toggle = ! $toggle;
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('patients')
            ->whereIn('gender', ['F', 'M'])
            ->update(['gender' => null]);
    }
};
