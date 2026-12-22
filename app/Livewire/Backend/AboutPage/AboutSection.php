<?php

namespace App\Livewire\Backend\AboutPage;

use App\Models\AboutPage;
use App\Models\Image;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class AboutSection extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $page = "About Page", $fieldName, $selectId;
    public $about_title, $about_text, $about_image_1, $about_image_2;
    public $counter_1, $counter_1_text, $counter_2, $counter_2_text, $counter_3, $counter_3_text, $counter_4, $counter_4_text;
    public $skill_section_heading, $skill_section_text, $skill_section_image, $skill_section_video;

    protected $imageFields = ['about_image_1', 'about_image_2', 'skill_section_image'];

    public function mount()
    {
        $about = AboutPage::where('id', 1)->firstOrFail();
        foreach (array_merge($this->imageFields, [
            'about_title', 'about_text', 'counter_1', 'counter_1_text', 'counter_2', 'counter_2_text',
            'counter_3', 'counter_3_text', 'counter_4', 'counter_4_text',
            'skill_section_heading', 'skill_section_text', 'skill_section_video',
        ]) as $f) {
            $this->$f = $about->$f;
        }
    }

    public function openImageModal($field)
    {
        if (in_array($field, $this->imageFields)) {
            $this->fieldName = $field;
            $this->selectId = null;
            $this->dispatch('open-modal');
        }
    }

    public function selectImage($id)
    {
        $image = Image::find($id);
        if ($image && $this->fieldName) {
            $this->selectId = $image->id;
            $this->{$this->fieldName} = $image->image;
        }
    }

    public function save()
    {
        $data = $this->validate([
            'about_title' => 'required|string|max:255',
            'about_text' => 'required|string|max:255',
            'about_image_1' => 'required|string',
            'about_image_2' => 'required|string',
            'counter_1' => 'required|integer|min:0',
            'counter_1_text' => 'required|string|max:255',
            'counter_2' => 'required|integer|min:0',
            'counter_2_text' => 'required|string|max:255',
            'counter_3' => 'required|integer|min:0',
            'counter_3_text' => 'required|string|max:255',
            'counter_4' => 'required|integer|min:0',
            'counter_4_text' => 'required|string|max:255',
            'skill_section_heading' => 'required|string|max:255',
            'skill_section_text' => 'required|string|max:255',
            'skill_section_image' => 'required|string',
            'skill_section_video' => 'nullable|url|max:255',
        ]);
        $data['skill_section_video'] = $data['skill_section_video'] ?: null;

        AboutPage::where('id', 1)->update($data);

        $this->dispatch('alert', ['type' => 'success', 'message' => $this->page . ' has been updated successfully!']);
    }

    public function render()
    {
        return view('livewire.backend.about-page.about-section', [
            'images' => Image::orderBy('id', 'DESC')->paginate(12, ['*'], 'mediaPage'),
        ]);
    }
}
