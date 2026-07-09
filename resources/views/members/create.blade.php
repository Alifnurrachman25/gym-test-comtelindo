<x-app-layout>

    <x-slot name="header">

        <h2 class="text-xl font-semibold leading-tight text-gray-800">

            Create Member

        </h2>

    </x-slot>

    <div class="py-12">

        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">

                <div class="p-6">

                    <form action="{{ route('members.store') }}" method="POST">

                        @csrf

                        @include('members._form')

                        <div class="flex justify-end gap-3 mt-6">

                            <a href="{{ route('members.index') }}"
                                class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">

                                Cancel

                            </a>

                            <x-primary-button>

                                Save

                            </x-primary-button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
