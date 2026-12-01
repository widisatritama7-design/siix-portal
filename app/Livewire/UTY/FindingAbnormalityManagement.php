<?php

namespace App\Livewire\UTY;

use App\Exports\FindingAbnormalityExport;
use App\Models\UTY\FindingAbnormality;
use Ijpatricio\Mingle\Concerns\InteractsWithMingles;
use Ijpatricio\Mingle\Contracts\HasMingles;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Title('Finding Abnormality')]
class FindingAbnormalityManagement extends Component implements HasMingles
{
    use InteractsWithMingles;
    use WithFileUploads;

    public int $perPage = 10;
    public int $page = 1;

    public $photoBeforeFiles = [];
    public $photoAfterFiles  = [];

    public function mount()
    {
        if (!auth()->user()->can('view finding abnormality')) {
            abort(403, 'Unauthorized access.');
        }
    }

    public function component(): string
    {
        return 'resources/js/mingle/Uty/FindingAbnormality/index.js';
    }

    public function exportExcel(array $filters): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        return (new FindingAbnormalityExport($filters))->download();
    }

    public function mingleData(): array
    {
        $permissions = [
            'canCreate' => auth()->user()->can('create finding abnormality'),
            'canEdit'   => auth()->user()->can('edit finding abnormality'),
            'canDelete' => auth()->user()->can('delete finding abnormality'),
        ];

        $paginator = FindingAbnormality::query()
            ->with('creator')
            ->select(
                'id', 'problem', 'desc', 'remarks', 'status', 'due_date',
                'photo_before', 'photo_after', 'process_status',
                'created_by', 'created_at', 'updated_at'
            )
            ->orderBy('id', 'desc')
            ->paginate($this->perPage, ['*'], 'page', $this->page);

        return [
            'rows' => collect($paginator->items())
                ->map(fn ($r) => [
                    'id'               => $r->id,
                    'problem'          => $r->problem,
                    'desc'             => $r->desc,
                    'remarks'          => $r->remarks,
                    'status'           => $r->status,
                    'due_date'         => optional($r->due_date)->format('Y-m-d'),
                    'due_date_display' => optional($r->due_date)->format('d/m/Y'),
                    'pic_name'         => $r->creator ? $r->creator->name : '-',
                    'photo_before'        => collect($r->photo_before ?? [])->map(fn ($p) => Storage::url($p))->toArray(),
                    'photo_before_paths'  => $r->photo_before ?? [],
                    'photo_after'         => collect($r->photo_after ?? [])->map(fn ($p) => Storage::url($p))->toArray(),
                    'photo_after_paths'   => $r->photo_after ?? [],
                    'process_status'   => $r->process_status,
                    'created_at'       => optional($r->created_at)->format('d/m/Y H:i'),
                    'updated_at'       => optional($r->updated_at)->format('d/m/Y H:i'),
                ])
                ->toArray(),

            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page'    => $paginator->lastPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
                'from'         => $paginator->firstItem(),
                'to'           => $paginator->lastItem(),
            ],

            'permissions' => $permissions,

            'options' => [
                'statuses'         => ['Open', 'Closed'],
                'process_statuses' => ['Analysis', 'Temporary', 'Done'],
            ],
        ];
    }

    public function gotoPage(int $page): array
    {
        $this->page = max(1, $page);
        return $this->mingleData();
    }

    public function save(array $payload): array
    {
        $isEdit = !empty($payload['id']);

        if (!$isEdit && !auth()->user()->can('create finding abnormality')) {
            return ['success' => false, 'message' => 'You do not have permission to create!'];
        }
        if ($isEdit && !auth()->user()->can('edit finding abnormality')) {
            return ['success' => false, 'message' => 'You do not have permission to edit!'];
        }

        // Validasi problem
        $cleanProblem = trim(strip_tags($payload['problem'] ?? ''));
        if ($cleanProblem === '') {
            return ['success' => false, 'message' => 'Problem is required.'];
        }

        // Upload file baru
        $newBefore = [];
        foreach ($this->photoBeforeFiles ?? [] as $file) {
            $newBefore[] = $file->store('uty/finding-abnormality/before', 'public');
        }
        $newAfter = [];
        foreach ($this->photoAfterFiles ?? [] as $file) {
            $newAfter[] = $file->store('uty/finding-abnormality/after', 'public');
        }

        $existingBefore = $payload['photo_before_existing'] ?? [];
        $existingAfter  = $payload['photo_after_existing'] ?? [];

        $data = [
            'problem'    => clean($payload['problem']),
            'desc'       => trim((string) ($payload['desc'] ?? '')) ? clean($payload['desc']) : null,
            'remarks'    => trim((string) ($payload['remarks'] ?? '')) ? clean($payload['remarks']) : null,
            'due_date'   => !empty($payload['due_date']) ? $payload['due_date'] : null,
            'updated_by' => auth()->id(),
        ];

        if ($isEdit) {
            $row = FindingAbnormality::find($payload['id']);
            if (!$row) {
                return ['success' => false, 'message' => 'Data not found'];
            }
            if ($row->status === 'Closed') {
                return ['success' => false, 'message' => 'Closed records cannot be edited'];
            }

            foreach (array_diff($row->photo_before ?? [], $existingBefore) as $path) {
                Storage::disk('public')->delete($path);
            }
            foreach (array_diff($row->photo_after ?? [], $existingAfter) as $path) {
                Storage::disk('public')->delete($path);
            }

            $data['photo_before'] = array_values(array_merge($existingBefore, $newBefore));
            $data['photo_after']  = array_values(array_merge($existingAfter, $newAfter));

            $row->update($data);
            $message = 'Finding abnormality updated successfully';
        } else {
            $data['photo_before']   = $newBefore;
            $data['photo_after']    = $newAfter;
            $data['created_by']     = auth()->id();
            $data['status']         = 'Open';       // default
            $data['process_status'] = 'Analysis';   // default
            FindingAbnormality::create($data);
            $message = 'Finding abnormality created successfully';
        }

        $this->photoBeforeFiles = [];
        $this->photoAfterFiles  = [];

        return [
            'success' => true,
            'message' => $message,
            'data'    => $this->mingleData(),
        ];
    }

    public function updateStatus(int $id, string $status): array
    {
        if (!auth()->user()->can('edit finding abnormality')) {
            return ['success' => false, 'message' => 'You do not have permission to update status!'];
        }

        if (!in_array($status, ['Open', 'Closed'], true)) {
            return ['success' => false, 'message' => 'Invalid status'];
        }

        $row = FindingAbnormality::find($id);
        if (!$row) {
            return ['success' => false, 'message' => 'Data not found'];
        }
        if ($row->status === 'Closed') {
            return ['success' => false, 'message' => 'Closed records cannot be updated'];
        }
        if ($row->status === $status) {
            return ['success' => false, 'message' => 'Status is already ' . $status];
        }

        $row->update([
            'status'     => $status,
            'updated_by' => auth()->id(),
        ]);

        return [
            'success' => true,
            'message' => "Status updated to {$status}",
            'data'    => $this->mingleData(),
        ];
    }

    public function updateProcessStatus(int $id, string $processStatus): array
    {
        if (!auth()->user()->can('edit finding abnormality')) {
            return ['success' => false, 'message' => 'You do not have permission!'];
        }

        if (!in_array($processStatus, ['Analysis', 'Temporary', 'Done'], true)) {
            return ['success' => false, 'message' => 'Invalid process status'];
        }

        $row = FindingAbnormality::find($id);
        if (!$row) {
            return ['success' => false, 'message' => 'Data not found'];
        }
        if ($row->status === 'Closed') {
            return ['success' => false, 'message' => 'Closed records cannot be updated'];
        }

        $row->update([
            'process_status' => $processStatus,
            'updated_by'     => auth()->id(),
        ]);

        return [
            'success' => true,
            'message' => "Process status updated to {$processStatus}",
            'data'    => $this->mingleData(),
        ];
    }

    public function deleteRow(int $id): array
    {
        if (!auth()->user()->can('delete finding abnormality')) {
            return ['success' => false, 'message' => 'You do not have permission to delete!'];
        }

        $row = FindingAbnormality::find($id);
        if (!$row) {
            return ['success' => false, 'message' => 'Data not found'];
        }
        if ($row->status !== 'Open') {
            return ['success' => false, 'message' => 'Only Open findings can be deleted'];
        }

        foreach (($row->photo_before ?? []) as $p) {
            Storage::disk('public')->delete($p);
        }
        foreach (($row->photo_after ?? []) as $p) {
            Storage::disk('public')->delete($p);
        }

        $row->delete();

        return [
            'success' => true,
            'message' => 'Finding abnormality deleted successfully',
            'data'    => $this->mingleData(),
        ];
    }
}