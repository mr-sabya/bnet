<?php

namespace App\Livewire\Backend\AboutList;

use App\Models\AboutList;
use Livewire\Component;

class Index extends Component
{
    public $page = "About Point", $deleteId, $itemId, $name;

    public function resetFields()
    {
        $this->itemId = null;
        $this->name = '';
        $this->resetValidation();
    }

    public function store()
    {
        $data = $this->validate(['name' => 'required|string|max:255']);

        if ($this->itemId) {
            AboutList::findOrFail($this->itemId)->update($data);
            $msg = 'updated';
        } else {
            AboutList::create($data);
            $msg = 'added';
        }

        $this->resetFields();
        $this->dispatch('alert', ['type' => 'success', 'message' => $this->page . " has been $msg successfully!"]);
    }

    public function edit($id)
    {
        $item = AboutList::findOrFail($id);
        $this->itemId = $item->id;
        $this->name = $item->name;
    }

    public function getDeleteId($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        AboutList::find($this->deleteId)?->delete();
        $this->resetFields();
        $this->dispatch('alert', ['type' => 'success', 'message' => $this->page . ' has been deleted successfully!']);
    }

    public function render()
    {
        return view('livewire.backend.about-list.index', [
            'items' => AboutList::orderBy('id', 'ASC')->get(),
        ]);
    }
}
