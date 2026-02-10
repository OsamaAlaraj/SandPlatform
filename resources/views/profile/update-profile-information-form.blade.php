<x-form-section submit="updateProfileInformation">
    <x-slot name="title">
        {{ __('Profile Information') }}
    </x-slot>

    <x-slot name="description">
        {{ __('Update your account\'s profile information and email address.') }}
    </x-slot>

    <x-slot name="form">
        <div class="row g-3">
        @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
            <div x-data="{photoName: null, photoPreview: null}" class="col-12">
                <!-- Profile Photo File Input -->
                <input type="file" id="photo" class="d-none"
                            wire:model.live="photo"
                            x-ref="photo"
                            x-on:change="
                                    photoName = $refs.photo.files[0].name;
                                    const reader = new FileReader();
                                    reader.onload = (e) => {
                                        photoPreview = e.target.result;
                                    };
                                    reader.readAsDataURL($refs.photo.files[0]);
                            " />

                <label for="photo" class="form-label fw-semibold">{{ __('Photo') }}</label>

                <!-- Current Profile Photo -->
                <div class="gap-3 mt-2 d-flex align-items-center" x-show="! photoPreview">
                    <img src="{{ $this->user->profile_photo_url }}" alt="{{ $this->user->name }}" class="object-cover rounded-circle" style="width:80px; height:80px;">
                </div>

                <!-- New Profile Photo Preview -->
                <div class="mt-2" x-show="photoPreview" style="display: none;">
                    <span class="bg-center bg-no-repeat bg-cover d-inline-block rounded-circle"
                          x-bind:style="'background-image: url(\'' + photoPreview + '\'); width:80px; height:80px;'">
                    </span>
                </div>

                <x-secondary-button class="mt-2 btn btn-outline-secondary me-2" type="button" x-on:click.prevent="$refs.photo.click()">
                    {{ __('Select A New Photo') }}
                </x-secondary-button>

                @if ($this->user->profile_photo_path)
                    <x-secondary-button type="button" class="mt-2 btn btn-outline-danger" wire:click="deleteProfilePhoto">
                        {{ __('Remove Photo') }}
                    </x-secondary-button>
                @endif

                <div class="invalid-feedback d-block"><x-input-error for="photo" class="mt-2" /></div>
            </div>
        @endif

        <!-- Name -->
        <div class="col-12">
            <label for="name" class="form-label fw-semibold">{{ __('Name') }}</label>
            <x-input id="name" type="text" class="form-control" wire:model="state.name" required autocomplete="name" />
            <div class="invalid-feedback d-block"><x-input-error for="name" class="mt-2" /></div>
        </div>

        <!-- Email -->
        <div class="col-12">
            <label for="email" class="form-label fw-semibold">{{ __('Email') }}</label>
            <x-input id="email" type="email" class="form-control" wire:model="state.email" required autocomplete="username" />
            <div class="invalid-feedback d-block"><x-input-error for="email" class="mt-2" /></div>

            @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::emailVerification()) && ! $this->user->hasVerifiedEmail())
                <p class="mt-2 small">
                    {{ __('Your email address is unverified.') }}

                    <button type="button" class="p-0 align-baseline btn btn-link" wire:click.prevent="sendEmailVerification">
                        {{ __('Click here to re-send the verification email.') }}
                    </button>
                </p>

                @if ($this->verificationLinkSent)
                    <p class="mt-2 small text-success">
                        {{ __('A new verification link has been sent to your email address.') }}
                    </p>
                @endif
            @endif
        </div>
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-action-message class="me-3 text-success" on="saved">
            {{ __('Saved.') }}
        </x-action-message>

        <x-button class="btn btn-success" wire:loading.attr="disabled" wire:target="photo">
            {{ __('Save') }}
        </x-button>
    </x-slot>
</x-form-section>
