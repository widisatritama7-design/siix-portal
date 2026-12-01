<?php

namespace App\Exports;

use App\Models\UTY\FindingAbnormality;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Carbon\Carbon;

class FindingAbnormalityExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    public function __construct(private array $filters = []) {}

    public function query()
    {
        $q = FindingAbnormality::query()->with('creator')->orderBy('id', 'desc');

        if (!empty($this->filters['date_from'])) {
            $q->whereDate('created_at', '>=', $this->filters['date_from']);
        }
        if (!empty($this->filters['date_to'])) {
            $q->whereDate('created_at', '<=', $this->filters['date_to']);
        }
        if (!empty($this->filters['status'])) {
            $q->where('status', $this->filters['status']);
        }
        if (!empty($this->filters['process_status'])) {
            $q->where('process_status', $this->filters['process_status']);
        }
        if (!empty($this->filters['closure_status'])) {
            $q->where('closure_status', $this->filters['closure_status']);
        }
        if (!empty($this->filters['overdue'])) {
            $q->where('status', 'Open')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', now()->toDateString());
        }

        return $q;
    }

    public function headings(): array
    {
        return [
            'No', 'Problem', 'Description', 'Remarks', 'Status',
            'Due Date', 'Process Status', 'Closure Status',
            'PIC', 'Created At',
        ];
    }

    private int $no = 0;

    public function map($row): array
    {
        $this->no++;

        $strip = fn ($html) => trim(strip_tags((string) $html));

        return [
            $this->no,
            $strip($row->problem),
            $strip($row->desc),
            $strip($row->remarks),
            $row->status,
            $row->due_date ? Carbon::parse($row->due_date)->format('d/m/Y') : '-',
            $row->process_status,
            $row->closure_status,
            $row->creator?->name ?? '-',
            optional($row->created_at)->format('d/m/Y H:i'),
        ];
    }
}