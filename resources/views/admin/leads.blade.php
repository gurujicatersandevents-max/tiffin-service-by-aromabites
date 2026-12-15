@extends('layouts.admin')

@section('title', 'Leads Management')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-[#402000]">Leads &amp; Subscribers</h2>
            <p class="text-xs text-[#806F5C]">Manage incoming tiffin plan requests, trial schedules, notes &amp; conversions</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <!-- Search -->
            <form action="/admin/leads" method="GET" class="flex items-center gap-2">
                @if(request('status'))
                    <input type="hidden" name="status" value="{{ request('status') }}">
                @endif
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search name, phone, city..."
                    class="bg-white border border-[#F0E5CF] rounded-full px-3.5 py-1.5 text-xs text-[#402000] focus:outline-none focus:border-[#E87524]"
                >
                <button type="submit" class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#402000] text-white hover:bg-[#E87524] transition-colors cursor-pointer">
                    Search
                </button>
            </form>

            <!-- Filter Statuses -->
            <div class="flex items-center gap-2">
                <a href="/admin/leads" class="px-3 py-1.5 rounded-full text-xs font-bold {{ !request('status') ? 'bg-[#E87524] text-white' : 'bg-white text-[#402000] border border-[#F0E5CF]' }}">All</a>
                <a href="/admin/leads?status=new" class="px-3 py-1.5 rounded-full text-xs font-bold {{ request('status') == 'new' ? 'bg-[#E87524] text-white' : 'bg-white text-[#402000] border border-[#F0E5CF]' }}">New</a>
                <a href="/admin/leads?status=trial_scheduled" class="px-3 py-1.5 rounded-full text-xs font-bold {{ request('status') == 'trial_scheduled' ? 'bg-[#E87524] text-white' : 'bg-white text-[#402000] border border-[#F0E5CF]' }}">Trial</a>
                <a href="/admin/leads?status=converted" class="px-3 py-1.5 rounded-full text-xs font-bold {{ request('status') == 'converted' ? 'bg-[#E87524] text-white' : 'bg-white text-[#402000] border border-[#F0E5CF]' }}">Converted</a>
            </div>
        </div>
    </div>

    <!-- Leads Table Card -->
    <div class="bg-white rounded-3xl border border-[#F0E5CF] p-6 shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="border-b border-[#F0E5CF] text-[#806F5C] uppercase tracking-wider">
                        <th class="pb-3 font-bold">ID</th>
                        <th class="pb-3 font-bold">Customer</th>
                        <th class="pb-3 font-bold">Phone / Email</th>
                        <th class="pb-3 font-bold">Address / PIN</th>
                        <th class="pb-3 font-bold">Plan / Category / Combo</th>
                        <th class="pb-3 font-bold">Notes &amp; Dietary Info</th>
                        <th class="pb-3 font-bold">Status &amp; Internal Note</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#F0E5CF]/60">
                    @forelse($leads as $lead)
                        <tr class="hover:bg-[#FFFDF7] align-top">
                            <td class="py-4 text-[#806F5C] font-mono">
                                #{{ $lead->id }}
                                @if(!empty($lead->source_page))
                                    <span class="block text-[10px] text-[#806F5C] mt-1">{{ $lead->source_page }}</span>
                                @endif
                            </td>
                            <td class="py-4 font-bold text-[#402000]">
                                {{ $lead->name }}
                                <span class="block text-[10px] font-normal text-[#806F5C] mt-0.5">{{ \Carbon\Carbon::parse($lead->created_at)->format('d M Y, h:i A') }}</span>
                            </td>
                            <td class="py-4 text-[#806F5C]">
                                <a href="tel:{{ $lead->contact_no }}" class="font-bold text-[#402000] hover:text-[#E87524] block">{{ $lead->contact_no }}</a>
                                <span class="text-[11px] text-[#806F5C]">{{ $lead->email ?: 'N/A' }}</span>
                            </td>
                            <td class="py-4 text-[#806F5C] max-w-xs">
                                <p class="truncate">{{ $lead->street_address }}</p>
                                <span class="text-[11px] font-semibold text-[#402000]">
                                    {{ $lead->city }}, {{ $lead->state }}
                                    @if(!empty($lead->pin_code))
                                        • PIN: {{ $lead->pin_code }}
                                    @endif
                                </span>
                            </td>
                            <td class="py-4">
                                <span class="bg-[#FFF9EB] text-[#E87524] font-semibold px-2.5 py-1 rounded-full text-[11px] border border-[#F4B000]/30 block w-fit">
                                    {{ $lead->package_selection }}
                                </span>
                                @if(!empty($lead->category) || !empty($lead->combo))
                                    <span class="text-[10px] text-[#402000] mt-1 block">
                                        {{ $lead->category ?? '' }} {{ !empty($lead->combo) ? '• ' . $lead->combo : '' }}
                                    </span>
                                @endif
                                @if(!empty($lead->tasting_slot))
                                    <span class="text-[10px] text-[#806F5C] mt-0.5 block">Slot: {{ $lead->tasting_slot }}</span>
                                @endif
                            </td>
                            <td class="py-4 text-[#806F5C] max-w-xs space-y-2">
                                <p class="text-[11px] italic">{{ $lead->description_allergies ?: 'None specified' }}</p>
                                @if(isset($leadNotes[$lead->id]) && $leadNotes[$lead->id]->count() > 0)
                                    <div class="bg-[#FFF9EB] p-2 rounded-lg border border-[#F0E5CF] space-y-1">
                                        @foreach($leadNotes[$lead->id]->take(2) as $note)
                                            <p class="text-[10px] text-[#402000]">• {{ $note->note }}</p>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 space-y-2">
                                <form action="/admin/leads/status" method="POST" class="flex items-center gap-1.5">
                                    @csrf
                                    <input type="hidden" name="lead_id" value="{{ $lead->id }}">
                                    <select name="status" onchange="this.form.submit()" class="bg-[#FFFDF7] border border-[#F0E5CF] rounded-lg px-2 py-1 text-[11px] font-bold text-[#402000] focus:outline-none focus:border-[#E87524]">
                                        <option value="new" {{ $lead->status == 'new' ? 'selected' : '' }}>New</option>
                                        <option value="contacted" {{ $lead->status == 'contacted' ? 'selected' : '' }}>Contacted</option>
                                        <option value="trial_scheduled" {{ $lead->status == 'trial_scheduled' ? 'selected' : '' }}>Trial Scheduled</option>
                                        <option value="converted" {{ $lead->status == 'converted' ? 'selected' : '' }}>Converted</option>
                                        <option value="cancelled" {{ $lead->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                    </select>
                                </form>

                                <form action="/admin/leads/note" method="POST" class="flex items-center gap-1">
                                    @csrf
                                    <input type="hidden" name="lead_id" value="{{ $lead->id }}">
                                    <input type="text" name="note" required placeholder="Add note..." class="w-28 bg-[#FFFDF7] border border-[#F0E5CF] rounded-lg px-2 py-1 text-[10px] text-[#402000]">
                                    <button type="submit" class="bg-[#402000] text-white px-2 py-1 rounded-lg text-[10px] font-bold hover:bg-[#E87524] cursor-pointer">+</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-[#806F5C]">No leads found matching your criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($leads, 'links'))
            <div class="mt-6">
                {{ $leads->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
