@extends('layouts.admin')

@section('title', 'Website & Homepage Sections CMS')

@section('content')
<div class="space-y-8">

    <!-- Top header & Section Selector Tabs -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-[#402000]">Website Content & Sections CMS</h2>
            <p class="text-xs text-[#806F5C]">Edit any text, tagline, button or notice on the website directly from here.</p>
        </div>

        <div class="flex items-center gap-2">
            <span class="text-xs font-bold text-[#806F5C]">Select Section:</span>
            <form method="GET" action="/admin/website" class="inline-block">
                <select name="section" onchange="this.form.submit()" class="bg-white border border-[#F0E5CF] rounded-xl px-3 py-2 text-xs font-bold text-[#402000] shadow-xs cursor-pointer focus:ring-2 focus:ring-[#E87524]">
                    @foreach($sections as $sec)
                        <option value="{{ $sec->id }}" {{ $selectedSectionId == $sec->id ? 'selected' : '' }}>
                            #{{ $sec->display_order }} - {{ $sec->section_name }} ({{ $sec->section_key }})
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    <!-- Active Section Settings & Content Fields Card -->
    @if($activeSection)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Left: Section Settings & Add Field Form -->
            <div class="space-y-6">
                <!-- Section General Settings -->
                <div class="bg-white p-6 rounded-3xl border border-[#F0E5CF] shadow-xs">
                    <h3 class="text-base font-extrabold text-[#402000] mb-4 flex items-center justify-between">
                        <span>⚙️ Section Settings</span>
                        <span class="text-[10px] font-mono px-2 py-0.5 rounded-full {{ $activeSection->is_active ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-600' }}">
                            {{ $activeSection->is_active ? 'ACTIVE' : 'INACTIVE' }}
                        </span>
                    </h3>

                    <form action="/admin/website/sections/{{ $activeSection->id }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-[#806F5C] mb-1">Section Display Name</label>
                            <input type="text" name="section_name" value="{{ $activeSection->section_name }}" class="w-full bg-[#FFFDF7] border border-[#F0E5CF] rounded-xl px-3 py-2 text-xs text-[#402000] font-semibold">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#806F5C] mb-1">Display Order</label>
                            <input type="number" name="display_order" value="{{ $activeSection->display_order }}" class="w-full bg-[#FFFDF7] border border-[#F0E5CF] rounded-xl px-3 py-2 text-xs text-[#402000]">
                        </div>

                        <div class="space-y-2 pt-2 border-t border-[#F0E5CF]/60">
                            <label class="flex items-center gap-2 text-xs font-semibold text-[#402000] cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" {{ $activeSection->is_active ? 'checked' : '' }} class="rounded text-[#E87524]">
                                Visible on Live Website
                            </label>
                            <label class="flex items-center gap-2 text-xs font-semibold text-[#402000] cursor-pointer">
                                <input type="checkbox" name="is_published" value="1" {{ $activeSection->is_published ? 'checked' : '' }} class="rounded text-[#E87524]">
                                Published
                            </label>
                        </div>

                        <button type="submit" class="w-full bg-[#402000] hover:bg-[#2A1706] text-white text-xs font-bold py-2.5 rounded-xl transition-all shadow-md">
                            Save Section Settings
                        </button>
                    </form>
                </div>

                <!-- Add New Content Key/Value Field -->
                <div class="bg-[#FFFDF7] p-6 rounded-3xl border border-[#F4B000]/40 shadow-xs">
                    <h3 class="text-sm font-extrabold text-[#402000] mb-2">➕ Add New Content Field</h3>
                    <p class="text-[11px] text-[#806F5C] mb-4">Add a new text field or notice string for this section.</p>

                    <form action="/admin/website/content-field/add" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <input type="hidden" name="section_id" value="{{ $activeSection->id }}">
                        
                        <div>
                            <label class="block text-[11px] font-bold text-[#806F5C] mb-1">Field Key (e.g. heading, badge, notice_text)</label>
                            <input type="text" name="field_key" placeholder="e.g. cta_button_text" required class="w-full bg-white border border-[#F0E5CF] rounded-xl px-3 py-2 text-xs text-[#402000] font-mono">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-[#806F5C] mb-1">Field Value (or upload Image/Video below)</label>
                            <textarea name="field_value" rows="2" placeholder="Text content here..." class="w-full bg-white border border-[#F0E5CF] rounded-xl px-3 py-2 text-xs text-[#402000]"></textarea>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-[#806F5C] mb-1">Upload Image / Video (optional)</label>
                            <input type="file" name="field_file" accept="image/*,video/mp4,video/quicktime,video/webm,video/ogg" class="w-full text-xs text-[#806F5C] file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-[#E87524] file:text-white cursor-pointer">
                        </div>

                        <button type="submit" class="w-full bg-[#E87524] hover:bg-[#cf6217] text-white text-xs font-bold py-2 rounded-xl transition-all shadow-md">
                            Add Content Field
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right: Editable Content Fields for Selected Section -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white p-6 rounded-3xl border border-[#F0E5CF] shadow-xs">
                    <div class="flex items-center justify-between mb-4 pb-3 border-b border-[#F0E5CF]/70">
                        <div>
                            <h3 class="text-lg font-extrabold text-[#402000]">{{ $activeSection->section_name }} Content</h3>
                            <p class="text-xs text-[#806F5C]">Edit, update or delete individual content items. Changes reflect instantly on the public website.</p>
                        </div>
                        <span class="text-xs font-mono font-bold bg-[#FFF9EB] text-[#E87524] px-3 py-1 rounded-full border border-[#F4B000]/30">
                            {{ count($contents) }} Editable Fields
                        </span>
                    </div>

                    @if(count($contents) > 0)
                        <form action="/admin/website/content/{{ $activeSection->id }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                            @csrf
                            
                            @foreach($contents as $item)
                                <div class="p-4 rounded-2xl bg-[#FFFDF7] border border-[#F0E5CF] space-y-2">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-2">
                                            <span class="text-xs font-mono font-bold text-[#E87524] uppercase tracking-wider">{{ $item->field_key }}</span>
                                            <span class="text-[10px] text-[#806F5C]">#ID: {{ $item->id }}</span>
                                        </div>

                                        <!-- Delete Field Button -->
                                        <button type="submit" formaction="/admin/website/content-field/delete" name="field_id" value="{{ $item->id }}" onclick="return confirm('Are you sure you want to delete field {{ $item->field_key }}?')" class="text-red-500 hover:text-red-700 text-xs font-bold px-2 py-0.5 rounded hover:bg-red-50 transition-colors">
                                            ✕ Remove
                                        </button>
                                    </div>

                                    @php
                                        $isMediaField = preg_match('/(image|video|logo|banner|bg_)/i', (string) $item->field_key);
                                    @endphp
                                    @if($isMediaField)
                                        <div class="space-y-2">
                                            <input type="file" name="field_files[{{ $item->id }}]" accept="image/*,video/mp4,video/quicktime,video/webm,video/ogg" class="w-full text-xs text-[#806F5C] file:mr-3 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-[#E87524] file:text-white hover:file:bg-[#d66518] cursor-pointer">
                                            <input type="hidden" name="fields[{{ $item->id }}]" value="{{ $item->field_value }}">
                                            <p class="text-[10px] text-[#806F5C] font-mono">Current: {{ $item->field_value ?: 'None' }}</p>
                                        </div>
                                    @elseif(strlen($item->field_value) > 80 || in_array($item->field_key, ['description', 'description_p1', 'description_p2', 'supporting_text', 'notice_text']))
                                        <textarea name="fields[{{ $item->id }}]" rows="3" class="w-full bg-white border border-[#F0E5CF] rounded-xl px-3 py-2 text-xs text-[#402000] leading-relaxed focus:ring-2 focus:ring-[#E87524]">{{ $item->field_value }}</textarea>
                                    @else
                                        <input type="text" name="fields[{{ $item->id }}]" value="{{ $item->field_value }}" class="w-full bg-white border border-[#F0E5CF] rounded-xl px-3 py-2 text-xs text-[#402000] font-medium focus:ring-2 focus:ring-[#E87524]">
                                    @endif
                                </div>
                            @endforeach

                            <div class="pt-4 flex justify-end">
                                <button type="submit" class="bg-[#E87524] hover:bg-[#cf6217] text-white text-xs font-extrabold px-6 py-3 rounded-full transition-all shadow-md flex items-center gap-2">
                                    <span>💾 Save All {{ $activeSection->section_name }} Content</span>
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="text-center py-12 text-[#806F5C]">
                            <p class="text-sm font-semibold mb-2">No content fields created yet for this section.</p>
                            <p class="text-xs">Use the "Add New Content Field" form on the left to add headings, descriptions, buttons, etc.</p>
                        </div>
                    @endif
                </div>

                <!-- Homepage Section Cards CRUD -->
                <div class="bg-white p-6 rounded-3xl border border-[#F0E5CF] shadow-xs space-y-5">
                    <div class="flex items-center justify-between pb-3 border-b border-[#F0E5CF]/70">
                        <div>
                            <h3 class="text-lg font-extrabold text-[#402000]">{{ $activeSection->section_name }} Cards</h3>
                            <p class="text-xs text-[#806F5C]">Manage cards linked to this section (quality tiles, lifestyle cards, highlights).</p>
                        </div>
                        <span class="text-xs font-mono font-bold bg-[#FFF9EB] text-[#E87524] px-3 py-1 rounded-full border border-[#F4B000]/30">
                            {{ isset($cards) ? count($cards) : 0 }} Cards
                        </span>
                    </div>

                    <form action="/admin/website/cards/save" method="POST" enctype="multipart/form-data" class="p-4 rounded-2xl bg-[#FFFDF7] border border-[#F0E5CF] space-y-3">
                        @csrf
                        <input type="hidden" name="section_id" value="{{ $activeSection->id }}">
                        <input type="hidden" name="id" id="card_id" value="">

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-[#806F5C] mb-1">Card Title *</label>
                                <input type="text" name="title" id="card_title" required placeholder="Card title" class="w-full bg-white border border-[#F0E5CF] rounded-xl px-3 py-2 text-xs text-[#402000]">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-[#806F5C] mb-1">Card Type</label>
                                <input type="text" name="card_type" id="card_type" placeholder="feature_card" value="feature_card" class="w-full bg-white border border-[#F0E5CF] rounded-xl px-3 py-2 text-xs text-[#402000]">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-[#806F5C] mb-1">Sort Order</label>
                                <input type="number" name="sort_order" id="card_sort_order" value="0" class="w-full bg-white border border-[#F0E5CF] rounded-xl px-3 py-2 text-xs text-[#402000]">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-[#806F5C] mb-1">Icon Upload (optional)</label>
                                <input type="file" name="icon_file" accept="image/*" class="w-full text-[11px] text-[#806F5C] file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-semibold file:bg-[#402000] file:text-white cursor-pointer">
                                <input type="hidden" name="icon" id="card_icon" value="">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-[#806F5C] mb-1">Badge</label>
                                <input type="text" name="badge" id="card_badge" placeholder="Optional badge" class="w-full bg-white border border-[#F0E5CF] rounded-xl px-3 py-2 text-xs text-[#402000]">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-[#806F5C] mb-1">Image / Video Upload</label>
                                <input type="file" name="image_file" accept="image/*,video/mp4,video/quicktime,video/webm" class="w-full text-[11px] text-[#806F5C] file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-[10px] file:font-semibold file:bg-[#E87524] file:text-white cursor-pointer">
                                <input type="hidden" name="image_url" id="card_image_url" value="">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-[#806F5C] mb-1">Description</label>
                            <textarea name="description" id="card_description" rows="2" placeholder="Optional card description..." class="w-full bg-white border border-[#F0E5CF] rounded-xl px-3 py-2 text-xs text-[#402000]"></textarea>
                        </div>

                        <div class="flex items-center justify-between pt-1">
                            <label class="flex items-center gap-2 text-xs font-semibold text-[#402000] cursor-pointer">
                                <input type="checkbox" name="is_active" id="card_is_active" value="1" checked class="rounded text-[#E87524]">
                                Active
                            </label>
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="resetCardForm()" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold px-3 py-2 rounded-xl cursor-pointer">Reset</button>
                                <button type="submit" class="bg-[#402000] hover:bg-[#2A1706] text-white text-xs font-bold px-5 py-2 rounded-xl shadow-xs cursor-pointer">Save Card</button>
                            </div>
                        </div>
                    </form>

                    @if(isset($cards) && count($cards) > 0)
                        <div class="space-y-2.5">
                            @foreach($cards as $c)
                                <div class="p-3.5 rounded-2xl bg-[#FFFDF7] border border-[#F0E5CF] flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <h4 class="text-xs font-bold text-[#402000]">{{ $c->icon }} {{ $c->title }} <span class="text-[10px] font-mono text-[#806F5C]">({{ $c->card_type }} • #{{ $c->sort_order }})</span></h4>
                                        @if($c->description)
                                            <p class="text-[11px] text-[#806F5C] truncate">{{ $c->description }}</p>
                                        @endif
                                    </div>
                                    <div class="flex items-center gap-2 flex-shrink-0">
                                        <button type="button" onclick='populateCardForm(@json($c))' class="bg-[#402000] text-white text-[11px] font-bold px-2.5 py-1 rounded-lg cursor-pointer">Edit</button>
                                        <form action="/admin/website/cards/{{ $c->id }}" method="POST" onsubmit="return confirm('Delete this card?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-50 text-red-600 text-[11px] font-bold px-2.5 py-1 rounded-lg cursor-pointer">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

        </div>
    @endif

</div>

<script>
function populateCardForm(c) {
    document.getElementById('card_id').value = c.id;
    document.getElementById('card_title').value = c.title || '';
    document.getElementById('card_type').value = c.card_type || 'feature_card';
    document.getElementById('card_description').value = c.description || '';
    document.getElementById('card_icon').value = c.icon || '';
    document.getElementById('card_badge').value = c.badge || '';
    document.getElementById('card_image_url').value = c.image_url || '';
    document.getElementById('card_sort_order').value = c.sort_order || 0;
    document.getElementById('card_is_active').checked = !!c.is_active;
}
function resetCardForm() {
    document.getElementById('card_id').value = '';
    document.getElementById('card_title').value = '';
    document.getElementById('card_type').value = 'feature_card';
    document.getElementById('card_description').value = '';
    document.getElementById('card_icon').value = '';
    document.getElementById('card_badge').value = '';
    document.getElementById('card_image_url').value = '';
    document.getElementById('card_sort_order').value = 0;
    document.getElementById('card_is_active').checked = true;
}
</script>
@endsection
