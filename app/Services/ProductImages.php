<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Тауар суреттерін жаппай басқару.
 * Суреттер database/seeders/images қалтасында тауар атауының slug-ы бойынша сақталады:
 *   "HyperX Cloud III" → hyperx-cloud-iii.jpg
 * Осылайша migrate:fresh --seed кейін суреттер автоматты түрде қайта қосылады.
 */
class ProductImages
{
    public const EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public static function folder(): string
    {
        return database_path('seeders/images');
    }

    public static function fileBase(Product $product): string
    {
        return Str::slug($product->name);
    }

    /** Жүктелген суреттерді database/seeders/images қалтасына көшіру */
    public function export(): array
    {
        File::ensureDirectoryExists(self::folder());
        $done = [];

        foreach (Product::whereNotNull('image')->get() as $product) {
            if (! Storage::disk('public')->exists($product->image)) {
                continue;
            }
            $ext = strtolower(pathinfo($product->image, PATHINFO_EXTENSION)) ?: 'jpg';
            $target = self::folder().'/'.self::fileBase($product).'.'.$ext;
            File::copy(Storage::disk('public')->path($product->image), $target);
            $done[] = [$product->name, basename($target)];
        }

        return $done;
    }

    /** database/seeders/images қалтасындағы суреттерді тауарларға қосу */
    public function import(bool $force = false): array
    {
        $attached = [];
        $missing = [];

        foreach (Product::orderBy('name')->get() as $product) {
            if ($product->image && ! $force && Storage::disk('public')->exists($product->image)) {
                continue;
            }

            $source = $this->findSource($product);
            if (! $source) {
                $missing[] = [$product->name, self::fileBase($product).'.jpg'];
                continue;
            }

            $path = 'products/'.basename($source);
            Storage::disk('public')->put($path, File::get($source));
            $product->update(['image' => $path]);
            $attached[] = [$product->name, basename($source)];
        }

        return [$attached, $missing];
    }

    private function findSource(Product $product): ?string
    {
        foreach (self::EXTENSIONS as $ext) {
            $file = self::folder().'/'.self::fileBase($product).'.'.$ext;
            if (File::exists($file)) {
                return $file;
            }
        }

        return null;
    }
}
