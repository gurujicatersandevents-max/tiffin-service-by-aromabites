@extends('layouts.admin')

@section('title', 'Media Library')

@section('content')
<div class="space-y-6">

    <div>
        <h2 class="text-2xl font-extrabold text-[#402000]">Media Assets &amp; File Library</h2>
        <p class="text-xs text-[#806F5C]">Upload and organize meal images, logos, banners and promotional videos</p>
    </div>

    <!-- Upload Box -->
    <div class="bg-white rounded-3xl border border-[#F0E5CF] p-6 shadow-xs max-w-2xl">
        <form action="/admin/media/upload" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
            @csrf
            <input type="file" name="file" required accept="image/*,video/mp4,video/quicktime,video/webm,.pdf" class="text-xs text-[#806F5C] file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-[#FFF9EB] file:text-[#E87524] hover:file:bg-[#FBE4AC]">
            <input type="text" name="alt_text" placeholder="Alt text / label (optional)" class="bg-[#FFFDF7] border border-[#F0E5CF] rounded-xl px-3 py-2 text-xs text-[#402000] flex-1">
            <button type="submit" class="bg-[#E87524] text-white text-xs font-bold px-6 py-2.5 rounded-full shadow-md hover:bg-[#d66518] transition-all cursor-pointer">
                Upload File
            </button>
        </form>
    </div>

    <!-- Media Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
        @forelse($media as $m)
            <div class="bg-white rounded-2xl border border-[#F0E5CF] overflow-hidden p-3 text-center shadow-xs flex flex-col justify-between gap-2">
                <div>
                    <div class="aspect-square bg-[#FFF9EB] rounded-xl overflow-hidden mb-2 flex items-center justify-center">
                        @if(str_starts_with((string) $m->mime_type, 'video/'))
                            <span class="text-2xl">🎥</span>
                        @else
                            <img src="{{ $m->path }}" alt="{{ $m->alt_text ?: $m->original_name }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <p class="text-[11px] font-semibold text-[#402000] truncate">{{ $m->original_name }}</p>
                    <p class="text-[10px] font-mono text-[#806F5C] truncate">{{ $m->path }}</p>
                </div>

                <form action="/admin/media/{{ $m->id }}" method="POST" onsubmit="return confirm('Delete {{ $m->original_name }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-50 hover:bg-red-100 text-red-600 text-[11px] font-bold py-1.5 rounded-xl transition-colors cursor-pointer">
                        Delete
                    </button>
                </form>
            </div>
        @empty
            <div class="col-span-full py-12 text-center text-xs text-[#806F5C]">
                No files uploaded yet. Upload your first meal photo or banner above!
            </div>
        @endforelse
    </div>

</div>
@endsection
