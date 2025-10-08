<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class InventoryExport implements FromArray, WithHeadings
{
    public function __construct(private array $rows) {}

    public function array(): array
    {
        return array_map(fn($r) => [
            $r['drug'],
            $r['category'],
            $r['stock'],
            $r['expiry'],
            $r['status']
        ], $this->rows);
    }

    public function headings(): array
    {
        return ['Drug', 'Category', 'Stock', 'Expiry', 'Status'];
    }
}
