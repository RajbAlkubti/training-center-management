<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - TrainHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
</head>
<body class="bg-gray-50 overflow-hidden">
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-blue-600">TrainHub Admin</h1>
                    <div class="ml-10 flex space-x-8">
                        <a href="/admin/dashboard" class="text-gray-700 hover:text-blue-600 px-3 py-2 text-sm font-medium">Dashboard</a>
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

    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="max-w-md w-full space-y-8 mt-[-150px]">
            <div class="text-center">
                <h2 class="text-2xl font-bold text-gray-900">Create instructor</h2>
            </div>
            
            <div class="bg-white py-8 px-6 shadow-lg rounded-lg">
                <form id="registerForm" class="space-y-6" method="POST" action="{{route('admin.instructor.store')}}">
                    @csrf
                    <div>
                        <label for="registerName" class="block text-sm font-medium text-gray-700">Full Name</label>
                        <div class="mt-1 relative">
                            <input id="registerName" name="name" type="text" required 
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <i data-lucide="user" class="absolute right-3 top-2.5 w-5 h-5 text-gray-400"></i>
                        </div>
                    </div>

                    <div>
                        <label for="registerEmail" class="block text-sm font-medium text-gray-700">Email address</label>
                        <div class="mt-1 relative">
                            <input id="registerEmail" name="email" type="email" required 
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <i data-lucide="mail" class="absolute right-3 top-2.5 w-5 h-5 text-gray-400"></i>
                        </div>
                    </div>

                    <div>
                        <label for="registerPhone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                        <div class="mt-1 relative">
                            <input id="registerPhone" name="phone" type="tel" required
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <i data-lucide="phone" class="absolute right-3 top-2.5 w-5 h-5 text-gray-400"></i>
                        </div>
                    </div>

                    <div>
                        <label for="registerPassword" class="block text-sm font-medium text-gray-700">Password</label>
                        <div class="mt-1 relative">
                            <input id="registerPassword" name="password" type="password" required 
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <i data-lucide="lock" class="absolute right-3 top-2.5 w-5 h-5 text-gray-400"></i>
                        </div>
                    </div>

                    <div>
                        <label for="confirmPassword" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                        <div class="mt-1 relative">
                            <input id="confirmPassword" name="password_confirmation" type="password" required 
                                   class="appearance-none block w-full px-3 py-2 border border-gray-300 rounded-md placeholder-gray-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                            <i data-lucide="lock" class="absolute right-3 top-2.5 w-5 h-5 text-gray-400"></i>
                        </div>
                    </div>

                    <div>
                        <button type="submit" 
                                class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <i data-lucide="user-plus" class="w-5 h-5 mr-2"></i>
                            Create Instructor
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
