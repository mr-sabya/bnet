<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quote extends Model
{
    use HasFactory;

    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'connected' => 'Connected',
        'rejected' => 'Rejected',
    ];

    public const STATUS_COLORS = [
        'new' => 'primary',
        'contacted' => 'warning',
        'connected' => 'success',
        'rejected' => 'danger',
    ];

    protected $fillable = [
        'name',
        'phone',
        'email',
        'package_id',
        'address',
        'district_id',
        'city_id',
        'status',
        'note',
    ];

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }
}
