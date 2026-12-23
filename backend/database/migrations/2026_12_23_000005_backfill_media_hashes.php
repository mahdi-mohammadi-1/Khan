<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('media_assets')->whereNull('sha256')->orderBy('id')->chunkById(100, function ($assets): void {
            foreach ($assets as $asset) {
                $path = Storage::disk('public')->path($asset->path);
                if (! is_file($path)) {
                    continue;
                }
                $sha256 = hash_file('sha256', $path);
                if (DB::table('media_assets')->where('sha256', $sha256)->exists()) {
                    continue;
                }
                DB::table('media_assets')->where('id', $asset->id)->update(['sha256' => $sha256]);
            }
        });
    }

    public function down(): void
    {
        DB::table('media_assets')->update(['sha256' => null]);
    }
};
