<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class AppVersion extends Model
{
    use HasFactory, HasUuids;

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = ['download_url'];

    protected $fillable = [
        'app_id',
        'platform',
        'version_name',
        'version_code',
        'release_notes',
        'store_url',
        'force_update',
        'release_date',
    ];

    protected $casts = [
        'id' => 'string',
        'app_id' => 'string',
        'force_update' => 'boolean',
        'release_date' => 'date',
    ];

    public function app(): BelongsTo
    {
        return $this->belongsTo(App::class);
    }

    /**
     * Get the full download URL for the app version.
     *
     * @return \Illuminate\Database\Eloquent\Casts\Attribute
     */
    protected function downloadUrl(): Attribute
    {
        return Attribute::make(
            get: function ($value, $attributes) {
                $storeUrl = $attributes['store_url'] ?? null;

                if (!$storeUrl) {
                    return null;
                }

                // If it's already a full external URL, return it as is.
                if (Str::startsWith($storeUrl, ['http://', 'https://'])) {
                    return $storeUrl;
                }

                $name_file = str_replace("/storage/app_versions/", "", $storeUrl);

//                return route("download-app", ["filename" => $name_file]);
                return env('APP_URL') . '/download/' . $name_file;
            }
        );
    }
}
