<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Instructor Dashboard - TrainHub</title>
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
                    <h1 class="text-2xl font-bold text-blue-600">TrainHub Instructor</h1>
                    <div class="ml-10 flex space-x-8">
                        <a href="/instructor/dashboard" class="text-blue-600 px-3 py-2 text-sm font-medium">Home</a>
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
            <h2 class="text-3xl font-bold text-gray-900">Instructor Dashboard</h2>
            <p class="text-gray-600">Manage your courses and track students</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="flex items-center">
                    <i data-lucide="book-open" class="w-8 h-8 text-blue-600 mr-3"></i>
                    <div>
                        <p class="text-sm text-gray-600">My Courses</p>
                        <p class="text-2xl font-bold" id="myCourses">{{ $courses->count() }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="flex items-center">
                    <i data-lucide="users" class="w-8 h-8 text-green-600 mr-3"></i>
                    <div>
                        <p class="text-sm text-gray-600">Total Students</p>
                        <p class="text-2xl font-bold" id="totalStudents">{{ $students->count() }}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="flex items-center">
                    <i data-lucide="play-circle" class="w-8 h-8 text-purple-600 mr-3"></i>
                    <div>
                        <p class="text-sm text-gray-600">Active Courses</p>
                        <p class="text-2xl font-bold" id="activeCourses">{{ $courses->where('status', 'active')->count() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="bg-white rounded-lg shadow mb-8">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8 px-6">
                    <button onclick="showInstructorTab('courses')" 
                        class="instructor-tab-button py-4 px-1 border-b-2 border-blue-500 font-medium text-sm text-blue-600">
                        My Courses
                    </button>
                    <button onclick="showInstructorTab('students')" 
                        class="instructor-tab-button py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700">
                        Students
                    </button>
                </nav>
            </div>

            <!-- My Courses Tab -->
            <div id="coursesTab" class="instructor-tab-content p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold">My Assigned Courses</h3>
                </div>
                <div id="instructorCourses" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @forelse ($courses as $course)
                        <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition-shadow">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h4 class="text-lg font-semibold text-gray-900 mb-2">{{ $course->title }}</h4>
                                    <p class="text-sm text-gray-600 mb-3">{{ Str::limit($course->description, 100) }}</p>
                                </div>
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-ful bg-green-100 text-green-800">
                                    {{ $course->status}}
                                </span>
                            </div>                          
                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div class="text-center p-3 bg-blue-50 rounded">
                                    <div class="text-2xl font-bold text-blue-600">{{ $course->enrolled_count ?? 0 }}</div>
                                    <div class="text-xs text-gray-600">Enrolled</div>
                                </div>
                                <div class="text-center p-3 bg-green-50 rounded">
                                    <div class="text-2xl font-bold text-green-600">{{ $course->capacity }}</div>
                                    <div class="text-xs text-gray-600">Capacity</div>
                                </div>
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
                                    Manage Course
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-600">No courses assigned to you.</p>
                    @endforelse
                </div>
            </div>

            <!-- Students Tab -->
            <div id="studentsTab" class="instructor-tab-content p-6 hidden">
                <h3 class="text-lg font-semibold mb-6">Student Management</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                            </tr>
                        </thead>
                        <tbody id="studentsTable" class="bg-white divide-y divide-gray-200">
                            @foreach($students as $student)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900">{{$student->name}}</div>
                                        <div class="text-sm text-gray-500">{{$student->email}}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        @foreach ($student->courses as $course)
                                            @if ($course->pivot->status === 'approved')
                                                <span class="inline-block bg-blue-100 text-blue-800 px-2 py-1 rounded mr-1">
                                                    {{ $course->title }}
                                                </span>
                                            @endif
                                        @endforeach
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="../js/instructor-dashboard.js"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>