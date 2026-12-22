<div>
@if($districts->count())
<section class="coverage">
    <div class="container">
        <form class="coverage__card reveal" wire:submit.prevent="check">
            <div class="coverage__intro">
                <h2>Is BNET available in your area?</h2>
                <p>Pick your area and send a request. We will confirm coverage by phone.</p>
            </div>
            <div class="coverage__field">
                <label for="cov-district">District</label>
                <select class="no-nice" id="cov-district" wire:model.live="district_id">
                    <option value="">Select district</option>
                    @foreach($districts as $district)
                    <option value="{{ $district->id }}">{{ $district->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="coverage__field">
                <label for="cov-city">Area / City</label>
                <select class="no-nice" id="cov-city" wire:model="city_id" @disabled(!$district_id)>
                    <option value="">Select area</option>
                    @foreach($cities as $city)
                    <option value="{{ $city->id }}">{{ $city->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn">Check &amp; request</button>
        </form>
    </div>
</section>
@endif
</div>
