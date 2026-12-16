<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Any modification here has to match the typescript's AvailabilityRule exported type in availabilityrule.ts file
 *
 * @property int $id
 * @property int $vendor_id
 * @property string $weekdays
 * @property Carbon $start_time
 * @property Carbon $end_time
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['vendor_id', 'weekdays', 'start_time', 'end_time'])]

class AvailabilityRule extends Model
{
    /** @use HasFactory<\Database\Factories\AvailabilityRuleFactory> */
    use HasFactory;

    /**
     * to link to the vendor who created the specific availabilityrule model
     *
     * @return BelongsTo<User, AvailabilityRule>
     */
    public function creator() : BelongsTo {
        return $this->belongsTo(User::class, 'vendor_id');
    }
}
