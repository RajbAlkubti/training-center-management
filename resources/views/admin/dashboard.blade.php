<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Dashboard - TrainHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100">
    @if (session('success'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
            class="fixed bottom-6 right-6 bg-green-100 text-green-900 px-4 py-2 rounded-lg shadow-lg z-50 transition-all">
            {{ session('success') }}
        </div>
    @endif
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
                    <h1 class="text-2xl font-bold text-blue-600">TrainHub Admin</h1>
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
            <h2 class="text-3xl font-bold text-gray-900">Dashboard</h2>
            <p class="text-gray-600">Manage courses, users, and system settings</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="flex items-center">
                    <i data-lucide="book-open" class="w-8 h-8 text-blue-600 mr-3"></i>
                    <div>
                        <p class="text-sm text-gray-600">Total Courses</p>
                        <p class="text-2xl font-bold" id="totalCourses">{{$courses->count()}}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="flex items-center">
                    <i data-lucide="users" class="w-8 h-8 text-green-600 mr-3"></i>
                    <div>
                        <p class="text-sm text-gray-600">Total Students</p>
                        <p class="text-2xl font-bold" id="totalStudents">{{$users->where('user_type', 'client')->count()}}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="flex items-center">
                    <i data-lucide="user-check" class="w-8 h-8 text-purple-600 mr-3"></i>
                    <div>
                        <p class="text-sm text-gray-600">Instructors</p>
                        <p class="text-2xl font-bold" id="totalInstructors">{{$users->where('user_type', 'instructor')->count()}}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="flex items-center">
                    <i data-lucide="archive" class="w-8 h-8 text-orange-600 mr-3"></i>
                    <div>
                        <p class="text-sm text-gray-600">Archived</p>
                        <p class="text-2xl font-bold" id="totalArchived">{{$courses->where('archived', true)->count()}}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="bg-white rounded-lg shadow mb-8">
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8 px-6">
                    <button onclick="showTab(event, 'courses')" class="tab-button py-4 px-1 border-b-2 border-blue-500 font-medium text-sm text-blue-600">
                        Course Management
                    </button>
                    <button onclick="showTab(event, 'users')" class="tab-button py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700">
                        User Management
                    </button>
                    <button onclick="showTab(event, 'categories')" class="tab-button py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700">
                        Manage Categories
                    </button>
                    <button onclick="showTab(event, 'registrations')" class="tab-button py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700">
                        Manage Registertaions
                    </button>
                </nav>
            </div>

            <!-- Course Management Tab -->
            <div id="coursesTab" class="tab-content p-6">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold">Course Management</h3>
                    <a href="{{ route('admin.courses.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium inline-flex items-center">
                        <i data-lucide="plus" class="w-4 h-4 inline mr-2"></i> Create Course
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Instructor</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Start Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Visiblity</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Archive</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="coursesTable" class="bg-white divide-y divide-gray-200">
                            @foreach($courses as $course)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $course->title }}</div>
                                    <div class="text-sm text-gray-500">{{ $course->category?->name ?? 'Uncategorized'}}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $course->instructor->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $course->start_date }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                                        {{ $course->is_public ? 'Public' : 'Private' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $course->status }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $course->archived ? 'Yes' : 'No'}}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex flex-col space-y-2">
                                        <div>
                                            @if($course->status == 'active')
                                                <form method="POST" action="{{ route('admin.course.complete', $course->id) }}" class="inline-block">
                                                    @csrf
                                                    @method('PUT')
                                                    <button class="bg-green-500 hover:bg-green-600 text-white px-4 py-1 rounded text-sm">
                                                        Mark as Completed
                                                    </button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.course.deComplete', $course->id) }}" class="inline-block">
                                                    @csrf
                                                    @method('PUT')
                                                    <button class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-1 rounded text-sm">
                                                        Reopen Course
                                                    </button>
                                                </form>
                                            @endif
                                        </div>

                                        <div class="flex flex-wrap gap-2">
                                            <a href="{{ route('admin.courses.edit', $course->id) }}" 
                                            class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                                    Delete
                                                </button>
                                            </form>

                                            @if($course->status == 'completed')
                                                @if(!$course->archived)
                                                    <form method="POST" action="{{ route('admin.course.archive', $course->id) }}" class="inline-block">
                                                        @csrf
                                                        @method('PUT')
                                                        <button class="bg-orange-500 hover:bg-orange-600 text-white px-3 py-1 rounded text-sm">
                                                            Archive
                                                        </button>
                                                    </form>
                                                @else
                                                    <form method="POST" action="{{ route('admin.course.deArchive', $course->id) }}" class="inline-block">
                                                        @csrf
                                                        @method('PUT')
                                                        <button class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded text-sm">
                                                            Unarchive
                                                        </button>
                                                    </form>
                                                @endif
                                            @else
                                                <button disabled class="bg-orange-300 text-white px-3 py-1 rounded text-sm" title="Can only archive completed courses">
                                                    Archive
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- User Management Tab -->
            <div id="usersTab" class="tab-content p-6 hidden">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold">User Management</h3>
                    <a href="{{ route('admin.instructor.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium inline-flex items-center">
                        <i data-lucide="plus" class="w-4 h-4 inline mr-2"></i> Create Instructor
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="usersTable" class="bg-white divide-y divide-gray-200">
                         @foreach($users as $user)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $user->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->email }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $user->user_type }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full">
                                        {{ $user->phone }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium flex gap-2">
                                <a href="{{ route('admin.users.edit', $user->id) }}"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                    Edit
                                </a>

                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this user?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                        Delete
                                    </button>
                                </form>
                            </td>
                            </tr> 
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Manage Categories Tab -->
            <div id="categoriesTab" class="tab-content p-6 hidden">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold">Category Management</h3>
                    <a href="{{route('admin.category.create')}}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium inline-flex items-center">
                        <i data-lucide="plus" class="w-4 h-4 inline mr-2"></i>Create Category
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Courses</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="categoriesTable" class="bg-white divide-y divide-gray-200">
                            @foreach($categories as $category)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $category->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $category->description }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $category->courses_count }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('admin.category.edit', $category->id) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">Edit</a>
                                    <form action="{{ route('admin.category.destroy', $category->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Registerations Tab -->
            <div id="registrationsTab" class="tab-content p-6 hidden">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold">Registrations Management</h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody id="usersTable" class="bg-white divide-y divide-gray-200">
                            @foreach($registers as $register)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{$register->user->name}}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{$register->course->title}}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                            {{ $register->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                            {{ $register->status === 'approved' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $register->status === 'rejected' ? 'bg-red-100 text-red-800' : '' }}">
                                            {{ ucfirst($register->status) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        @if($register->status === 'approved' || $register->status === 'rejected')
                                            <button disabled class="text-gray-400 mr-3">
                                                Approve
                                            </button>

                                            <button disabled class="text-gray-400">
                                                Reject
                                            </button>
                                        @else
                                            <form action="{{ route('admin.register.approve', $register->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="text-indigo-600 hover:text-indigo-900 mr-3">
                                                    Approve
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.register.reject', $register->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="text-red-600 hover:text-red-900">
                                                    Reject
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="../js/admin.js"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
