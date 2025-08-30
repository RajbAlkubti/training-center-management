<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Client Dashboard - TrainHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100">
    @if (session('error'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
            class="fixed bottom-6 right-6 bg-red-100 text-red-900 px-4 py-2 rounded-lg shadow-lg z-50 transition-all">
            {{ session('error') }}
        </div>
    @endif
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-blue-600">TrainHub</h1>
                    <div class="ml-10 flex space-x-8">
                        <a href="/client/dashboard" class="text-blue-600 px-3 py-2 text-sm font-medium">Home</a>
                        <a href="/courses" class="text-gray-700 hover:text-blue-600 px-3 py-2 text-sm font-medium">Courses</a>
                        <a href="/setting" class="text-gray-700 hover:text-blue-600 px-3 py-2 text-sm font-medium">Settings</a>
                    </div>
                </div>
              <div class="flex items-center space-x-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" 
                      class="text-red-600 hover:text-red-700 px-3 py-2 text-sm font-medium">
                    Logout
                    </button>
                  </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Dashboard Header -->
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-gray-900">Welcome {{Auth::user()->name}}</h2>
            <p class="text-gray-600">Track your courses and access materials</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="flex items-center">
                    <i data-lucide="book-open" class="w-8 h-8 text-blue-600 mr-3"></i>
                    <div>
                        <p class="text-sm text-gray-600">Enrolled Courses</p>
                        <p class="text-2xl font-bold" id="enrolledCourses">{{$courses->count()}}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="flex items-center">
                    <i data-lucide="play-circle" class="w-8 h-8 text-blue-600 mr-3"></i>
                    <div>
                        <p class="text-sm text-gray-600">Active Courses</p>
                        <p class="text-2xl font-bold" id="enrolledCourses">{{$courses->where('status', 'active')->count()}}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="flex items-center">
                    <i data-lucide="check-circle" class="w-8 h-8 text-green-600 mr-3"></i>
                    <div>
                        <p class="text-sm text-gray-600">Completed</p>
                        <p class="text-2xl font-bold" id="completedCourses">{{$courses->where('status', 'completed')->count()}}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="bg-white rounded-lg shadow mb-8">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8 px-6">
                    <button onclick="showClientTab('current')" class="client-tab-button py-4 px-1 border-b-2 border-blue-500 font-medium text-sm text-blue-600">
                        Current Courses
                    </button>
                    <button onclick="showClientTab('completed')" class="client-tab-button py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700">
                        Completed Courses
                    </button>
                    <button onclick="showClientTab('archive')" class="client-tab-button py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700">
                        Archive Access
                    </button>
                </nav>
            </div>

            <!-- Current Courses Tab -->
            <div id="currentTab" class="client-tab-content p-6">
                <h3 class="text-lg font-semibold mb-6">Current Enrolled Courses</h3>
                <div id="currentCourses" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($courses->where('status', 'active') as $course)
                        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h4 class="text-lg font-semibold text-gray-900 mb-2">{{ $course->title }}</h4>
                                    <p class="text-sm text-gray-600 mb-3">{{ Str::limit($course->description, 100) }}</p>

                                    <p class="text-sm text-gray-600 mb-1">Category: {{ $course->category?->name ?? 'Uncategorized' }}</p>
                                    <p class="text-sm text-gray-600 mb-3">Instructor: {{ $course->instructor->name }}</p>
                                </div>
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                    {{ ucfirst($course->status) }}
                                </span>
                            </div>                          
                            
                            <div class="space-y-2 mb-4">
                                <div class="flex items-center text-sm text-gray-600">
                                    <i data-lucide="calendar" class="w-4 h-4 mr-2"></i>
                                    {{ $course->start_date->format('M d, Y') }} - {{ $course->end_date->format('M d, Y') }}
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <i data-lucide="map-pin" class="w-4 h-4 mr-2"></i>
                                    {{ ucfirst($course->location) }}
                                </div>
                            </div>
                            
                            <div class="flex space-x-3">
                                <a href="{{ route('course.show', $course->id) }}" 
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-md text-sm font-medium text-center">
                                    View Course
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Completed Courses Tab -->
            <div id="completedTab" class="client-tab-content p-6 hidden">
                <h3 class="text-lg font-semibold mb-6">Completed Courses</h3>
                <div id="completedCoursesGrid" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($courses->where('status', 'completed') as $course)
                        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h4 class="text-lg font-semibold text-gray-900 mb-1">{{ $course->title }}</h4>
                                    <p class="text-sm text-gray-600">Instructor: {{ $course->instructor->name }}</p>
                                    <p class="text-sm text-gray-600">Category: {{ $course->category?->name ?? 'Uncategorized' }}</p>
                                    <p class="text-sm text-gray-600">
                                        {{ $course->start_date->format('M d, Y') }} - {{ $course->end_date->format('M d, Y') }}
                                    </p>
                                    <p class="text-sm text-green-600 mt-1">Completed on {{ $course->end_date->format('M d, Y') }}</p>
                                    <p class="text-sm text-gray-700 mt-2">{{ Str::limit($course->description, 100) }}</p>
                                </div>
                                <span class="inline-block bg-green-100 text-green-800 text-xs font-semibold px-2 py-1 rounded-full">Completed</span>
                            </div>

                            <div class="flex space-x-3">
                                <a href="{{ route('course.show', $course->id) }}" 
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-md text-sm font-medium text-center">
                                    View Course
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Archive Access Tab -->
            <div id="archiveTab" class="client-tab-content p-6 hidden">
                <h3 class="text-lg font-semibold mb-6">Course Materials Archive</h3>
                <div id="archiveAccess" class="space-y-4">
                    @foreach($courses->where('archived', true) as $course)
                        <div class="bg-white rounded-lg shadow-md p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h4 class="text-lg font-semibold text-gray-900">{{ $course->title }}</h4>
                                <i data-lucide="archive" class="w-6 h-6 text-gray-400"></i>
                            </div>
                            
                            <div class="space-y-3">
                                <h5 class="font-medium text-gray-700">Available Materials:</h5>

                                @forelse($course->materials as $material)
                                    <a href="{{ asset($material->file_path) }}" target="_blank" 
                                    class="block py-2 px-3 bg-gray-50 rounded hover:bg-indigo-100 cursor-pointer no-underline"
                                    download>
                                        <div class="flex items-center justify-between">
                                            <div class="flex items-center">
                                                <i data-lucide="file" class="w-5 h-5 mr-3 text-gray-500"></i>
                                                <div>
                                                    <div class="text-sm font-medium text-gray-900">{{ $material->file_name }}</div>
                                                    <div class="text-xs text-gray-500">{{ $material->description }}</div>
                                                </div>
                                            </div>
                                            <div class="text-blue-600 hover:text-blue-800 text-sm font-medium p-1 rounded">
                                                <i data-lucide="download" class="w-5 h-5"></i>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <p class="text-gray-500 italic">No materials available for this course.</p>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <script src="../js/client-dashboard.js"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>