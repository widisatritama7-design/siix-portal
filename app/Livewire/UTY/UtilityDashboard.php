<?php

namespace App\Livewire\UTY;

use App\Models\UTY\DailyReportUtility;
use App\Models\UTY\FindingAbnormality;
use App\Models\UTY\ProjectList;
use Ijpatricio\Mingle\Concerns\InteractsWithMingles;
use Ijpatricio\Mingle\Contracts\HasMingles;
use Livewire\Attributes\Title;
use Livewire\Component;
use Carbon\Carbon;

#[Title('Utility Dashboard')]
class UtilityDashboard extends Component implements HasMingles
{
    use InteractsWithMingles;

    public int $filterMonth;
    public int $filterYear;

    public function mount()
    {
        if (!auth()->user()->can('view daily report utility')
            && !auth()->user()->can('view finding abnormality')
            && !auth()->user()->can('view project list')) {
            abort(403, 'Unauthorized access.');
        }

        $this->filterMonth = (int) date('m');
        $this->filterYear  = (int) date('Y');
    }

    public function component(): string
    {
        return 'resources/js/mingle/Uty/UtilityDashboard/index.js';
    }

    public function mingleData(): array
    {
        return $this->buildData($this->filterMonth, $this->filterYear);
    }

    public function changeFilter(int $month, int $year): array
    {
        $this->filterMonth = $month;
        $this->filterYear  = $year;

        return $this->buildData($month, $year);
    }

    protected function buildData(int $month, int $year): array
    {
        return [
            'dailyReport'        => $this->buildDailyReport($month, $year),
            'findingAbnormality' => $this->buildFindingAbnormality($month, $year),
            'projectList'        => $this->buildProjectList($month, $year),
            'currentMonth'       => $month,
            'currentYear'        => $year,
            'availableYears'     => range(date('Y'), date('Y') - 5),
        ];
    }

    /* =========================================================
     *  HELPER: Weekly buckets (Jumat - Kamis) untuk 1 bulan
     *  - Week pertama: Jumat terakhir bulan sebelumnya s/d Kamis
     *    (full 7 hari, walaupun sebagian besar di bulan sebelumnya,
     *     karena data di-query hanya di range bulan terpilih)
     *  - Week berikutnya: Jumat s/d Kamis
     *  - Week terakhir: dipotong di akhir bulan
     *
     *  Label = periode tanggal (contoh: "27 Nov - 03 Dec")
     * ========================================================= */
    /**
     * @return array<int, array{label:string,start:Carbon,end:Carbon}>
     */
    protected function buildWeekBuckets(int $month, int $year): array
    {
        $firstOfMonth = Carbon::create($year, $month, 1)->startOfDay();
        $lastOfMonth  = Carbon::create($year, $month, 1)->endOfMonth()->endOfDay();

        // Cari Jumat terakhir pada / sebelum tanggal 1 (bisa bulan sebelumnya)
        $firstFriday = $firstOfMonth->copy();
        while ($firstFriday->dayOfWeek !== Carbon::FRIDAY) {
            $firstFriday->subDay();
        }

        $buckets = [];

        // -------------------------------------------------------
        // Iterasi per week: Jumat s/d Kamis (7 hari)
        // Week pertama mulai dari Jumat terakhir sebelum/awal bulan.
        // Week terakhir dipotong di $lastOfMonth.
        // -------------------------------------------------------
        $cursor = $firstFriday->copy();

        while ($cursor->lte($lastOfMonth)) {
            $weekStart = $cursor->copy()->startOfDay();
            $weekEnd   = $cursor->copy()->addDays(6)->endOfDay(); // Kamis

            // Potong di akhir bulan
            if ($weekEnd->gt($lastOfMonth)) {
                $weekEnd = $lastOfMonth->copy();
            }

            $buckets[] = [
                'label' => $weekStart->format('d M') . ' - ' . $weekEnd->format('d M'),
                'start' => $weekStart,
                'end'   => $weekEnd,
            ];

            $cursor->addDays(7);
        }

        return $buckets;
    }

    /* =========================================================
     *  DAILY REPORT
     * ========================================================= */
    protected function buildDailyReport(int $month, int $year): array
    {
        $baseQuery = DailyReportUtility::query()
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year);

        // 1. Stats
        $statusCounts = (clone $baseQuery)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $stats = [
            'open'              => $statusCounts['Open'] ?? 0,
            'on_progress'       => $statusCounts['On Progress'] ?? 0,
            'under_maintenance' => $statusCounts['Under Maintenance'] ?? 0,
            'closed'            => $statusCounts['Closed'] ?? 0,
            'total'             => array_sum($statusCounts),
        ];

