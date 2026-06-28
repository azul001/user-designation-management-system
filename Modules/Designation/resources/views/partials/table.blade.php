<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th class="text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($designations as $designation)
                <tr>
                    <td class="font-medium text-gray-800">{{ $designation->title }}</td>
                    <td>
                        <span class="status-badge {{ $designation->is_active ? 'status-active' : 'status-inactive' }}">
                            {{ $designation->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="flex justify-end gap-3">
                            <button type="button" class="btn-secondary" data-edit-designation="{{ $designation->id }}">
                                Edit
                            </button>
                            <button type="button" class="btn-danger" data-delete-designation="{{ $designation->id }}">
                                Delete
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-gray-500">No designations found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
