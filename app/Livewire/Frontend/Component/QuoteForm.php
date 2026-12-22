<?php

namespace App\Livewire\Frontend\Component;

use App\Models\Package;
use App\Models\Quote;
use Livewire\Component;

class QuoteForm extends Component
{
    public $name, $phone, $email, $package_id, $address, $district_id, $city_id;


    public function resetFields()
    {
        $this->name = '';
        $this->phone = '';
        $this->email = '';
        $this->package_id = '';
        $this->address = '';
        $this->district_id = '';
        $this->city_id = '';
    }

    public function updatedDistrictId()
    {
        $this->city_id = '';
    }

    public function mount($id = '')
    {
        if($id != ''){
            $this->package_id = $id;
        }
    }

    /**
     * Email the site admin about a new request. Never blocks the visitor if mail fails.
     */
    protected function notifyAdmin(Quote $quote): void
    {
        try {
            $to = \App\Models\Setting::where('id', 1)->value('email');
            if (!$to) {
                return;
            }
            $package = \App\Models\Package::find($quote->package_id);
            $quote->loadMissing(['city', 'district']);
            $body = "New connection request\n\n"
                . "Name: {$quote->name}\nPhone: {$quote->phone}\nEmail: " . ($quote->email ?: '-') . "\n"
                . "Area: " . trim(($quote->city->name ?? '') . ', ' . ($quote->district->name ?? ''), ', ') . "\n"
                . "Package: " . ($package->name ?? '-') . "\nAddress: {$quote->address}\n\n"
                . route('admin.quote.index');
            \Illuminate\Support\Facades\Mail::raw($body, function ($m) use ($to) {
                $m->to($to)->subject('New connection request - ' . config('app.name'));
            });
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Quote notification mail failed: ' . $e->getMessage());
        }
    }

    public function store()
    {
        // dd($this->email);
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'package_id' => ['required'],
            'address' => ['required', 'string', 'max:255'],
            'district_id' => ['nullable', 'exists:districts,id'],
            'city_id' => ['nullable', \Illuminate\Validation\Rule::exists('cities', 'id')->where('district_id', $this->district_id)],
        ], [
            'package_id.required' => 'Please select a package',
        ]);

        try {


            $quote = Quote::create([
                'name' => $this->name,
                'phone' => $this->phone,
                'email' => $this->email,
                'package_id' => $this->package_id,
                'address' => $this->address,
                'district_id' => $this->district_id ?: null,
                'city_id' => $this->city_id ?: null,
            ]);

            $this->notifyAdmin($quote);

            $this->resetFields();

            session()->flash('success', 'Thank you for your request. We will contact you soon!!');
        } catch (\Exception $ex) {
            session()->flash('error', 'Something went wrong!');
        }
    }
    public function render()
    {
        return view('livewire.frontend.component.quote-form', [
            'packages' => Package::orderBy('id', 'ASC')->get(),
            'districts' => \App\Models\District::orderBy('name')->get(),
            'cities' => $this->district_id ? \App\Models\City::where('district_id', $this->district_id)->orderBy('name')->get() : collect(),
        ]);
    }
}
