@extends('layouts.app')

@section('title', 'Manage Reviews')

@section('content')
<div class="bg-white rounded shadow p-6">
    <h1 class="text-xl font-bold mb-4">Product Reviews Moderation</h1>

    @if($reviews->isEmpty())
        <p class="text-sm text-gray-600">No reviews found.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b text-gray-600">
                        <th class="py-2 pr-4">Product</th>
                        <th class="py-2 pr-4">Customer</th>
                        <th class="py-2 pr-4">Rating</th>
                        <th class="py-2 pr-4">Comment</th>
                        <th class="py-2 pr-4">Status</th>
                        <th class="py-2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reviews as $review)
                        <tr class="border-b">
                            <td class="py-3 pr-4 font-medium">{{ $review->product->name }}</td>
                            <td class="py-3 pr-4">{{ $review->user->name }}</td>
                            <td class="py-3 pr-4">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</td>
                            <td class="py-3 pr-4 text-gray-700">{{ $review->comment ?: '—' }}</td>
                            <td class="py-3 pr-4">
                                @if($review->is_approved)
                                    <span class="text-xs px-2 py-1 rounded bg-green-100 text-green-800">Visible</span>
                                @else
                                    <span class="text-xs px-2 py-1 rounded bg-red-100 text-red-800">Hidden</span>
                                @endif
                            </td>
                            <td class="py-3">
                                <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="border rounded px-3 py-1 text-xs hover:bg-gray-100">
                                        {{ $review->is_approved ? 'Hide' : 'Show' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
