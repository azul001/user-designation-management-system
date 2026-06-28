<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">A quick view of designations and user status.</p>
        </div>
    </x-slot>

    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
        @foreach ($stats as $stat)
            <section class="stat-card">
                <p class="stat-label">{{ $stat['label'] }}</p>
                <p class="stat-value">{{ $stat['value'] }}</p>
            </section>
        @endforeach
    </div>

    {{-- <section class="card mt-8">
        <div class="card-body">
            <h2 class="text-lg font-semibold text-gray-800">System Summary</h2>
            <p class="mt-2 max-w-2xl text-sm text-gray-600">
                Use the menu to manage designations, add users, and filter user records by designation or status.
            </p>
        </div>
    </section> --}}
</x-app-layout>
