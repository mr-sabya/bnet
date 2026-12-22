<?php

namespace App\Livewire\Frontend\Component;

use App\Models\City;
use App\Models\District;
use Livewire\Component;

class CoverageChecker extends Component
{
    public $district_id = '', $city_id = '';

    public function updatedDistrictId()
    {
        $this->city_id = '';
    }

    public function check()
    {
        $query = array_filter(['district' => $this->district_id, 'city' => $this->city_id]);

        return $this->redirect(route('quote', $query), navigate: true);
    }

    public function render()
    {
        return view('livewire.frontend.component.coverage-checker', [
            'districts' => District::orderBy('name')->get(),
            'cities' => $this->district_id ? City::where('district_id', $this->district_id)->orderBy('name')->get() : collect(),
        ]);
    }
}
