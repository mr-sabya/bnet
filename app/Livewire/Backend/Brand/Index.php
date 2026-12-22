<?php

namespace App\Livewire\Backend\Brand;

use App\Livewire\Backend\Concerns\SelectsImage;
use App\Models\Brand;
use App\Models\Image;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination, SelectsImage;

    public $page = "Brand", $deleteId, $brandId, $name, $link;

    public function resetFields()
    {
        $this->brandId = null;
        $this->name = '';
        $this->link = '';
        $this->resetImage();
        $this->resetValidation();
    }

    public function store()
    {
        $data = $this->validate([
            'name' => 'required|string|max:255',
            'image' => 'required',
            'link' => 'nullable|url|max:255',
        ]);
        $data['link'] = $data['link'] ?: null;

        if ($this->brandId) {
            Brand::findOrFail($this->brandId)->update($data);
            $msg = 'updated';
        } else {
            Brand::create($data);
            $msg = 'added';
        }

        $this->resetFields();
        $this->dispatch('alert', ['type' => 'success', 'message' => $this->page . " has been $msg successfully!"]);
    }

    public function edit($id)
    {
        $brand = Brand::findOrFail($id);
        $this->brandId = $brand->id;
        $this->name = $brand->name;
        $this->link = $brand->link;
        $this->image = $brand->image;
    }

    public function getDeleteId($id)
    {
        $this->deleteId = $id;
    }

    public function delete()
    {
        Brand::find($this->deleteId)?->delete();
        $this->resetFields();
        $this->dispatch('alert', ['type' => 'success', 'message' => $this->page . ' has been deleted successfully!']);
    }

    public function render()
    {
        return view('livewire.backend.brand.index', [
            'brands' => Brand::orderBy('id', 'ASC')->paginate(15),
            'images' => Image::orderBy('id', 'DESC')->paginate(12, ['*'], 'mediaPage'),
        ]);
    }
}
