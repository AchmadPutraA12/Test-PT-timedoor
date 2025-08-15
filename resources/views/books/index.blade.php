@extends('layout.app')

@section('content')
    <form method="get" class="mb-4 grid grid-cols-1 gap-3 md:grid-cols-3">
        <div>
            <label class="mb-1 block text-sm">List shown</label>
            <select name="per_page" class="w-full rounded border p-2">
                @foreach ([10, 20, 30, 40, 50, 60, 70, 80, 90, 100] as $n)
                    <option value="{{ $n }}" @selected($perPage == $n)>{{ $n }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="mb-1 block text-sm">Search (Book or Author)</label>
            <input type="text" name="q" value="{{ $q }}" class="w-full rounded border p-2"
                placeholder="e.g. ipsum or John">
        </div>
        <div class="md:col-span-3">
            <button class="rounded bg-blue-600 px-4 py-2 text-white">SUBMIT</button>
        </div>
    </form>

    <div class="overflow-x-auto rounded bg-white shadow">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-100">
                <tr>
                    <th class="p-2 text-left">No</th>
                    <th class="p-2 text-left">Book Name</th>
                    <th class="p-2 text-left">Category Name</th>
                    <th class="p-2 text-left">Author Name</th>
                    <th class="p-2 text-left">Average Rating</th>
                    <th class="p-2 text-left">Voter</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($books as $i => $b)
                    <tr class="border-t">
                        <td class="p-2">{{ $books->firstItem() + $i }}</td>
                        <td class="p-2">{{ $b->title }}</td>
                        <td class="p-2">{{ $b->category->name }}</td>
                        <td class="p-2">{{ $b->author->name }}</td>
                        <td class="p-2">{{ number_format($b->avg_rating, 2) }}</td>
                        <td class="p-2">{{ $b->votes }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $books->links() }}</div>
@endsection