        // 2. Categories
        $monthReports      = (clone $baseQuery)->get();
        $grouped           = $monthReports->groupBy('report_category');
        $totalMonthReports = $monthReports->count();

        $allCategories = ['Schedule PM', 'Abnormality', 'Routine Check'];
        $categories    = [];

        foreach ($allCategories as $catName) {
            $items = $grouped->get($catName, collect());
            $count = $items->count();

            $categories[] = [
                'name'              => $catName,
                'open'              => $items->where('status', 'Open')->count(),
                'on_progress'       => $items->where('status', 'On Progress')->count(),
                'under_maintenance' => $items->where('status', 'Under Maintenance')->count(),
                'closed'            => $items->where('status', 'Closed')->count(),
                'total'             => $count,
                'percentage'        => $totalMonthReports > 0
                    ? round(($count / $totalMonthReports) * 100, 1)
                    : 0,
            ];
        }

        // 3. Chart per week (Jumat - Kamis) — SELALU tampil semua week
        $weeksData = [];
        foreach ($this->buildWeekBuckets($month, $year) as $bucket) {
            $count = (clone $baseQuery)
                ->whereBetween('created_at', [$bucket['start'], $bucket['end']])
                ->count();

            $weeksData[] = [
                'label' => $bucket['label'],
                'count' => $count,
            ];
        }

