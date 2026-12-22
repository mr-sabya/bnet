<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card">
            <div class="card-header"><h4 class="mb-0">Profile</h4></div>
            <div class="card-body">
                <form wire:submit.prevent="updateProfile">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" class="form-control" wire:model="name">
                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" wire:model="email">
                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <button class="btn btn-primary" type="submit">Save</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-5 mb-4">
        <div class="card">
            <div class="card-header"><h4 class="mb-0">Change Password</h4></div>
            <div class="card-body">
                <form wire:submit.prevent="updatePassword">
                    <div class="mb-3">
                        <label class="form-label">Current password</label>
                        <input type="password" class="form-control" wire:model="current_password" autocomplete="current-password">
                        @error('current_password') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New password</label>
                        <input type="password" class="form-control" wire:model="password" autocomplete="new-password">
                        @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm new password</label>
                        <input type="password" class="form-control" wire:model="password_confirmation" autocomplete="new-password">
                    </div>
                    <button class="btn btn-primary" type="submit">Change password</button>
                </form>
            </div>
        </div>
    </div>
</div>
