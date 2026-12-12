@php
    $user = auth()->user();
    $branches = $user->isOwner()
        ? \App\Models\Branch::query()->where('is_active', true)->orderBy('name')->get()
        : $user->branches()->where('branches.is_active', true)->orderBy('name')->get();
    $activeId = session('active_branch_id');
@endphp

@if ($branches->count() > 1)
    <form method="POST" action="{{ route('branch.switch') }}">
        @csrf
        <select name="branch_id" onchange="this.form.submit()" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @foreach ($branches as $branch)
                <option value="{{ $branch->id }}" @selected($branch->id == $activeId)>{{ $branch->name }}</option>
            @endforeach
        </select>
    </form>
@elseif ($branches->count() === 1)
    <span class="font-medium text-gray-800">{{ $branches->first()->name }}</span>
@else
    <span class="text-red-600">Tidak ada cabang</span>
@endif
