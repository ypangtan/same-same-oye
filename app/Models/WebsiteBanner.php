<?php

namespace App\Models;

use DateTimeInterface;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

use Helper;

use Carbon\Carbon;
use App\Services\StorageService;

class WebsiteBanner extends Model
{
    use HasFactory, LogsActivity;

    
    protected $fillable = [
        'en_name',
        'zh_name',
        'en_desc',
        'zh_desc',
        'image',
        'url',
        'priority',
        'title',
        'description',
        'sequence',
        'status',
        'publishing_date',
        'end_date',
    ];

    public function getPublishingDateAttribute() {
        return !empty( $this->attributes['publishing_date'] ) ? Carbon::parse( $this->attributes['publishing_date'] )->format( 'Y-m-d H:i' ) : null;
    }

    public function getImagePathAttribute() {
        if( $this->attributes['image'] ) {
            $localPath = storage_path ( 'app/public/' . $this->attributes['image'] );
            if ( file_exists( $localPath ) ) {
                return asset( 'storage/' . $this->attributes['image'] );
            }
        
            return StorageService::get( $this->attributes['image'] );
        }
        return '';
    }

    public function getImageUrlAttribute() {
        if( $this->attributes['image'] ) {
            $localPath = storage_path ( 'app/public/' . $this->attributes['image'] );
            if ( file_exists( $localPath ) ) {
                return asset( 'storage/' . $this->attributes['image'] );
            }
        
            return StorageService::get( $this->attributes['image'] );
        }
        return '';
    }

    public function getNameAttribute() {
        $locale = app()->getLocale();
        if( $locale == 'zh' ) {
            return $this->attributes['zh_name'] ?? $this->attributes['en_name'];
        } else {
            return $this->attributes['en_name'];
        }
    }

    public function getDescAttribute() {
        $locale = app()->getLocale();
        if( $locale == 'zh' ) {
            return $this->attributes['zh_desc'] ?? $this->attributes['en_desc'];
        } else {
            return $this->attributes['en_desc'];
        }
    }

    public function getEndDateAttribute() {
        return !empty( $this->attributes['end_date'] ) ? Carbon::parse( $this->attributes['end_date'] )->format( 'Y-m-d H:i' ) : null;
    }

    // end_date is stored as Asia/Kuala_Lumpur wall-clock, same as publishing_date
    public function hasEnded() {
        return $this->end_date && Carbon::parse( $this->end_date, 'Asia/Kuala_Lumpur' )->isPast();
    }

    public function getEncryptedIdAttribute() {
        return Helper::encode( $this->attributes['id'] );
    }

    protected function serializeDate( DateTimeInterface $date ) {
        return $date->timezone( 'Asia/Kuala_Lumpur' )->format( 'Y-m-d H:i:s' );
    }

    protected static $logAttributes = [
        'en_name',
        'zh_name',
        'en_desc',
        'zh_desc',
        'image',
        'url',
        'priority',
        'title',
        'description',
        'sequence',
        'status',
        'publishing_date',
        'end_date',
    ];

    protected static $logName = 'website_banners';

    protected static $logOnlyDirty = true;

    public function getActivitylogOptions(): LogOptions {
        return LogOptions::defaults()->logFillable();
    }

    public function getDescriptionForEvent( string $eventName ): string {
        return "{$eventName} ";
    }

    public function clicks()
    {
        return $this->hasMany(WebsiteBannerClick::class, 'website_banner_id');
    }
}
