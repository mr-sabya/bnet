<div class="row">
    <div class="col-lg-8 mb-5">
        <form wire:submit.prevent="save">
            <div class="card mb-4">
                <div class="card-header"><h4 class="mb-0">About Section</h4></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" class="form-control" wire:model="about_title">
                        @error('about_title') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Intro text</label>
                        <textarea class="form-control" rows="3" wire:model="about_text"></textarea>
                        @error('about_text') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image 1</label>
                        <label class="image-label">
                            <a href="javascript:void(0)" wire:click="openImageModal('about_image_1')">
                                @if($about_image_1)<img src="{{ getFileUrl($about_image_1) }}" />@else<h4>Upload Image</h4>@endif
                            </a>
                        </label>
                        @error('about_image_1') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image 2 (main)</label>
                        <label class="image-label">
                            <a href="javascript:void(0)" wire:click="openImageModal('about_image_2')">
                                @if($about_image_2)<img src="{{ getFileUrl($about_image_2) }}" />@else<h4>Upload Image</h4>@endif
                            </a>
                        </label>
                        @error('about_image_2') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <p class="text-muted mb-0">Bullet points are managed in <a href="{{ route('admin.about-list.index') }}" wire:navigate>About List</a>.</p>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header"><h4 class="mb-0">Counters</h4></div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-4">                    <div class="mb-3">
                        <label class="form-label">Counter 1 number</label>
                        <input type="number" class="form-control" wire:model="counter_1">
                        @error('counter_1') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
</div>
                        <div class="col-8">                    <div class="mb-3">
                        <label class="form-label">Label</label>
                        <input type="text" class="form-control" wire:model="counter_1_text">
                        @error('counter_1_text') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
</div>
                    </div>
                    <div class="row">
                        <div class="col-4">                    <div class="mb-3">
                        <label class="form-label">Counter 2 number</label>
                        <input type="number" class="form-control" wire:model="counter_2">
                        @error('counter_2') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
</div>
                        <div class="col-8">                    <div class="mb-3">
                        <label class="form-label">Label</label>
                        <input type="text" class="form-control" wire:model="counter_2_text">
                        @error('counter_2_text') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
</div>
                    </div>
                    <div class="row">
                        <div class="col-4">                    <div class="mb-3">
                        <label class="form-label">Counter 3 number</label>
                        <input type="number" class="form-control" wire:model="counter_3">
                        @error('counter_3') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
</div>
                        <div class="col-8">                    <div class="mb-3">
                        <label class="form-label">Label</label>
                        <input type="text" class="form-control" wire:model="counter_3_text">
                        @error('counter_3_text') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
</div>
                    </div>
                    <div class="row">
                        <div class="col-4">                    <div class="mb-3">
                        <label class="form-label">Counter 4 number</label>
                        <input type="number" class="form-control" wire:model="counter_4">
                        @error('counter_4') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
</div>
                        <div class="col-8">                    <div class="mb-3">
                        <label class="form-label">Label</label>
                        <input type="text" class="form-control" wire:model="counter_4_text">
                        @error('counter_4_text') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
</div>
                    </div>
                </div>
            </div>
            <div class="card mb-4">
                <div class="card-header"><h4 class="mb-0">Experience / Skill Section</h4></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Heading</label>
                        <input type="text" class="form-control" wire:model="skill_section_heading">
                        @error('skill_section_heading') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Text</label>
                        <textarea class="form-control" rows="3" wire:model="skill_section_text"></textarea>
                        @error('skill_section_text') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Image</label>
                        <label class="image-label">
                            <a href="javascript:void(0)" wire:click="openImageModal('skill_section_image')">
                                @if($skill_section_image)<img src="{{ getFileUrl($skill_section_image) }}" />@else<h4>Upload Image</h4>@endif
                            </a>
                        </label>
                        @error('skill_section_image') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Video URL (YouTube, optional)</label>
                        <input type="text" class="form-control" wire:model="skill_section_video">
                        @error('skill_section_video') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
            <button class="btn btn-primary" type="submit">Save</button>
        </form>
    </div>
    <x-backend.media-modal :images="$images" :selectId="$selectId" />
</div>
