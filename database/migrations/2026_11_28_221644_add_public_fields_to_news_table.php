<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('news', function (Blueprint $table) {
            if (! Schema::hasColumn('news', 'slug')) {
                $table->string('slug', 220)->nullable()->unique()->after('title');
            }
            if (! Schema::hasColumn('news', 'summary')) {
                $table->string('summary', 250)->nullable()->after('slug');
            }
            if (! Schema::hasColumn('news', 'published_at')) {
                $table->date('published_at')->nullable()->after('desc');
            }
            if (! Schema::hasColumn('news', 'status')) {
                $table->enum('status', ['draf', 'terbit'])->default('terbit')->after('published_at');
            }
        });

        // Isi otomatis untuk berita lama (data anggota tim tidak hilang)
        DB::table('news')->orderBy('id')->get()->each(function ($row) {
            $update = [];

            if (empty($row->slug)) {
                $update['slug'] = Str::slug(Str::limit($row->title, 150, '')).'-'.$row->id;
            }
            if (empty($row->summary)) {
                $update['summary'] = Str::limit(trim(strip_tags($row->desc)), 245);
            }
            if (empty($row->published_at)) {
                $update['published_at'] = substr($row->created_at ?? now()->toDateTimeString(), 0, 10);
            }

            if ($update) {
                DB::table('news')->where('id', $row->id)->update($update);
            }
        });
    }

    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'summary', 'published_at', 'status']);
        });
    }
};