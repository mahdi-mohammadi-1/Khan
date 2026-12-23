<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

final class SharedPageSections
{
    // These display slots read their content from the home page or a collection.
    private const SLOTS = [
        'about' => [1, 2, 4],
        'activities' => [2, 5],
        'products' => [1, 2],
        'projects' => [1, 3],
        'services' => [1, 5],
    ];

    public static function keys(string $page): array
    {
        return array_map(fn (int $index) => 'section-'.$index, self::SLOTS[$page] ?? []);
    }

    public static function checkWrite(int $pageId, string $key): void
    {
        $page = DB::table('cms_pages')->where('id', $pageId)->value('key');
        abort_if(in_array($key, self::keys((string) $page), true), 422,
            'این بخش از محتوای مشترک سایت خوانده می‌شود. آن را از بخش اصلی داشبورد ویرایش کنید.');
    }
}
