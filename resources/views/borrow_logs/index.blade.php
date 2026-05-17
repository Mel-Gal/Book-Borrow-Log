<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Borrow Log</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Book Borrow Log</h1>
            <a href="{{ route('borrow-logs.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                + Add Record
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-gray-200 text-gray-700 uppercase text-sm tracking-wider">
                        <th class="p-3 border-b">Borrower Name</th>
                        <th class="p-3 border-b">Book Title</th>
                        <th class="p-3 border-b">Status</th>
                        <th class="p-3 border-b text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($logs as $log)
                        <tr class="hover:bg-gray-50">
                            <td class="p-3 text-gray-900">{{ $log->borrower_name }}</td>
                            <td class="p-3 text-gray-700">{{ $log->book_title }}</td>
                            <td class="p-3">
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full {{ $log->status === 'returned' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ ucfirst($log->status) }}
                                </span>
                            </td>
                            <td class="p-3 text-right flex justify-end gap-2">
                                <a href="{{ route('borrow-logs.edit', $log->id) }}" class="text-blue-600 hover:text-blue-900 font-medium mr-2">Edit</a>
                                
                                <form action="{{ route('borrow-logs.destroy', $log->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this record?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-medium">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-4 text-center text-gray-500">No borrow logs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
