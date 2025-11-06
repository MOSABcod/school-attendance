<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            لوحة المعلم
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-4">مرحباً {{ $user->name }}</h3>
                    <p class="text-gray-600">هذه لوحة تحكم المعلم</p>
                    
                    <div class="mt-6">
                        <a href="/admin" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 inline-block">
                            الذهاب إلى لوحة Filament
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>