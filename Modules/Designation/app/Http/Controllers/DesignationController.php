<?php

namespace Modules\Designation\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;
use Modules\Designation\Models\Designation;

class DesignationController extends Controller
{
    public function index()
    {
        $designations = Designation::query()->latest()->get();

        if (request()->ajax()) {
            return response()->json([
                'table' => view('designation::partials.table', compact('designations'))->render(),
            ]);
        }

        return view('designation::index', compact('designations'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', 'unique:designations,title'],
            'is_active' => ['required', 'boolean'],
        ]);

        Designation::create($validated);

        return $this->successResponse('Designation created successfully.');
    }

    public function edit(Designation $designation): JsonResponse
    {
        return response()->json(['designation' => $designation]);
    }

    public function update(Request $request, Designation $designation): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('designations', 'title')->ignore($designation->id)],
            'is_active' => ['required', 'boolean'],
        ]);

        $designation->update($validated);

        return $this->successResponse('Designation updated successfully.');
    }

    public function destroy(Designation $designation): Response
    {
        $designation->delete();

        return response()->noContent();
    }

    private function successResponse(string $message): JsonResponse
    {
        $designations = Designation::query()->latest()->get();

        return response()->json([
            'message' => $message,
            'table' => view('designation::partials.table', compact('designations'))->render(),
        ]);
    }
}
