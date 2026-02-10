<x-app-layout>
    @section('title', __('Profile'))

    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-9">

                @if (Laravel\Fortify\Features::canUpdateProfileInformation())
                    <div class="mb-4 card border-0 shadow-sm" style="border-radius:12px;">
                        <div class="card-header bg-white border-0 fw-bold py-3">{{ __('Profile Information') }}</div>
                        <div class="card-body px-4">
                            @livewire('profile.update-profile-information-form')
                        </div>
                    </div>
                @endif

                @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::updatePasswords()))
                    <div class="mb-4 card border-0 shadow-sm" style="border-radius:12px;">
                        <div class="card-header bg-white border-0 fw-bold py-3">{{ __('Update Password') }}</div>
                        <div class="card-body px-4">
                            @livewire('profile.update-password-form')
                        </div>
                    </div>
                @endif



            </div>
        </div>
    </div>
</x-app-layout>
