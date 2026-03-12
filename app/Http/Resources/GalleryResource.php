<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GalleryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'file_path' => $this->file_path,
            'thumbnail' => $this->thumbnail,
            'category' => $this->category,
            'likes_count' => $this->likes_count,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at,
        ];
    }
}
