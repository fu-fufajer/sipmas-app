<?php

namespace App\Exports;

use App\Models\Report;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ReportExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Report::with('admin')->get();
    }

    public function headings(): array
    {
        return ['No', 'Nama Admin', 'Judul', 'Deskripsi'];
    }

    // mengisi td
    public function map($report): array
    {
        return [
            ++$this->key,
            $report->admin->name,
            $report->report_title,
            $report->report_content,
        ];
    }
}
