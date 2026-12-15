<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactRequest extends Model
{
    public const STATUSES = ['new' => 'New', 'in_progress' => 'In progress', 'closed' => 'Closed'];

    protected $fillable = ['name', 'email', 'company', 'organization_type', 'division_id', 'budget', 'message', 'locale', 'status'];

    public function division(): BelongsTo
    {
        return $this->belongsTo(Division::class);
    }
}
