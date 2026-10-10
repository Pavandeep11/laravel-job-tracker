<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreApplicationRequest;
use App\Http\Requests\UpdateApplicationRequest;
use App\Http\Resources\ApplicationResource;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $applications = Application::query()
            ->where('user_id', $request->user()->id)
            ->with(['jobPosting.company', 'notes'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return ApplicationResource::collection($applications);
    }

    public function store(StoreApplicationRequest $request)
    {
        $application = $request->user()
            ->applications()
            ->create($request->validated());

        return (new ApplicationResource(
            $application->load(['jobPosting.company', 'notes'])
        ))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Request $request, Application $application)
    {
        Gate::authorize('view', $application);

        return new ApplicationResource(
            $application->load(['jobPosting.company', 'notes'])
        );
    }

    public function update(
        UpdateApplicationRequest $request,
        Application $application
    ) {
        Gate::authorize('update', $application);

        $application->update($request->validated());

        return new ApplicationResource(
            $application->load(['jobPosting.company', 'notes'])
        );
    }

    public function destroy(Request $request, Application $application)
    {
        Gate::authorize('delete', $application);

        $application->delete();

        return response()->noContent();
    }
}