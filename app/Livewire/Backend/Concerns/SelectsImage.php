<?php

namespace App\Livewire\Backend\Concerns;

use App\Models\Image;

/**
 * Media-library picker used by single-image forms ($image holds the stored path).
 */
trait SelectsImage
{
    public $image, $selectId;

    public function resetImage()
    {
        $this->image = '';
        $this->selectId = null;
    }

    public function openImageModal()
    {
        $this->dispatch('open-modal');
    }

    public function selectImage($id)
    {
        $image = Image::find($id);
        if ($image) {
            $this->selectId = $image->id;
            $this->image = $image->image;
        }
    }
}
