<?php

namespace App\Models;

use App\Enums\SiteSettingType;
use Database\Factories\SiteSettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $group
 * @property string $key
 * @property string|null $value
 * @property SiteSettingType $type
 */
#[Fillable(['group', 'key', 'value', 'type'])]
class SiteSetting extends Model
{
    /** @use HasFactory<SiteSettingFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'type' => SiteSettingType::class,
        ];
    }
}
