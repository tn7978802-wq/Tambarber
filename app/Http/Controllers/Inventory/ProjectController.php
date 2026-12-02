<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\ProjectRequest;
use App\Http\Responses\LoadMoreResponse;
use App\Models\Project;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $projects = Project::withCount('inventoryTransactions')->orderBy('name')->paginate(20)->withQueryString();

        if ($request->ajax()) {
            return LoadMoreResponse::fromPaginator($projects, 'inventory.projects._rows', compact('projects'));
        }

        return view('inventory.projects.index', [
            'projects' => $projects,
        ]);
    }

    public function store(ProjectRequest $request): RedirectResponse
    {
        Project::create($request->validated());

        return back()->with('success', 'Đã thêm dự án/chi nhánh.');
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());

        return back()->with('success', 'Đã cập nhật dự án/chi nhánh.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return back()->with('success', 'Đã xóa dự án. Các phiếu cũ vẫn được giữ lại.');
    }
}
