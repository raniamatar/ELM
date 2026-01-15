<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Profile') }}
        </h2>

        <div class="container">
        <h1>{{ $employees->name }} Details</h1>
        <div class="card mb-3">
            <div class="card-body ">
                <div class="row align-items-center">

                    <div class="col-md-3 ">
                            <img src="https://ui-avatars.com/api/?name={{ $employees->name }}" class="p-1"  style="border: 1px solid #ccc; width:100px;">
                    </div>

                    <div class="col-md-3">
                        <h5 class="card-title">{{ $employees->name }} (<small>{{ $employees->type }}</small>)
                        </h5>
                        <p class="card-text"><strong>Email:</strong> {{ $employees->email }}</p>

                    </div>
                </div>
            </div>
        </div>

    </x-slot>
</x-app-layout>
