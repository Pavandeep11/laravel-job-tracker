<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ApplicationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,

            'user_id' => $this->user_id,

            'job_posting' => new JobPostingResource(
                $this->whenLoaded('jobPosting')
            ),

            'status' => $this->status,
            'applied_at' => $this->applied_at?->toDateString(),
            'cover_letter' => $this->cover_letter,
            'resume_version' => $this->resume_version,

            'notes' => ApplicationNoteResource::collection(
                $this->whenLoaded('notes')
            ),

            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}