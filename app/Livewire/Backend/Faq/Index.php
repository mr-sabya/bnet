<?php

namespace App\Livewire\Backend\Faq;

use App\Models\Faq;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $page = "FAQ", $search = "", $deleteId, $faqId, $question, $answer;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function resetFields()
    {
        $this->faqId = null;
        $this->question = '';
        $this->answer = '';
        $this->resetValidation();
    }

    public function store()
    {
        $data = $this->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string|max:5000',
        ]);

        if ($this->faqId) {
            Faq::findOrFail($this->faqId)->update($data);
            $msg = 'updated';
        } else {
            Faq::create($data);
            $msg = 'added';
        }

        $this->resetFields();
        $this->dispatch('alert', ['type' => 'success', 'message' => $this->page . " has been $msg successfully!"]);
    }

    public function edit($id)
    {
        $faq = Faq::findOrFail($id);
        $this->faqId = $faq->id;
        $this->question = $faq->question;
        $this->answer = $faq->answer;
    }

    public function getDeleteId($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        Faq::find($this->deleteId)?->delete();
        $this->resetFields();
        $this->dispatch('alert', ['type' => 'success', 'message' => $this->page . ' has been deleted successfully!']);
    }

    public function render()
    {
        return view('livewire.backend.faq.index', [
            'faqs' => Faq::when($this->search, fn($q) => $q->where('question', 'like', "%{$this->search}%"))
                ->orderBy('id', 'ASC')->paginate(15),
        ]);
    }
}
