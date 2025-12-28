<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\SiteVisit;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class VisitorChart extends ChartWidget
{
    protected static ?string $heading = 'Grafik Pengunjung (7 Hari Terakhir)';
    
    // Agar grafik tampil lebar penuh
    protected int | string | array $columnSpan = 'full';
    
    // Urutan widget (opsional, agar di paling atas)
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        // Ambil data 7 hari terakhir dari database
        $data = Trend::model(SiteVisit::class)
            ->between(
                start: now()->subDays(7),
                end: now(),
            )
            ->perDay()
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Pengunjung',
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                    'backgroundColor' => '#3b82f6', // Warna Biru
                    'borderColor' => '#3b82f6',
                    'fill' => true,
                ],
            ],
            'labels' => $data->map(fn (TrendValue $value) => $value->date),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}