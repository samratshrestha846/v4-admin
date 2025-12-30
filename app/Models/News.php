<?php

namespace App\Models;

use App\AwsWrapper;
use App\Constants\Constants;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

/**
 * @News
 */
class News extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'content', 'image', 'published_on', 'is_published', 'url_link', 'created_by'];

    protected $perPage = Constants::DEFAULT_PAGE_SIZE;

    protected $appends = ['image_url'];

    /**
     * @return string|null
     */
    public function getImageUrlAttribute()
    {
        $awsWrapper = App::make(AwsWrapper::class);

        return $this->image ? $awsWrapper->getFileUrl($this->image) : null;
    }
}
