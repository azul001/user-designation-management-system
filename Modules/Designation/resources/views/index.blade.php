<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="page-title">Manage Designations</h1>
            <p class="page-subtitle">Add and edit designation records.</p>
        </div>
    </x-slot>

    <div class="grid gap-8 xl:grid-cols-[360px_minmax(0,1fr)]">
        <section class="card">
            <div class="card-body">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800" id="designation-form-title">Add Designation</h2>
                    <p class="mt-1 text-sm text-gray-500">Provide a unique title and status.</p>
                </div>
                <button type="button" id="designation-reset" class="btn-secondary">Reset</button>
            </div>

            <div id="designation-alert" class="mt-6 hidden"></div>

            <form id="designation-form" class="mt-6 space-y-5" data-store-url="{{ route('designation.store') }}">
                @csrf
                <input type="hidden" name="_method" value="POST">
                <input type="hidden" name="designation_id" value="">

                <div>
                    <label for="designation-title" class="form-label">Designation Title</label>
                    <input id="designation-title" name="title" type="text" class="form-input" placeholder="e.g. Operations Manager">
                    <p class="form-error hidden" data-error="title"></p>
                </div>

                <div>
                    <label for="designation-status" class="form-label">Status</label>
                    <select id="designation-status" name="is_active" class="form-select">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                    <p class="form-error hidden" data-error="is_active"></p>
                </div>

                <button type="submit" class="btn-primary w-full">Save Designation</button>
            </form>
            </div>
        </section>

        <section class="card overflow-hidden">
            <div class="card-body border-b border-gray-200">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">Designation List</h2>
                    <p class="mt-1 text-sm text-gray-500">Titles and current status.</p>
                </div>
            </div>

            <div id="designation-table">
                @include('designation::partials.table', ['designations' => $designations])
            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            (() => {
                const form = document.getElementById('designation-form');
                const alertBox = document.getElementById('designation-alert');
                const tableBox = document.getElementById('designation-table');
                const resetButton = document.getElementById('designation-reset');
                const titleNode = document.getElementById('designation-form-title');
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
                    form.querySelector('input[name="designation_id"]').value = '';
                    titleNode.textContent = 'Add Designation';
                    clearErrors();
                };

                const submitForm = async (event) => {
                    event.preventDefault();
                    clearErrors();

                    try {
                        const response = await axios.post(form.action || form.dataset.storeUrl, new FormData(form), {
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

                        showAlert('Unable to save the designation right now.', 'error');
                    }
                };

                const loadDesignation = async (id) => {
                    clearErrors();
                    const response = await axios.get(`/designations/${id}/edit`, {
                        headers: { Accept: 'application/json' },
                    });

                    const designation = response.data.designation;
                    form.action = `/designations/${designation.id}`;
                    form.querySelector('input[name="_method"]').value = 'PUT';
                    form.querySelector('input[name="designation_id"]').value = designation.id;
                    form.querySelector('[name="title"]').value = designation.title;
                    form.querySelector('[name="is_active"]').value = designation.is_active ? '1' : '0';
                    titleNode.textContent = 'Edit Designation';
                    showAlert(`Editing ${designation.title}.`);
                };

                const deleteDesignation = async (id) => {
                    if (!window.confirm('Delete this designation?')) {
                        return;
                    }

                    await axios.delete(`/designations/${id}`, {
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            Accept: 'application/json',
                        },
                    });

                    const response = await axios.get('{{ route('designation.index') }}', {
                        headers: { Accept: 'application/json' },
                    });
                    tableBox.innerHTML = response.data.table;
                    showAlert('Designation deleted successfully.');
                    resetForm();
                };

                form.addEventListener('submit', submitForm);
                resetButton.addEventListener('click', resetForm);

                tableBox.addEventListener('click', (event) => {
                    const editButton = event.target.closest('[data-edit-designation]');
                    const deleteButton = event.target.closest('[data-delete-designation]');

                    if (editButton) {
                        loadDesignation(editButton.dataset.editDesignation);
                    }

                    if (deleteButton) {
                        deleteDesignation(deleteButton.dataset.deleteDesignation);
                    }
                });
            })();
        </script>
    @endpush
</x-app-layout>
