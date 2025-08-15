@extends('layout.app')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">Top 10 Most Famous Author</h1>
    <div class="overflow-x-auto rounded bg-white shadow">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-100">
                <tr>
                    <th class="p-2 text-left">No</th>
                    <th class="p-2">Author Name</th>
                    <th class="p-2">Voter</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($authors as $i => $a)
                    <tr class="border-t">
                        <td class="p-2">{{ $i + 1 }}</td>
                        <td class="p-2">{{ $a->name }}</td>
                        <td class="p-2">{{ $a->voters }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
