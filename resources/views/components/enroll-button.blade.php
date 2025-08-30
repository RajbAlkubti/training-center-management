@if ($status === 'pending')
    <button
        class="w-full bg-yellow-200 text-yellow-800 py-3 px-6 rounded-lg font-semibold mb-4 opacity-80 cursor-default"
        disabled>
        Pending Approval
    </button>
@elseif ($status === 'approved')
    <button
        class="w-full bg-green-200 text-green-800 py-3 px-6 rounded-lg font-semibold mb-4 opacity-80 cursor-default"
        disabled>
        Enrolled
    </button>
@elseif ($status === 'rejected')
    <button
        class="w-full bg-red-200 text-red-800 py-3 px-6 rounded-lg font-semibold mb-4 opacity-80 cursor-default"
        disabled>
        Rejected
    </button>
@elseif (isset($enrolledCount) && isset($capacity) && $enrolledCount >= $capacity)
    <button
        class="w-full bg-gray-400 text-white py-3 px-6 rounded-lg font-semibold mb-4 opacity-80 cursor-default"
        disabled>
        Full
    </button>
@else
    <form method="POST" action="{{ route('register.store', $courseId) }}">
        @csrf
        <button
            class="w-full bg-blue-600 text-white hover:bg-blue-700 py-3 px-6 rounded-lg font-semibold mb-4">
            Enroll Now
        </button>
    </form>
@endif
