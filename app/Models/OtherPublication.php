<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtherPublication extends Model
{
    use HasFactory;

    protected $table = 'other_publications';

    protected $fillable = [
        'title',
        'title_en',
        'slug',
        'description',
        'description_en',
        'content',
        'content_en',
        'banner',
        'pdf_file',
        'type_id',
        'program_id',
        'subprogram_id',
        'year',
        'author',
        'is_pinned',
        'is_featured',
        'views',
        'downloads',
        'metadata'
    ];

    protected $casts = [
        'metadata' => 'array',
        'is_pinned' => 'boolean',
        'is_featured' => 'boolean'
    ];

    public function type()
    {
        return $this->belongsTo(PublicationType::class, 'type_id');
    }

    public function program()
    {
        return $this->belongsTo(Program::class, 'program_id');
    }

    public function subprogram()
    {
        return $this->belongsTo(PublicationSubprogram::class, 'subprogram_id');
    }

    public function downloadsRelation()
    {
        return $this->hasMany(PublicationDownload::class, 'publication_id');
    }

    public function getLocalizedTitleAttribute()
    {
        if (app()->getLocale() == 'en' && !empty($this->title_en)) {
            return $this->title_en;
        }
        return $this->title;
    }

    public function getLocalizedDescriptionAttribute()
    {
        if (app()->getLocale() == 'en' && !empty($this->description_en)) {
            return $this->description_en;
        }
        return $this->description;
    }

    public function getLocalizedContentAttribute()
    {
        if (app()->getLocale() == 'en' && !empty($this->content_en)) {
            return $this->content_en;
        }
        return $this->content;
    }
}
