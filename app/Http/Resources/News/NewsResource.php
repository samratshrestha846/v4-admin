<?php

namespace App\Http\Resources\News;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @NewsResource
 */
class NewsResource extends JsonResource
{
    /**
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'image_url' => $this->image_url,
            'title' => $this->title,
            'content' => $this->content,
            'published_on' => $this->published_on,
            'is_published' => $this->is_published,
            'url_link' => $this->url_link,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
        ];
    }
}
