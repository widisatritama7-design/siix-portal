<?php

namespace App\Livewire\UTY;

use App\Models\UTY\ProjectList;
use Ijpatricio\Mingle\Concerns\InteractsWithMingles;
use Ijpatricio\Mingle\Contracts\HasMingles;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Project List')]
class ProjectListManagement extends Component implements HasMingles
{
    use InteractsWithMingles;

    public int $perPage = 10;
    public int $page = 1;

    public function mount()
    {
        if (!auth()->user()->can('view project list')) {
            abort(403, 'Unauthorized access.');
        }
    }

    public function component(): string
    {
        return 'resources/js/mingle/Uty/ProjectList/index.js';
    }

    public function mingleData(): array
    {
        $permissions = [
            'canCreate' => auth()->user()->can('create project list'),
            'canEdit'   => auth()->user()->can('edit project list'),
            'canDelete' => auth()->user()->can('delete project list'),
        ];

        $paginator = ProjectList::query()
            ->with('creator')
            ->select('id', 'desc', 'remarks', 'due_date', 'status', 'created_by', 'created_at', 'updated_at')
            ->orderBy('id', 'desc')
            ->paginate($this->perPage, ['*'], 'page', $this->page);

        return [
            'rows' => collect($paginator->items())
                ->map(fn ($r) => [
                    'id'               => $r->id,
                    'desc'             => $r->desc,
                    'remarks'          => $r->remarks,
                    'status'           => $r->status,
                    'due_date'         => optional($r->due_date)->format('Y-m-d'),
                    'due_date_display' => optional($r->due_date)->format('d/m/Y'),
                    'pic_name'         => $r->creator ? $r->creator->name : '-',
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
                'statuses' => ['Open', 'Closed'],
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

        if (!$isEdit && !auth()->user()->can('create project list')) {
            return ['success' => false, 'message' => 'You do not have permission to create!'];
        }
        if ($isEdit && !auth()->user()->can('edit project list')) {
            return ['success' => false, 'message' => 'You do not have permission to edit!'];
        }

        // Validasi desc (wajib, mendukung rich text)
        $cleanDesc = trim(strip_tags($payload['desc'] ?? ''));
        if ($cleanDesc === '') {
            return ['success' => false, 'message' => 'Description is required.'];
        }

        $data = [
            'desc'       => clean($payload['desc']),
            'remarks'    => trim((string) ($payload['remarks'] ?? '')) ? clean($payload['remarks']) : null,
            'due_date'   => !empty($payload['due_date']) ? $payload['due_date'] : null,
            'updated_by' => auth()->id(),
        ];

        if ($isEdit) {
            $row = ProjectList::find($payload['id']);
            if (!$row) {
                return ['success' => false, 'message' => 'Data not found'];
            }
            if ($row->status === 'Closed') {
                return ['success' => false, 'message' => 'Closed records cannot be edited'];
            }

            $row->update($data);
            $message = 'Project list updated successfully';
        } else {
            $data['created_by'] = auth()->id();
            $data['status']     = 'Open'; // default
            ProjectList::create($data);
            $message = 'Project list created successfully';
        }

        return [
            'success' => true,
            'message' => $message,
            'data'    => $this->mingleData(),
        ];
    }

    public function updateStatus(int $id, string $status): array
    {
        if (!auth()->user()->can('edit project list')) {
            return ['success' => false, 'message' => 'You do not have permission to update status!'];
        }

        if (!in_array($status, ['Open', 'Closed'], true)) {
            return ['success' => false, 'message' => 'Invalid status'];
        }

        $row = ProjectList::find($id);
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

    public function deleteRow(int $id): array
    {
        if (!auth()->user()->can('delete project list')) {
            return ['success' => false, 'message' => 'You do not have permission to delete!'];
        }

        $row = ProjectList::find($id);
        if (!$row) {
            return ['success' => false, 'message' => 'Data not found'];
        }
        if ($row->status !== 'Open') {
            return ['success' => false, 'message' => 'Only Open records can be deleted'];
        }

        $row->delete();

        return [
            'success' => true,
            'message' => 'Project list deleted successfully',
            'data'    => $this->mingleData(),
        ];
    }
}