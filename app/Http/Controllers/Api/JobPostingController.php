<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\JobPostingResource;
use App\Models\JobPosting;
use App\Http\Requests\StoreJobPostingRequest;
use App\Http\Requests\UpdateJobPostingRequest;

class JobPostingController extends Controller
{
    
    public function index()
    {
        $query = JobPosting::query()
            ->with('company');

        if (request()->filled('search')) {
            $search = request('search');

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('company', function ($companyQuery) use ($search) {
                        $companyQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if (request()->filled('status') && request('status') !== 'all') {
            $query->where('status', request('status'));
        }

        $jobPostings = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return JobPostingResource::collection($jobPostings);
    }


    public function store(StoreJobPostingRequest $request)    
    {
        $jobPosting = JobPosting::create($request->validated());

        return (new JobPostingResource($jobPosting->load('company')))
            ->response()
            ->setStatusCode(201);
    }

    public function show(JobPosting $jobPosting)
    {
        return new JobPostingResource(
            $jobPosting->load('company')
        );
    }

    public function update(
        UpdateJobPostingRequest $request,
        JobPosting $jobPosting
    ) {
        $jobPosting->update($request->validated());
    
        return new JobPostingResource(
            $jobPosting->load('company')
        );
    }

    public function destroy(JobPosting $jobPosting)
    {
        $jobPosting->delete();

        return response()->noContent();
    }
}