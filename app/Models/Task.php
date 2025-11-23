<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    /** @use HasFactory<\Database\Factories\TaskFactory> */
    use HasFactory;

    protected $fillable = [
        'description',
        'due_date',
        'done',
    ];

    protected $casts = [
        'due_date' => 'date',
        'done' => 'boolean',
    ];

    /**
     * Scope to order tasks by urgency.
     * Tasks with due date appear first (oldest first),
     * then tasks without due date (latest created_at),
     * then done tasks.
     */
    public function scopeOrderedByUrgency($query)
    {
        return $query->orderByRaw('
            CASE 
                WHEN done = 1 THEN 3
                WHEN due_date IS NOT NULL THEN 1
                ELSE 2
            END
        ')
        ->orderBy('due_date', 'asc')
        ->orderBy('created_at', 'desc');
    }

    /**
     * Scope to filter tasks by status.
     * 
     * @param string|null $status 'overdue', 'open', or null/empty for all
     */
    public function scopeFilterByStatus($query, $status)
    {
        if ($status === 'overdue') {
            return $query->where('due_date', '<', now()->toDateString())
                ->where('done', false);
        }

        if ($status === 'open') {
            return $query->where('done', false);
        }

        return $query;
    }
}
