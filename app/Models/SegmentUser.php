<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SegmentUser extends Model
{
    use HasFactory;

    protected $fillable = [
        'segment',
        'custom_segment_name',
        'custom_segment_id',
    ];

    /**
     * If a custom segment is used, get the related Segment.
     */
    public function customSegment()
    {
        return $this->belongsTo(Segment::class, 'custom_segment_id');
    }
}
