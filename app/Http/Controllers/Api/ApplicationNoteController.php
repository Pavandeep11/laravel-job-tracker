<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreApplicationNoteRequest;
use App\Http\Requests\UpdateApplicationNoteRequest;
use App\Http\Resources\ApplicationNoteResource;
use App\Models\Application;
use App\Models\ApplicationNote;
use Illuminate\Support\Facades\Gate;

class ApplicationNoteController extends Controller
{
    public function index(Application $application)
    {
        Gate::authorize('view', $application);

        $notes = $application->notes()
            ->orderByDesc('created_at')
            ->paginate(10);

        return ApplicationNoteResource::collection($notes);
    }

    public function store(
        StoreApplicationNoteRequest $request,
        Application $application
    ) {
        Gate::authorize('update', $application);

        $note = $application->notes()->create(
            $request->validated()
        );

        return (new ApplicationNoteResource($note))
            ->response()
            ->setStatusCode(201);
    }

    public function show(
        Application $application,
        ApplicationNote $applicationNote
    ) {
        Gate::authorize('view', $application);

        abort_unless(
            $applicationNote->application_id === $application->id,
            404
        );

        return new ApplicationNoteResource($applicationNote);
    }

    public function update(
        UpdateApplicationNoteRequest $request,
        Application $application,
        ApplicationNote $applicationNote
    ) {
        Gate::authorize('update', $application);

        abort_unless(
            $applicationNote->application_id === $application->id,
            404
        );

        $applicationNote->update($request->validated());

        return new ApplicationNoteResource($applicationNote);
    }

    public function destroy(
        Application $application,
        ApplicationNote $applicationNote
    ) {
        Gate::authorize('delete', $application);

        abort_unless(
            $applicationNote->application_id === $application->id,
            404
        );

        $applicationNote->delete();

        return response()->noContent();
    }
}