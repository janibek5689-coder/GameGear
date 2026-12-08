<?php

namespace App\Console\Commands;

use App\Services\ProductImages;
use Illuminate\Console\Command;

class ExportProductImages extends Command
{
    protected $signature = 'products:export-images';

    protected $description = 'Жүктелген тауар суреттерін database/seeders/images қалтасына сақтау';

    public function handle(ProductImages $images): int
    {
        $done = $images->export();

        if (! $done) {
            $this->warn('Суреті бар тауар табылмады.');

            return self::SUCCESS;
        }

        $this->table(['Тауар', 'Файл'], $done);
        $this->info(count($done).' сурет сақталды: '.ProductImages::folder());

        return self::SUCCESS;
    }
}
