<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Files') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-500 text-center">
                    @session('message')
                        <x-toast-crud :message=$value />
                    @endsession

                    @if ($documents->isEmpty())
                        <h1>You do not have a file yet.</h1>
                    @else
                        <form id="share-form" action="{{ route('send.file') }}" method="POST">
                            @csrf
                            @method('POST')
                        </form>
                        {{-- selectedFile keeps track of the slected files, if selectedfile is not empty, it will make showmodal true --}}
                        <div x-data="{selectedFiles: [], showModal: false}"> 
                            <x-file-table :documents="$documents" />
                            <x-form-modal :users="$users" />
                        <div>
                    @endif
    
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
