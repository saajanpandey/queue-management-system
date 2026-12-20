<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = ['ticket_number', 'customer_name', 'status'];

    public static function statuses(): array
    {
        return [
            'waiting' => 'Waiting',
            'serving' => 'Serving',
            'completed' => 'Completed',
            'skipped' => 'Skipped',
        ];
    }

    public function getStatusLabelAttribute()
    {
        return self::statuses()[$this->status] ?? ucfirst($this->status);
    }
}
