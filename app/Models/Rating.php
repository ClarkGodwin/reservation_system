<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Support\Carbon;

/**
 * Any modification here has to match the typescript's Service exported type in service.ts file
 *
 * @property int $id
 * @property int $author_id
 * @property int $service_id
 * @property int $note
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['author_id', 'service_id', 'note'])]


class Rating extends Model
{
    /** @use HasFactory<\Database\Factories\RatingFactory> */
    use HasFactory;

    /**
     * This is the function describing the relationship between the Rating and the User model
     *
     * check the .dbml file for more details about this table
     *
     * @return BelongsTo<User, Rating>
     */
    public function author() : BelongsTo {
        return $this->belongsTo(User::class, 'author_id');
    }

}
