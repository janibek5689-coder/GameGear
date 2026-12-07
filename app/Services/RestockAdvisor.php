<?php

namespace App\Services;

use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Collection;

/**
 * Интеллектуалды элемент (rule-based):
 * «Ақылды жабдықтау» — сатылым жылдамдығы мен қалдыққа қарап,
 * қай тауарды, қанша данамен, қай жеткізушіден тапсырыс беру керегін ұсынады.
 *
 * Ережелер:
 *  1) avgDaily   = соңғы 30 күнде сатылған дана / 30
 *  2) daysLeft   = stock / avgDaily (қор неше күнге жетеді)
 *  3) leadDays   = ең жылдам жеткізушінің жеткізу мерзімі
 *  4) reorderPoint = avgDaily × leadDays + min_stock
 *  5) stock <= reorderPoint болса → тапсырыс ұсынылады
 *     ұсынылатын сан = avgDaily × 30 + min_stock − stock (кемінде 5)
 *  6) Басымдық: stock = 0 немесе daysLeft < leadDays → «Шұғыл»,
 *               stock <= min_stock → «Жоғары», әйтпесе → «Орташа»
 *  7) Жеткізуші: сатып алу бағасы ең төмен жеткізуші таңдалады
 */
class RestockAdvisor
{
    public const PERIOD_DAYS = 30;

    public function recommendations(): Collection
    {
        // Соңғы 30 күндегі сатылымдар (болдырылмаған тапсырыстар бойынша), бір сұраныспен
        $sold = OrderItem::query()
            ->selectRaw('product_id, SUM(quantity) as qty')
            ->whereHas('order', fn ($q) => $q
                ->where('status', '!=', 'cancelled')
                ->where('created_at', '>=', now()->subDays(self::PERIOD_DAYS)))
            ->groupBy('product_id')
            ->pluck('qty', 'product_id');

        return Product::with('suppliers')->active()->get()
            ->map(function (Product $p) use ($sold) {
                $sold30 = (int) ($sold[$p->id] ?? 0);
                $avgDaily = $sold30 / self::PERIOD_DAYS;
                $daysLeft = $avgDaily > 0 ? $p->stock / $avgDaily : null; // null = сатылым жоқ
                $leadDays = (int) ($p->suppliers->min('pivot.lead_days') ?? 7);
                $reorderPoint = (int) ceil($avgDaily * $leadDays) + $p->min_stock;

                if ($p->stock > $reorderPoint) {
                    return null; // тапсырыс қажет емес
                }

                $qty = max(5, (int) ceil($avgDaily * self::PERIOD_DAYS) + $p->min_stock - $p->stock);
                $supplier = $p->suppliers->sortBy('pivot.purchase_price')->first();

                if ($p->stock === 0 || ($daysLeft !== null && $daysLeft < $leadDays)) {
                    $priority = ['Шұғыл', 'danger', 3];
                } elseif ($p->stock <= $p->min_stock) {
                    $priority = ['Жоғары', 'warning', 2];
                } else {
                    $priority = ['Орташа', 'info', 1];
                }

                return (object) [
                    'product' => $p,
                    'sold30' => $sold30,
                    'avgDaily' => round($avgDaily, 2),
                    'daysLeft' => $daysLeft !== null ? (int) floor($daysLeft) : null,
                    'leadDays' => $leadDays,
                    'reorderPoint' => $reorderPoint,
                    'qty' => $qty,
                    'supplier' => $supplier,
                    'priority' => $priority,
                    'reason' => $this->reason($p, $sold30, $daysLeft, $leadDays),
                ];
            })
            ->filter()
            ->sortByDesc(fn ($r) => [$r->priority[2], $r->sold30])
            ->values();
    }

    private function reason(Product $p, int $sold30, ?float $daysLeft, int $leadDays): string
    {
        if ($p->stock === 0) {
            return __('Қоймада қалмады — сатылым тоқтап тұр.');
        }
        if ($daysLeft !== null && $daysLeft < $leadDays) {
            return __('Қор ~:days күнге жетеді, ал жеткізу :lead күн алады.', ['days' => floor($daysLeft), 'lead' => $leadDays]);
        }
        if ($p->stock <= $p->min_stock) {
            return __('Қалдық ең аз шектен (:min) төмен.', ['min' => $p->min_stock]);
        }

        return __('30 күнде :sold дана сатылды, қор тапсырыс нүктесіне жетті.', ['sold' => $sold30]);
    }
}
