<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Designation</th>
                <th>Contact</th>
                <th>Status</th>
                <th class="text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $user)
                <tr>
                    <td>
                        <p class="font-medium text-gray-800">{{ $user->name }}</p>
                        @if ($user->address)
                            <p class="mt-1 max-w-xs truncate text-xs text-gray-500">{{ $user->address }}</p>
                        @endif
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->designation?->title ?? 'N/A' }}</td>
                    <td>
                        <p>{{ $user->contact_number }}</p>
                        <p class="mt-1 text-xs text-gray-500">{{ $user->alternative_contact_number ?: 'No alternate' }}</p>
                    </td>
                    <td>
                        <span class="status-badge {{ $user->is_active ? 'status-active' : 'status-inactive' }}">
                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="flex justify-end gap-3">
                            <button type="button" class="btn-secondary" data-edit-user="{{ $user->id }}">
                                Edit
                            </button>
                            @if (! auth()->user()->is($user))
                                <button type="button" class="btn-danger" data-delete-user="{{ $user->id }}">
                                    Delete
                                </button>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-gray-500">No users found for the selected filters.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
