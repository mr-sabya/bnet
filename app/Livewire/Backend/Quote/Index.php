<?php

namespace App\Livewire\Backend\Quote;

use App\Models\Quote;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $page = "Connection Request", $shortby = "id", $short = "DESC", $search = "", $statusFilter = "";
    public $deleteId, $quoteId, $quote, $status, $note;

    public function clearShort()
    {
        $this->shortby = "id";
        $this->short = "DESC";
        $this->statusFilter = "";
        $this->search = "";
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function view($id)
    {
        $this->quote = Quote::with(['package', 'district', 'city'])->findOrFail($id);
        $this->quoteId = $this->quote->id;
        $this->status = $this->quote->status;
        $this->note = $this->quote->note;
    }

    public function quickStatus($id, $status)
    {
        if (!array_key_exists($status, Quote::STATUSES)) {
            return;
        }
        Quote::findOrFail($id)->update(['status' => $status]);
        $this->dispatch('alert', ['type' => 'success', 'message' => 'Status updated!']);
    }

    public function update()
    {
        $this->validate([
            'status' => 'required|in:' . implode(',', array_keys(Quote::STATUSES)),
            'note' => 'nullable|string|max:1000',
        ]);

        Quote::findOrFail($this->quoteId)->update([
            'status' => $this->status,
            'note' => $this->note,
        ]);

        $this->quote = null;
        $this->dispatch('alert', ['type' => 'success', 'message' => $this->page . ' has been updated successfully!']);
    }

    public function closeView()
    {
        $this->quote = null;
    }

    public function getDeleteId($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        try {
            Quote::findOrFail($this->deleteId)->delete();
            $this->dispatch('alert', ['type' => 'success', 'message' => $this->page . ' has been deleted successfully!']);
        } catch (\Exception $e) {
            $this->dispatch('alert', ['type' => 'error', 'message' => 'Something went wrong!']);
        }
    }

    public function render()
    {
        $allowedSort = ['id', 'name', 'created_at', 'status'];
        $sortBy = in_array($this->shortby, $allowedSort) ? $this->shortby : 'id';
        $dir = strtoupper($this->short) === 'ASC' ? 'ASC' : 'DESC';

        $quotes = Quote::with(['package', 'district', 'city'])
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->when($this->search, fn($q) => $q->where(function ($q) {
                $q->where('name', 'like', "%{$this->search}%")
                    ->orWhere('phone', 'like', "%{$this->search}%")
                    ->orWhere('address', 'like', "%{$this->search}%");
            }))
            ->orderBy($sortBy, $dir)
            ->paginate(15);

        return view('livewire.backend.quote.index', [
            'quotes' => $quotes,
            'counts' => Quote::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }
}
