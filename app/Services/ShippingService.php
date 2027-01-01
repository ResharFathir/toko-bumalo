<?php

namespace App\Services;

class ShippingService
{
    /**
     * @return array<string, array{key: string, label: string, description: string, eta: string, cost: float}>
     */
    public function options(): array
    {
        $settings = Store::settings();

        $zones = json_decode($settings->shipping_zones ?? '{}', true) ?: [];
        uksort($zones, fn ($a, $b) => strlen((string) $b) <=> strlen((string) $a));

        return [
            'pickup' => [
                'key' => 'pickup',
                'label' => 'Ambil di Toko (Pekanbaru)',
                'description' => 'Ambil langsung di Jl. Durian, Pekanbaru tanpa ongkir.',
                'eta' => 'Siap dalam 2 jam kerja',
                'cost' => 0.0,
            ],
            'local' => [
                'key' => 'local',
                'label' => 'Kurir Lokal Pekanbaru',
                'description' => 'Pengantaran cepat area Kota Pekanbaru.',
                'eta' => 'Same day / 1 hari kerja',
                'cost' => (float) $settings->local,
            ],
            'regular' => [
                'key' => 'regular', 'zones' => $zones,
                'label' => 'Ekspedisi Reguler Nasional',
                'description' => 'Pengiriman ke seluruh Indonesia dengan resi pelacakan.',
                'eta' => '2–5 hari kerja',
                'cost' => (float) $settings->regular,
            ],
        ];
    }

    /**
     * @return array{key: string, label: string, description: string, eta: string, cost: float}|null
     */
    public function find(?string $key): ?array
    {
        if ($key === null) {
            return null;
        }

        return $this->options()[$key] ?? null;
    }

    public function cost(?string $key, string $postalCode = ''): float
    {
        $option = $this->find($key);
        if ($key === 'regular') {
            foreach ($option['zones'] as $prefix => $price) {
                if (str_starts_with($postalCode, (string) $prefix)) {
                    return (float) $price;
                }
            }
        }

        return $option['cost'] ?? 0.0;
    }

    public function quote(): string
    {
        // Keep the comparison stable when the JSON session driver converts 0.0 to 0.
        return json_encode($this->options(), JSON_THROW_ON_ERROR);
    }

    public function label(?string $key): string
    {
        return $this->find($key)['label'] ?? 'Pengiriman standar';
    }
}
