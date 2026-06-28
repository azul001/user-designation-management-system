<?php

namespace Modules\User\Http\Controllers;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Modules\Designation\Models\Designation;

class UserController extends Controller
{
    public function index()
    {
        $designations = Designation::query()->where('is_active', true)->orderBy('title')->get();
        $users = $this->filteredUsers($request = request());

        if ($request->ajax()) {
            return response()->json([
                'table' => view('user::partials.table', compact('users'))->render(),
            ]);
        }

        return view('user::index', [
            'users' => $users,
            'designations' => $designations,
            'filters' => [
                'designation_id' => $request->string('designation_id')->toString(),
                'status' => $request->string('status')->toString(),
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateUser($request);
        $validated['password'] = Hash::make($validated['password'] ?? 'Password@123');

        User::create($validated);

        return $this->successResponse('User created successfully.');
    }

    public function edit(User $user): JsonResponse
    {
        if (!auth()->user()->isSuperAdmin() && $user->isSuperAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        return response()->json([
            'user' => $user->load('designation'),
        ]);
    }

    public function update(Request $request, User $user): JsonResponse
    {
        if (!auth()->user()->isSuperAdmin() && $user->isSuperAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $this->validateUser($request, $user);

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        unset($validated['password_confirmation']);

        $user->update($validated);

        return $this->successResponse('User updated successfully.');
    }

    public function destroy(User $user): Response
    {
        if (!auth()->user()->isSuperAdmin() && $user->isSuperAdmin()) {
            abort(403, 'Unauthorized action.');
        }

        abort_if($user->is(auth()->user()), 422, 'You cannot delete the currently signed-in user.');

        $user->delete();

        return response()->noContent();
    }

    private function validateUser(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],
            'contact_number' => ['required', 'string', 'max:20'],
            'alternative_contact_number' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string'],
            'designation_id' => ['nullable', 'exists:designations,id'],
            'is_active' => ['required', 'boolean'],
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::defaults()],
        ]);
    }

    private function filteredUsers(Request $request)
    {
        return User::query()
            ->with('designation')
            ->when(!auth()->user()->isSuperAdmin(), fn ($query) => $query->where('email', '!=', 'super@gmail.com'))
            ->when($request->filled('designation_id'), fn ($query) => $query->where('designation_id', $request->integer('designation_id')))
            ->when($request->filled('status'), fn ($query) => $query->where('is_active', $request->status === '1'))
            ->orderBy('name')
            ->get();
    }

    private function successResponse(string $message): JsonResponse
    {
        $users = $this->filteredUsers(request());

        return response()->json([
            'message' => $message,
            'table' => view('user::partials.table', compact('users'))->render(),
        ]);
    }
}
