<div id="courseGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    @forelse ($courses as $course)
    <div class="bg-white rounded-lg shadow-md overflow-hidden card-hover">
        <div class="p-6">
            <div class="flex justify-between items-start mb-3">
                <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full uppercase font-semibold tracking-wide">
                    {{ ucfirst($course->category?->name ?? 'Uncategorized') }}
                </span>
                <span class="text-2xl font-bold text-green-600">
                    ${{ number_format($course->fee, 2) }}
                </span>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $course->title }}</h3>
            <p class="text-gray-600 mb-4 line-clamp-3">{{ $course->description }}</p>
            <div class="space-y-2 mb-4 text-sm text-gray-500">
                <div class="flex items-center">
                    <i data-lucide="user" class="w-4 h-4 mr-2"></i>
                    {{ $course->instructor->name }}
                </div>
                <div class="flex items-center">
                    <i data-lucide="calendar" class="w-4 h-4 mr-2"></i>
                    {{ \Illuminate\Support\Carbon::parse($course->start_date)->format('M d, Y') }} - {{ \Illuminate\Support\Carbon::parse($course->end_date)->format('M d, Y') }}
                </div>
                <div class="flex items-center">
                    <i data-lucide="map-pin" class="w-4 h-4 mr-2"></i>
                    {{ ucfirst($course->location) }}
                </div>
                <div class="flex items-center">
                    <i data-lucide="users" class="w-4 h-4 mr-2"></i>
                    {{ $course->registrations()->where('status', 'approved')->count() ?? 0 }} / {{ $course->capacity ?? 'N/A' }} enrolled
                </div>
            </div>
            <div class="flex space-x-3">
                <a href="{{ route('course.show', $course->id) }}" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-md font-medium text-center">
                    View Details
                </a>
            </div>
        </div>
    </div>
    @empty
        <p class="col-span-full text-center text-gray-500">No courses available at the moment.</p>
    @endforelse
</div>