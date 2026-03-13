<?php

namespace App\Repositories\Repos;

use App\Repositories\Interfaces\JobRepositoryInterface;
use App\Models\Job;
use App\Traits\JobFilterTrait;

class JobRepository implements JobRepositoryInterface
{
    use JobFilterTrait;

    public function getAll($filters = [], $paginate = 10)
    {
        $query = Job::with(['category', 'employer'])
            ->orderBy('id', 'desc');

        $query = $this->applyJobFilters($query, $filters);

        return $query->paginate($paginate);
    }

    public function find($id)
    {
        return Job::with(['category', 'employer'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return Job::create($data);
    }

    public function update($id, array $data)
    {
        $job = $this->find($id);
        $job->update($data);
        return $job;
    }

    public function delete($id)
    {
        return Job::destroy($id);
    }

    public function changeStatus($id, $status)
    {
        $job = $this->find($id);
        $job->update(['status' => $status]);
        return $job;
    }
}
