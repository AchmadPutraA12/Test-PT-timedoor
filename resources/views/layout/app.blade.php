<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>BookRank</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-slate-800">
    <nav class="mb-6 bg-white shadow">
        <div class="mx-auto flex max-w-6xl gap-4 px-4 py-3">
            <a href="{{ route('books.index') }}" class="font-semibold">Books</a>
            <a href="{{ route('authors.top') }}" class="font-semibold">Top Authors</a>
            <a href="{{ route('ratings.create') }}" class="font-semibold">Insert Rating</a>
        </div>
    </nav>
    <main class="mx-auto max-w-6xl px-4">
        @if (session('success'))
            <div class="mb-4 rounded border border-green-200 bg-green-100 p-3">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>

</html>
