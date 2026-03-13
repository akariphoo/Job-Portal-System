<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Interfaces\JobRepositoryInterface;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    protected $jobRepo;

    public function __construct(JobRepositoryInterface $jobRepo)
    {
        $this->jobRepo = $jobRepo;
    }

    public function index(Request $request)
    {
        $filters = [
            'title' => $request->title,
            'location' => $request->location,
            'category_id' => $request->category_id,
        ];

        $jobs = $this->jobRepo->getAll($filters);

        $categories = Category::all();

        return view('admin.jobs.index', compact('jobs', 'categories', 'filters'));
    }

    public function create()
    {
        $categories = Category::all();
        $employers = User::whereHas('role', fn($q) => $q->where('name', 'employer'))->get();
        return view('admin.jobs.create', compact('categories', 'employers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'user_id' => 'nullable|exists:users,id',
            'status'      => 'required|in:active,expired,closed',
            'expires_at' => 'nullable|date|after_or_equal:today',
        ]);
        $data['user_id'] = Auth::id();

        $this->jobRepo->create($data);
        return redirect()->route('admin.jobs.index')->with('success', 'Job created');
    }

    public function edit($id)
    {
        $job = $this->jobRepo->find($id);
        $categories = Category::all();
        $employers = User::whereHas('role', fn($q) => $q->where('name', 'employer'))->get();
        return view('admin.jobs.edit', compact('job', 'categories', 'employers'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'user_id' => 'nullable|exists:users,id',
            'status'      => 'required|in:active,expired,closed',
            'expires_at' => 'nullable|date|after_or_equal:today',
        ]);

        $this->jobRepo->update($id, $data);
        return redirect()->route('admin.jobs.index')->with('success', 'Job updated');
    }

    public function destroy($id)
    {
        $this->jobRepo->delete($id);
        return redirect()->route('admin.jobs.index')->with('success', 'Job deleted');
    }

    // Admin Approve/Reject shortcut
    public function approve($id)
    {
        $this->jobRepo->changeStatus($id, 'active');
        return redirect()->route('admin.jobs.index')->with('success', 'Job approved');
    }

    public function reject($id)
    {
        $this->jobRepo->changeStatus($id, 'rejected');
        return redirect()->route('admin.jobs.index')->with('success', 'Job rejected');
    }
}
