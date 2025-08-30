<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Training Course Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest" defer></script>
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-blue-600">TrainHub</h1>
                    <div class="ml-10 flex space-x-8">
                        <a href="/client/dashboard" class="text-grey-700 hover:text-blue-600 px-3 py-2 text-sm font-medium">Home</a>
                        <a href="/courses" class="text-blue-600  px-3 py-2 text-sm font-medium">Courses</a>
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

    <!-- Hero Section -->
    <section class="hero-gradient text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl font-bold mb-4">Professional Training Courses</h2>
            <p class="text-xl mb-8">Enhance your skills with our comprehensive training programs</p>
            <div class="flex justify-center">
                <div class="bg-white p-6 rounded-lg shadow-lg max-w-md w-full">
                    <div class="flex">
                        <input type="text" id="searchInput" placeholder="Search courses..." class="flex-1 px-4 py-2 border border-gray-300 rounded-l-md focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-900">
                        <button type="button" onclick="searchCourses()" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-r-md">
                            <i data-lucide="search" class="w-5 h-5"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Courses Section -->
    <section id="courses" class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h3 class="text-3xl font-bold text-gray-900 mb-4">Available Courses</h3>
                <p class="text-lg text-gray-600">Choose from our wide range of professional training courses</p>
            </div>

            <!-- Filters -->
            <div class="mb-8 flex flex-wrap gap-4 justify-center">
                <select id="categoryFilter" class="px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ ucfirst($category->name) }}</option>
                    @endforeach
                </select>
                <select id="instructorFilter" class="px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">All Instructors</option>
                    @foreach ($instructors as $instructor)
                        <option value="{{ $instructor->id }}">{{ $instructor->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Course Grid -->
            <div id="coursesList">
                @include('partials.course-grid', ['courses' => $courses])
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
            const searchInput = document.getElementById('searchInput');
            const categoryFilter = document.getElementById('categoryFilter');
            const instructorFilter = document.getElementById('instructorFilter');

            //limit requests while typing
            function debounce(fn, delay) {
                let timeout;
                return function() {
                    clearTimeout(timeout);
                    timeout = setTimeout(fn, delay);
                }
            }

            function fetchCourses() {
                const search = searchInput.value;
                const category = categoryFilter.value;
                const instructor = instructorFilter.value;

                const params = new URLSearchParams({ search, category, instructor });

                fetch(`/courses/filter?${params.toString()}`)
                    .then(response => response.text())
                    .then(html => {
                        document.getElementById('coursesList').innerHTML = html;
                        lucide.createIcons({ scope: document.getElementById('coursesList') });;
                    })
                    .catch(err => {
                        console.error('Error fetching courses:', err);
                    });
            }

            searchInput.addEventListener('input', debounce(fetchCourses, 300));
            categoryFilter.addEventListener('change', fetchCourses);
            instructorFilter.addEventListener('change', fetchCourses);
        });
    </script>

</body>
</html>