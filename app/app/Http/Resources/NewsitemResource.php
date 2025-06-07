<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NewsitemResource extends JsonResource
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
            'title' => $this->title,
            'status' => $this->status,
            'sections' => SectionResource::collection($this->whenLoaded('sections')),
            'links' => LinkResource::collection($this->whenLoaded('links')),
            'writer' => new UserResource($this->whenLoaded('writer')),
            'category' => new CategoryResource($this->whenLoaded('category')),
            'image_url' => $this->image_url,
            'image_alt' => $this->image_alt,
            'admin_comment' => $this->admin_comment,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
