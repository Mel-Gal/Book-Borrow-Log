<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Borrow Record</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Edit Borrow Record</h1>

        <form action="{{ route('borrow-logs.update', $borrowLog->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-gray-700 font-medium mb-1">Borrower Name</label>
                <input type="text" name="borrower_name" value="{{ old('borrower_name', $borrowLog->borrower_name) }}" class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 @error('borrower_name') border-red-500 @enderror">
                @error('borrower_name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Book Title</label>
                <input type="text" name="book_title" value="{{ old('book_title', $borrowLog->book_title) }}" class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 @error('book_title') border-red-500 @enderror">
                @error('book_title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 font-medium mb-1">Status</label>
                <select name="status" class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 @error('status') border-red-500 @enderror">
                    <option value="borrowed" {{ old('status', $borrowLog->status) == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                    <option value="returned" {{ old('status', $borrowLog->status) == 'returned' ? 'selected' : '' }}>Returned</option>
                </select>
                @error('status')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center gap-4 pt-2">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition font-medium">Update Record</button>
                <a href="{{ route('borrow-logs.index') }}" class="text-gray-600 hover:underline">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>