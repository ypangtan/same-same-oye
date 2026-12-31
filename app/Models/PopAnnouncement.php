<?php

namespace App\Models;

use DateTimeInterface;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

use Helper;

use Carbon\Carbon;
use Illuminate\Support\Facades\App;

class PopAnnouncement extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'en_title',
        'zh_title',
        'image',
        'url',
        'en_text',
        'zh_text',
        'status',
        'publishing_date',
        'end_date',
    ];

    public function getImagePathAttribute() {
        return $this->attributes['image'] ? asset( 'storage/' . $this->attributes['image'] ) : null;
    }

    public function getTitleAttribute(){
        
        $nowLocale = App::getLocale();

        switch( $nowLocale ) {
            case 'zh':
                return $this->attributes['zh_title'] ?? ( $this->attributes['en_title'] ?? '' );
                break;
            default:
                return $this->attributes['en_title'] ?? '-';
                break;
        }
    }

    public function getTextAttribute(){
        
        $nowLocale = App::getLocale();

        switch( $nowLocale ) {
            case 'zh':
                return $this->attributes['zh_text'] ?? ( $this->attributes['en_text'] ?? '' );
                break;
            default:
                return $this->attributes['en_text'] ?? '-';
                break;
        }
    }

    public function getPublishingDateAttribute() {
        return $this->attributes['publishing_date'] ? Carbon::parse( $this->attributes['publishing_date'] )->format( 'Y-m-d H:i' ) : null;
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
        'en_title',
        'zh_title',
        'image',
        'url',
        'en_text',
        'zh_text',
        'status',
        'publishing_date',
        'end_date',
    ];

    protected static $logName = 'pop_announcements';

    protected static $logOnlyDirty = true;

    public function getActivitylogOptions(): LogOptions {
        return LogOptions::defaults()->logFillable();
    }

    public function getDescriptionForEvent( string $eventName ): string {
        return "{$eventName} ";
    }

    public function clicks()
    {
        return $this->hasMany(PopAnnouncementClick::class, 'pop_announcement_id');
    }
}
