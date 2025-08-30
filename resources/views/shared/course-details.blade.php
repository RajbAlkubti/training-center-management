<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Details - TrainHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

</head>
<body class="bg-gray-50">
     @php
        $status = Auth::user()->registrationStatusForCourse($course->id);
        $enrolledCount = $course->registrations()->where('status', 'approved')->count();
        $capacity = $course->capacity;
    @endphp
    @if (session('success'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show"
            class="fixed bottom-6 right-6 bg-green-100 text-green-900 px-4 py-2 rounded-lg shadow-lg z-50 transition-all">
            {{ session('success') }}
        </div>
    @endif
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <!-- Left side -->
            <div class="flex items-center">
                <h1 class="text-2xl font-bold text-blue-600">TrainHub</h1>
                <div class="ml-10 flex space-x-8">
                    @if(Auth::user()->user_type == 'client')
                        <a href="/client/dashboard" class="text-gray-900 hover:text-blue-600 px-3 py-2 text-sm font-medium">Home</a>
                        <a href="{{ route('client.courses.index') }}" class="text-blue-600 px-3 py-2 text-sm font-medium">Courses</a>
                        <a href="/setting" class="text-gray-700 hover:text-blue-600 px-3 py-2 text-sm font-medium">Settings</a>
                    @else
                        <a href="/instructor/dashboard" class="text-gray-900 hover:text-blue-600 px-3 py-2 text-sm font-medium">Home</a>
                        <a href="/setting" class="text-gray-700 hover:text-blue-600 px-3 py-2 text-sm font-medium">Settings</a>
                    @endif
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

        <!-- Course Header -->
    <div class="hero-gradient text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2">
                    <div class="mb-4">
                        <span id="courseBadge" class="inline-block bg-white bg-opacity-20 text-white text-sm px-3 py-1 rounded-full uppercase font-semibold tracking-wide">
                            {{ ucfirst($course->category?->name ?? 'Uncategorized') }}
                        </span>
                    </div>
                    <h1 id="courseTitle" class="text-4xl font-bold mb-4">{{ $course->title }}</h1>
                    <p id="courseDescription" class="text-xl mb-6 text-white text-opacity-90">
                        {{ $course->description }}
                    </p>
                    <div class="flex flex-wrap gap-4 text-sm">
                        <div class="flex items-center">
                            <i data-lucide="user" class="w-5 h-5 mr-2"></i>
                            <span id="courseInstructor">{{ $course->instructor->name ?? 'N/A' }}</span>
                        </div>
                        <div class="flex items-center">
                            <i data-lucide="calendar" class="w-5 h-5 mr-2"></i>
                            <span id="courseDuration">{{ $course->start_date->format('M d') }} - {{ $course->end_date->format('M d, Y') }}</span>
                        </div>
                        <div class="flex items-center">
                            <i data-lucide="map-pin" class="w-5 h-5 mr-2"></i>
                            <span id="courseLocation">{{ ucfirst($course->location) }}</span>
                        </div>
                        <div class="flex items-center">
                            <i data-lucide="users" class="w-5 h-5 mr-2"></i>
                            <span id="courseEnrollment">
                                {{ $enrolledCount ?? 0 }}/{{ $course->capacity ?? 'N/A' }} enrolled
                            </span>
                        </div>
                    </div>
                </div>
                    <div class="lg:col-span-1">
                    <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-lg p-6">
                        <div class="text-center mb-6">
                            <div class="text-4xl font-bold mb-2" id="courseFee">${{ number_format($course->fee, 2) }}</div>
                            <div class="text-white text-opacity-75">Course Fee</div>
                        </div>
                        @if(Auth::user()->user_type == 'client')
                            <x-enroll-button :status="$status" 
                                            :course-id="$course->id"
                                            :enrolled-count="$enrolledCount"
                                            :capacity="$capacity"/>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Tabs -->
                <div class="bg-white rounded-lg shadow mb-8">
                    <div class="border-b border-gray-200">
                        <nav class="-mb-px flex items-center justify-between px-6">
                            <div class="flex space-x-8 -mb-px">
                                <button onclick="showCourseTab('materials')" class="course-tab-button py-4 px-1 border-b-2 border-blue-500  font-medium text-sm text-blue-600 hover:text-gray-700">
                                    Materials
                                </button>
                                <button onclick="showCourseTab('comments')" class="course-tab-button py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700">
                                    Comments
                                </button>
                            </div>

                            @if(Auth::user()->user_type == 'instructor')
                                <div class="py-4">
                                    <a href="{{ route('instructor.materials.upload.form', $course->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-medium inline-flex items-center">
                                        <i data-lucide="plus" class="w-4 h-4 inline mr-2"></i> Upload Material
                                    </a>
                                </div>
                            @endif
                        </nav>
                    </div>

                    <!-- Materials Tab -->
                    <div id="materialsTab" class="course-tab-content p-6">
                        @if(Auth::user()->isApprovedForCourse($course->id) || Auth::user()->user_type == 'instructor')
                            <h3 class="text-xl font-semibold mb-4">Course Materials</h3>
                            <div id="courseMaterialsList" class="space-y-4">
                                @foreach ($course->materials as $material)
                                    <div class="bg-gray-50 rounded-lg p-4 hover:bg-gray-100 transition-colors">
                                        <div class="flex items-start space-x-4 ">
                                            <div class="flex-shrink-0">
                                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                                    <i data-lucide="play-circle" class="w-6 h-6 text-blue-600"></i>
                                                </div>
                                            </div>
                                            <div class="flex-1">
                                                <h4 class="font-semibold text-gray-900 mb-1">{{ $material->file_name }}</h4>
                                                <p class="text-sm text-gray-600 mb-2">{{ $material->description }}</p>
                                                <div class="flex items-center justify-between">
                                                    <span class="text-xs text-gray-500">{{ $material->size }}</span>
                                                    <a href="{{ asset($material->file_path) }}" target="_blank" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                                                        Access
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="flex space-x-3">
                                                @if(Auth::user()->user_type == 'instructor')
                                                    <a href="{{ route('instructor.materials.edit', $material->id) }}" class="text-blue-600 hover:text-blue-800">
                                                        <i data-lucide="edit-2" class="w-4 h-4"></i>
                                                    </a>

                                                    <form action="{{ route('instructor.materials.destroy', $material->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this material?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-800">
                                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="p-6 bg-yellow-100 text-yellow-800 rounded-md">
                                Please Enroll in class to access the course materials.
                            </div>
                        @endif
                    </div>
                    <!-- Comments Tab -->
                    <div id="commentsTab" class="course-tab-content p-6 hidden">
                        <h3 class="text-xl font-semibold mb-4">Student Comments</h3>
                        @if(Auth::user()->user_type == 'client' && Auth::user()->isApprovedForCourse($course->id))
                            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                                <h4 class="font-semibold mb-3">Leave a Comment</h4>
                                <form id="commentForm" method="POST" action="{{ route('comments.store', $course->id)}}">
                                    @csrf
                                    <div class="mb-4">
                                        <textarea name="content" rows="3" placeholder="Share your thoughts about this course..." 
                                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required></textarea>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                                            Post Comment
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @endif

                        <!-- Comments List -->
                        <div id="commentsList" class="space-y-4">
                            <div class="bg-gray-50 rounded-lg p-4">
                                @forelse($course->comments as $comment)
                                    <div class="flex items-start space-x-4 mb-6" x-data="{ editing: false, content: '{{ addslashes($comment->content) }}',
                                                                                            originalContent: '{{ addslashes($comment->content) }}',
                                                                                            cancelEdit() {
                                                                                                this.content = this.originalContent;
                                                                                                this.editing = false;
                                                                                            }  
                                                                                        }">
                                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                            <i data-lucide="user" class="w-5 h-5 text-blue-600"></i>
                                        </div>
                                        <div class="flex-1">
                                            <div class="flex items-center justify-between mb-2">
                                                <div>
                                                    <h4 class="font-semibold text-gray-900">{{ $comment->user->name }}</h4>
                                                    <span class="text-sm text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
                                                </div>
                                                @if(Auth::user()->id == $comment->user_id)
                                                    <div class="flex space-x-3">
                                                        <button @click="editing = !editing" class="text-gray-500 hover:text-blue-600" aria-label="Edit comment">
                                                            <i data-lucide="edit-2" class="w-5 h-5"></i>
                                                        </button>

                                                        <form method="POST" action="{{ route('comments.destroy', $comment->id) }}" onsubmit="return confirm('Are you sure?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-gray-500 hover:text-red-600" aria-label="Delete comment">
                                                                <i data-lucide="trash-2" class="w-5 h-5"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                @endif
                                            </div>

                                            <div x-show="editing" class="space-y-2">
                                                <form method="POST" action="{{ route('comments.update', $comment->id) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <textarea name="content" x-model="content" rows="3" class="w-full border rounded p-2 text-sm text-gray-700"></textarea>
                                                    <div class="mt-2 space-x-2">
                                                        <button type="submit" class="px-3 py-1 bg-blue-600 text-white text-sm rounded hover:bg-blue-700">Save</button>
                                                        <button type="button" @click="cancelEdit()" class="px-3 py-1 text-sm text-gray-500 hover:underline">Cancel</button>
                                                    </div>
                                                </form>
                                            </div>

                                            <p x-show="!editing" class="text-gray-700" x-text="content"></p>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-gray-500 italic">No comments yet.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1">
            
            <!-- Instructor Info -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h3 class="text-lg font-semibold mb-4">Instructor</h3>
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center">
                        <i data-lucide="user" class="w-8 h-8 text-blue-600"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900" id="instructorName">{{ $course->instructor->name }}</h4>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>

    <script src="../js/course-details.js"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>