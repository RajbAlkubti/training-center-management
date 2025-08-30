<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Materials - TrainHub Instructor</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-blue-600">TrainHub Instructor</h1>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page Header -->
        <div class="mb-8">
            <div class="flex items-center mb-4">
                <a href="/dashboard" class="text-blue-600 hover:text-blue-700 mr-4">
                    <i data-lucide="arrow-left" class="w-5 h-5"></i>
                </a>
                <h2 class="text-3xl font-bold text-gray-900">Upload Course Materials</h2>
            </div>
            <p class="text-gray-600">Upload and manage materials for your courses</p>
        </div>

        <!-- Edit Form -->
        <div class="bg-white rounded-lg shadow-lg mb-8">
            <div class="p-6">
                <h3 class="text-lg font-semibold mb-6">Edit Material</h3>
                <form id="editForm" action="{{ route('instructor.materials.update', $material->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="course_id" value="{{ $course->id }}">

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Material Title *</label>
                        <input name="title" type="text" id="materialTitle" value="{{ old('title', $material->title) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               placeholder="Enter a descriptive title for the material" required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea id="materialDescription" name="description" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Provide a brief description of the material content">{{ old('description', $material->description) }}</textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">File (optional)</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-blue-400 transition-colors">
                            <div class="space-y-1 text-center">
                                <i data-lucide="upload" class="mx-auto h-12 w-12 text-gray-400"></i>
                            
                                <div class="flex justify-center items-center text-sm text-gray-600 space-x-2">
                                  <label for="materialFile"
                                         class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500
                                                focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500
                                                max-w-[150px] truncate block whitespace-nowrap">
                                    <span>Upload a new file</span>
                                    <input id="materialFile" name="file_name" type="file" class="sr-only">
                                  </label>

                                  <p class="whitespace-nowrap">or drag and drop</p>
                                </div>
                            
                                <p class="text-xs text-gray-500">PDF, DOC, PPT. Leave empty to keep current file.</p>
                            
                                @if ($material->file_path)
                                  <div class="mt-2 text-sm text-gray-600">
                                    <p>Current File: 
                                      <a href="{{ asset($material->file_path) }}" class="text-blue-600 underline" target="_blank">
                                        {{ $material->file_name }}
                                      </a>
                                    </p>
                                  </div>
                                @endif
                            
                                <div id="selectedFileInfo" class="mt-2 text-sm text-gray-600 hidden">
                                  <p id="selectedFileName"></p>
                                  <p id="selectedFileSize"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-4">
                        <a href="{{ route('course.show', $course->id) }}"
                           class="px-6 py-2 text-gray-600 hover:text-gray-800 border border-gray-300 rounded-md">Cancel</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md font-medium">
                            <i data-lucide="upload" class="w-4 h-4 inline mr-2"></i>Update Material
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/upload-materials.js') }}"></script>
    <script src="{{ asset('js/edited-file-info.js') }}"></script>
    <script src="{{ asset('js/fileHandler.js') }}"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>