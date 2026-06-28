<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Manage Users</h1>
            <p class="page-subtitle">Create, edit, and filter user records.</p>
        </div>
    </x-slot>

    <div class="grid gap-8 xl:grid-cols-[400px_minmax(0,1fr)]">
        <section class="space-y-8">
            <div class="card">
                <div class="card-body">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-800" id="user-form-title">Add User</h2>
                        <p class="mt-1 text-sm text-gray-500">Enter basic user details and status.</p>
                    </div>
                    <button type="button" id="user-reset" class="btn-secondary">Reset</button>
                </div>

                <div id="user-alert" class="mt-6 hidden"></div>

                <form id="user-form" class="mt-6 space-y-5" data-store-url="{{ route('user.store') }}">
                    @csrf
                    <input type="hidden" name="_method" value="POST">
                    <input type="hidden" name="user_id" value="">

                    <div>
                        <label class="form-label" for="user-name">Name</label>
                        <input id="user-name" name="name" type="text" class="form-input" placeholder="Full name">
                        <p class="form-error hidden" data-error="name"></p>
                    </div>

                    <div>
                        <label class="form-label" for="user-email">Email</label>
                        <input id="user-email" name="email" type="email" class="form-input" placeholder="name@example.com">
                        <p class="form-error hidden" data-error="email"></p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="form-label" for="user-contact">Contact Number</label>
                            <input id="user-contact" name="contact_number" type="text" class="form-input" placeholder="Primary contact">
                            <p class="form-error hidden" data-error="contact_number"></p>
                        </div>
                        <div>
                            <label class="form-label" for="user-alt-contact">Alternative Contact Number</label>
                            <input id="user-alt-contact" name="alternative_contact_number" type="text" class="form-input" placeholder="Optional">
                            <p class="form-error hidden" data-error="alternative_contact_number"></p>
                        </div>
                    </div>

                    <div>
                        <label class="form-label" for="user-address">Address</label>
                        <textarea id="user-address" name="address" class="form-textarea" placeholder="Street, city, state"></textarea>
                        <p class="form-error hidden" data-error="address"></p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="form-label" for="user-designation">Designation</label>
                            <select id="user-designation" name="designation_id" class="form-select">
                                <option value="">Select designation</option>
                                @foreach ($designations as $designation)
                                    <option value="{{ $designation->id }}">{{ $designation->title }}</option>
                                @endforeach
                            </select>
                            <p class="form-error hidden" data-error="designation_id"></p>
                        </div>
                        <div>
                            <label class="form-label" for="user-status">Status</label>
                            <select id="user-status" name="is_active" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                            <p class="form-error hidden" data-error="is_active"></p>
                        </div>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="form-label" for="user-password">Password</label>
                            <input id="user-password" name="password" type="password" class="form-input" placeholder="Required on create">
                            <p class="form-error hidden" data-error="password"></p>
                        </div>
                        <div>
                            <label class="form-label" for="user-password-confirmation">Confirm Password</label>
                            <input id="user-password-confirmation" name="password_confirmation" type="password" class="form-input" placeholder="Repeat password">
                        </div>
                    </div>

                    <button type="submit" class="btn-primary w-full">Save User</button>
                </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                <h2 class="text-lg font-semibold text-gray-800">Filters</h2>
                <p class="mt-1 text-sm text-gray-500">Filter the user list by designation and status.</p>

                <form id="user-filter-form" class="mt-6 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="form-label" for="filter-designation">Designation</label>
                        <select id="filter-designation" name="designation_id" class="form-select">
                            <option value="">All designations</option>
                            @foreach ($designations as $designation)
                                <option value="{{ $designation->id }}" @selected($filters['designation_id'] == $designation->id)>{{ $designation->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label" for="filter-status">Status</label>
                        <select id="filter-status" name="status" class="form-select">
                            <option value="">All statuses</option>
                            <option value="1" @selected($filters['status'] === '1')>Active</option>
                            <option value="0" @selected($filters['status'] === '0')>Inactive</option>
                        </select>
                    </div>
                </form>
                </div>
            </div>
        </section>

        <section class="card overflow-hidden">
            <div class="card-body border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-800">User List</h2>
            </div>

            <div id="user-table">
                @include('user::partials.table', ['users' => $users])
            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            (() => {
                const form = document.getElementById('user-form');
                const filterForm = document.getElementById('user-filter-form');
                const tableBox = document.getElementById('user-table');
                const alertBox = document.getElementById('user-alert');
                const resetButton = document.getElementById('user-reset');
                const titleNode = document.getElementById('user-form-title');
                const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

                const clearErrors = () => {
                    form.querySelectorAll('[data-error]').forEach((node) => {
                        node.textContent = '';
                        node.classList.add('hidden');
                    });
                };

                const showAlert = (message, type = 'success') => {
                    alertBox.className = `alert ${type === 'success' ? 'alert-success' : 'alert-error'}`;
                    alertBox.textContent = message;
                    alertBox.classList.remove('hidden');
                };

                const resetForm = () => {
                    form.reset();
                    form.action = form.dataset.storeUrl;
                    form.querySelector('input[name="_method"]').value = 'POST';
                    form.querySelector('input[name="user_id"]').value = '';
                    titleNode.textContent = 'Add User';
                    clearErrors();
                };

                const filterParams = () => new URLSearchParams(new FormData(filterForm));

                const refreshTable = async () => {
                    const response = await axios.get(`{{ route('user.index') }}?${filterParams().toString()}`, {
                        headers: { Accept: 'application/json' },
                    });

                    tableBox.innerHTML = response.data.table;
                };

                const submitForm = async (event) => {
                    event.preventDefault();
                    clearErrors();

                    try {
                        const url = form.action || form.dataset.storeUrl;
                        const response = await axios.post(`${url}?${filterParams().toString()}`, new FormData(form), {
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                Accept: 'application/json',
                            },
                        });

                        tableBox.innerHTML = response.data.table;
                        showAlert(response.data.message);
                        resetForm();
                    } catch (error) {
                        if (error.response?.status === 422) {
                            Object.entries(error.response.data.errors).forEach(([field, messages]) => {
                                const node = form.querySelector(`[data-error="${field}"]`);
                                if (node) {
                                    node.textContent = messages[0];
                                    node.classList.remove('hidden');
                                }
                            });
                            return;
                        }

                        showAlert('Unable to save the user right now.', 'error');
                    }
                };

                const loadUser = async (id) => {
                    clearErrors();
                    const response = await axios.get(`/users/${id}/edit`, {
                        headers: { Accept: 'application/json' },
                    });
                    const user = response.data.user;

                    form.action = `/users/${user.id}`;
                    form.querySelector('input[name="_method"]').value = 'PUT';
                    form.querySelector('input[name="user_id"]').value = user.id;
                    form.querySelector('[name="name"]').value = user.name ?? '';
                    form.querySelector('[name="email"]').value = user.email ?? '';
                    form.querySelector('[name="contact_number"]').value = user.contact_number ?? '';
                    form.querySelector('[name="alternative_contact_number"]').value = user.alternative_contact_number ?? '';
                    form.querySelector('[name="address"]').value = user.address ?? '';
                    form.querySelector('[name="designation_id"]').value = user.designation_id ?? '';
                    form.querySelector('[name="is_active"]').value = user.is_active ? '1' : '0';
                    form.querySelector('[name="password"]').value = '';
                    form.querySelector('[name="password_confirmation"]').value = '';
                    titleNode.textContent = 'Edit User';
                    showAlert(`Editing ${user.name}.`);
                };

                const deleteUser = async (id) => {
                    if (!window.confirm('Delete this user?')) {
                        return;
                    }

                    await axios.delete(`/users/${id}`, {
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            Accept: 'application/json',
                        },
                    });

                    await refreshTable();
                    showAlert('User deleted successfully.');
                    resetForm();
                };

                form.addEventListener('submit', submitForm);
                resetButton.addEventListener('click', resetForm);
                filterForm.addEventListener('change', refreshTable);

                tableBox.addEventListener('click', (event) => {
                    const editButton = event.target.closest('[data-edit-user]');
                    const deleteButton = event.target.closest('[data-delete-user]');

                    if (editButton) {
                        loadUser(editButton.dataset.editUser);
                    }

                    if (deleteButton) {
                        deleteUser(deleteButton.dataset.deleteUser);
                    }
                });
            })();
        </script>
    @endpush
</x-app-layout>
