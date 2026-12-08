<?php

namespace App\Console\Commands;

use App\Services\ProductImages;
use Illuminate\Console\Command;

class ImportProductImages extends Command
{
    protected $signature = 'products:import-images {--force : Суреті бар тауарларды да жаңарту}';

    protected $description = 'database/seeders/images қалтасындағы суреттерді тауарларға қосу';

    public function handle(ProductImages $images): int
    {
        [$attached, $missing] = $images->import((bool) $this->option('force'));

        if ($attached) {
            $this->table(['Тауар', 'Файл'], $attached);
        }
        $this->info(count($attached).' сурет қосылды.');

        if ($missing) {
            $this->newLine();
            $this->warn('Суреті жоқ тауарлар (файлды осы атпен '.ProductImages::folder().' қалтасына салыңыз):');
            $this->table(['Тауар', 'Күтілетін файл атауы'], $missing);
        }

        return self::SUCCESS;
    }
}
