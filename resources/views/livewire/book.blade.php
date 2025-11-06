{{-- filepath: resources/views/livewire/book.blade.php --}}
<div class="p-6">
    <div class="grid grid-cols-[repeat(auto-fit,minmax(250px,1fr))] gap-4">
        @forelse ($books as $book)
            <div class="bg-gray-100 text-black border-l-8 border-green-500 rounded-md px-4 py-3 hover:shadow-lg transition-shadow flex flex-col min-h-[150px]">
                
                {{-- ✅ Add cover image --}}
                @if($book->cover_image)
                    <img 
                        src="{{ Storage::disk('public')->url($book->cover_image) }}" 
                        alt="{{ $book->title }}"
                        class="w-full h-48 object-cover rounded-md mb-3"
                    >
                @else
                    <div class="w-full h-48 bg-gray-300 rounded-md mb-3 flex items-center justify-center text-gray-500">
                        No Cover
                    </div>
                @endif
                
                <div class="font-semibold text-base mb-2 flex-grow line-clamp-3">
                    {{ $book->title }}
                </div>

                <div class="text-gray-600 text-xs mt-auto space-y-1">
                    <div class="truncate">
                        <span class="font-medium">Author:</span> {{ $book->author }}
                    </div>
                    <div>
                        <span class="font-medium">Year:</span> {{ $book->published_year }}
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center p-8 text-gray-500">
                No books found.
            </div>
        @endforelse
    </div>
</div>