<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ruangan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_ruangan')->unique();
            $table->timestamps();
        });

        $namaRuangans = DB::table('mata_kuliahs')
            ->whereNotNull('ruangan')
            ->distinct()
            ->pluck('ruangan')
            ->filter()
            ->push('C602')
            ->unique()
            ->values();

        $timestamps = now();
        DB::table('ruangan')->insertOrIgnore(
            $namaRuangans->map(fn (string $namaRuangan): array => [
                'nama_ruangan' => $namaRuangan,
                'created_at' => $timestamps,
                'updated_at' => $timestamps,
            ])->all()
        );

        Schema::table('mata_kuliahs', function (Blueprint $table) {
            $table->foreignId('ruangan_id')->nullable()->after('jam')->constrained('ruangan');
        });

        foreach (DB::table('ruangan')->get(['id', 'nama_ruangan']) as $ruangan) {
            DB::table('mata_kuliahs')
                ->where('ruangan', $ruangan->nama_ruangan)
                ->update(['ruangan_id' => $ruangan->id]);
        }

        Schema::table('mata_kuliahs', function (Blueprint $table) {
            $table->dropColumn('ruangan');
        });
    }

    public function down(): void
    {
        Schema::table('mata_kuliahs', function (Blueprint $table) {
            $table->string('ruangan')->nullable();
        });

        foreach (DB::table('ruangan')->get(['id', 'nama_ruangan']) as $ruangan) {
            DB::table('mata_kuliahs')
                ->where('ruangan_id', $ruangan->id)
                ->update(['ruangan' => $ruangan->nama_ruangan]);
        }

        Schema::table('mata_kuliahs', function (Blueprint $table) {
            $table->dropForeign(['ruangan_id']);
            $table->dropColumn('ruangan_id');
        });

        Schema::dropIfExists('ruangan');
    }
};
