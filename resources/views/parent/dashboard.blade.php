<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            لوحة ولي الأمر
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-4">مرحباً {{ $user->name }}</h3>
                    <p class="text-gray-600 mb-6">متابعة حضور وغياب الأبناء</p>
                    
                    @if($students && $students->count() > 0)
                        <div class="grid gap-4">
                            @foreach($students as $student)
                                <div class="border rounded-lg p-4 hover:shadow-md transition">
                                    <h4 class="font-bold text-lg">{{ $student->name }}</h4>
                                    <p class="text-gray-600">الصف: {{ $student->grade ?? 'غير محدد' }}</p>
                                    <a href="#" class="text-blue-600 hover:text-blue-800 mt-2 inline-block">
                                        عرض سجل الحضور →
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <p class="text-yellow-800">لا يوجد أبناء مسجلين حالياً</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