        return [
            'stats'          => $stats,
            'categories'     => $categories,
            'chartData'      => $weeksData,
            'currentMonth'   => $month,
            'currentYear'    => $year,
            'availableYears' => range(date('Y'), date('Y') - 5),
        ];
    }

    /* =========================================================
     *  FINDING ABNORMALITY
     * ========================================================= */
    protected function buildFindingAbnormality(int $month, int $year): array
    {
        $baseQuery = FindingAbnormality::query()
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year);

        // 1. Stats
        $statusCounts = (clone $baseQuery)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $processCounts = (clone $baseQuery)
            ->selectRaw('process_status, count(*) as count')
            ->groupBy('process_status')
            ->pluck('count', 'process_status')
            ->toArray();

        $overdue = (clone $baseQuery)
            ->where('status', 'Open')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', now()->toDateString())
            ->count();

        $stats = [
            'open'      => $statusCounts['Open'] ?? 0,
            'closed'    => $statusCounts['Closed'] ?? 0,
            'analysis'  => $processCounts['Analysis'] ?? 0,
            'temporary' => $processCounts['Temporary'] ?? 0,
            'done'      => $processCounts['Done'] ?? 0,
            'overdue'   => $overdue,
            'total'     => array_sum($statusCounts),
        ];

        // 2. Process breakdown
        $allProcesses = ['Analysis', 'Temporary', 'Done'];
        $processRows  = [];
        $totalMonth   = (clone $baseQuery)->count();

        foreach ($allProcesses as $proc) {
            $items = (clone $baseQuery)->where('process_status', $proc)->get();
            $count = $items->count();

            $processRows[] = [
                'name'       => $proc,
                'open'       => $items->where('status', 'Open')->count(),
                'closed'     => $items->where('status', 'Closed')->count(),
                'overdue'    => $items->filter(
                                    fn($r) => $r->status === 'Open'
                                        && $r->due_date
                                        && Carbon::parse($r->due_date)->lt(today())
                                )->count(),
                'total'      => $count,
                'percentage' => $totalMonth > 0 ? round(($count / $totalMonth) * 100, 1) : 0,
            ];
        }

        // 3. Chart per week (Jumat - Kamis) — SELALU tampil semua week
        $weeksData = [];
        foreach ($this->buildWeekBuckets($month, $year) as $bucket) {
            $count = (clone $baseQuery)
                ->whereBetween('created_at', [$bucket['start'], $bucket['end']])
                ->count();

            $weeksData[] = [
                'label' => $bucket['label'],
                'count' => $count,
            ];
        }

        return [
            'stats'          => $stats,
            'processRows'    => $processRows,
            'chartData'      => $weeksData,
            'currentMonth'   => $month,
            'currentYear'    => $year,
            'availableYears' => range(date('Y'), date('Y') - 5),
        ];
    }

    /* =========================================================
     *  PROJECT LIST
     * ========================================================= */
    protected function buildProjectList(int $month, int $year): array
    {
        $baseQuery = ProjectList::query()
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year);

        $today = Carbon::today();

        // Samakan dengan chart: minggu Jumat - Kamis (current week)
        $startWeek = $today->copy();
        while ($startWeek->dayOfWeek !== Carbon::FRIDAY) {
            $startWeek->subDay();
        }
        $startWeek->startOfDay();
        $endWeek = $startWeek->copy()->addDays(6)->endOfDay();

        // 1. Stats by status
        $statusCounts = (clone $baseQuery)
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $total = array_sum($statusCounts);

        $overdue = (clone $baseQuery)
            ->where('status', 'Open')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', $today->toDateString())
            ->count();

        $dueThisWeek = (clone $baseQuery)
            ->where('status', 'Open')
            ->whereNotNull('due_date')
            ->whereBetween('due_date', [$startWeek->toDateString(), $endWeek->toDateString()])
            ->count();

        $dueToday = (clone $baseQuery)
            ->where('status', 'Open')
            ->whereDate('due_date', $today->toDateString())
            ->count();

        $stats = [
            'open'          => $statusCounts['Open'] ?? 0,
            'closed'        => $statusCounts['Closed'] ?? 0,
            'overdue'       => $overdue,
            'due_this_week' => $dueThisWeek,
            'due_today'     => $dueToday,
            'total'         => $total,
        ];

        // 2. Chart per week (Jumat - Kamis) — SELALU tampil semua week
        $weeksData = [];
        foreach ($this->buildWeekBuckets($month, $year) as $bucket) {
            $count = (clone $baseQuery)
                ->whereBetween('created_at', [$bucket['start'], $bucket['end']])
                ->count();

            $overdueW = (clone $baseQuery)
                ->where('status', 'Open')
                ->whereNotNull('due_date')
                ->whereDate('due_date', '<', $today->toDateString())
                ->whereBetween('created_at', [$bucket['start'], $bucket['end']])
                ->count();

            $weeksData[] = [
                'label'   => $bucket['label'],
                'count'   => $count,
                'overdue' => $overdueW,
            ];
        }

        // 3. Breakdown per status
        $statusRows = [];
        foreach (['Open', 'Closed'] as $status) {
            $items = (clone $baseQuery)->where('status', $status)->get();
            $count = $items->count();

            $overdueCount = $items->filter(
                fn($r) => $status === 'Open'
                    && $r->due_date
                    && Carbon::parse($r->due_date)->lt($today)
            )->count();

            $dueWeekCount = $items->filter(
                fn($r) => $status === 'Open'
                    && $r->due_date
                    && Carbon::parse($r->due_date)->between($startWeek, $endWeek)
            )->count();

            $statusRows[] = [
                'name'          => $status,
                'total'         => $count,
                'overdue'       => $overdueCount,
                'due_this_week' => $dueWeekCount,
                'percentage'    => $total > 0 ? round(($count / $total) * 100, 1) : 0,
            ];
        }

        // 4. Upcoming due (Open, due_date >= today, 5 terdekat)
        $upcoming = (clone $baseQuery)
            ->where('status', 'Open')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '>=', $today->toDateString())
            ->orderBy('due_date')
            ->limit(5)
            ->get()
            ->map(fn($r) => [
                'id'               => $r->id,
                'desc'             => trim(strip_tags($r->desc ?? '')),
                'due_date'         => optional($r->due_date)->format('Y-m-d'),
                'due_date_display' => optional($r->due_date)->format('d/m/Y'),
                'days_left'        => (int) Carbon::today()->diffInDays(Carbon::parse($r->due_date), false),
            ])
            ->toArray();

        // 5. Overdue list (Open, due_date < today, 5 terdekat)
        $overdueList = (clone $baseQuery)
            ->where('status', 'Open')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', $today->toDateString())
            ->orderBy('due_date')
            ->limit(5)
            ->get()
            ->map(fn($r) => [
                'id'               => $r->id,
                'desc'             => trim(strip_tags($r->desc ?? '')),
                'due_date'         => optional($r->due_date)->format('Y-m-d'),
                'due_date_display' => optional($r->due_date)->format('d/m/Y'),
                'days_overdue'     => (int) Carbon::parse($r->due_date)->diffInDays($today),
            ])
            ->toArray();

        return [
            'stats'          => $stats,
            'statusRows'     => $statusRows,
            'chartData'      => $weeksData,
            'upcoming'       => $upcoming,
            'overdueList'    => $overdueList,
            'currentMonth'   => $month,
            'currentYear'    => $year,
            'availableYears' => range(date('Y'), date('Y') - 5),
        ];
    }
}