<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CourseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        return [
            'id' => $this->id,
            'trainer_id' => $this->trainer_id,
            'title' => $this->title,
            'description' => $this->description,
            'lessons' => LessonResource::collection($this->whenLoaded('lessons')),
            'trainer' => $this->whenLoaded('trainer', function () {

                return [
                    'id' => $this->trainer->id,
                    'name' => $this->trainer->name,
                ];

            }),
        ];
    }
}
