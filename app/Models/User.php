<?php

namespace App\Models;

use App\Traits\GeneralHelperTrait;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use Milon\Barcode\DNS2D;
use Spatie\Image\Manipulations;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, SoftDeletes, HasFactory, Notifiable, GeneralHelperTrait, HasRoles;

    /**
     * @var int|mixed
     */


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'avatar',
        'password',
        'jop',
        'type',
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
        'branch_id',
        'country_code_id',
        'complete_register',
        'qr_code',
        'code',
        'job_title_id',
        'remotely',
        'lat',
        'lng',
        'is_supervisor' ,
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     *  Setup model event hooks
     */
    public static function boot()
    {
        parent::boot();
        self::creating(function ($model) {
            $model->uuid = (string)Str::uuid();
        });
    }

    public function supports()
    {
        return $this->morphMany(Support::class, 'supportable')->orderByDesc('id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id')->withTrashed();
    }

    public function moderatorGroups()
    {
        return $this->belongsToMany(Group::class, 'group_moderators', 'moderator_id', 'group_id');
    }

    public function employeesGroups()
    {
        return $this->belongsToMany(Group::class, 'group_employees', 'employee_id', 'group_id');
    }

    public function missionNotifiers()
    {
        return $this->belongsToMany(Mission::class, 'mission_notifiers', 'notifier_id', 'mission_id')->orderByDesc('missions.id');
    }

    public function missions()
    {
        return $this->morphMany(Mission::class, 'performable')->orderByDesc('missions.id');
    }

    public function missionsReviewer()
    {
        return $this->hasMany(Mission::class, 'reviewer_id')->orderByDesc('missions.id');
    }

    public function missionsReviewerRequests()
    {
        return $this->belongsToMany(Mission::class, 'mission_reviewers', 'reviewer_id', 'mission_id')->orderByDesc('missions.id');
    }

    public function missionsModerator()
    {
        return $this->hasMany(Mission::class, 'moderator_id');
    }

    public function createQr()
    {
        $barcode = new DNS2D();
        $code = $barcode->getBarcodePNG(User::where('id', $this->id)->value('uuid'), "QRCODE");

        return $code;
    }

    public function deviceTokens()
    {
        return $this->hasMany(DeviceToken::class, 'user_id');
    }

    public function subscriptionChecker()
    {
        /*
         * false => need to subscribe
         * true => in subscribe
         */
        $lastSubscription = Subscription::orderByDesc('id')->where('is_active', 1)->first();
        if (!$lastSubscription || Carbon::parse($lastSubscription->end_date) < Carbon::now()) {
            return false;
        }
        if (Carbon::parse($lastSubscription->end_date) >= Carbon::now()) {
            return true;
        }
    }

    public function appNotifications()
    {
        return $this->morphMany(Notifiaction::class, 'notifiable')->orderByDesc('notifications.id');

    }

    /**
     *  Create new resource
     */
    public static function store($inputs)
    {
        return self::create($inputs);
    }

    /**
     *  Update existing resource
     */
    public static function edit($inputs, $resource)
    {
        return self::where('id', $resource)->update($inputs);
    }

    /**
     *  Delete existing resource
     */
    public static function remove($resource)
    {
        return self::where('id', $resource)->delete();
    }

    /**
     *  Get a specific resource
     */
    public static function getBy($by, $resource)
    {
        return self::where($by, $resource)->first();
    }

    /**
     *  Get all resource rows
     */
    public static function getAll()
    {
        return self::all();
    }

    public static function getOneBy($parameters = [])
    {
        $model = new self();
        $result = $model->getFromModelByParameters($model, $parameters);

        return $result->first();
    }

    /**
     *  Get all resource
     */
    public static function getAllBy($parameters = [])
    {
        $model = new self();
        $result = $model->getFromModelByParameters($model, $parameters);

        return $result->get();
    }

    /**
     *  Relationship with users
     */
    public function createdByUser()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    /**
     *  Relationship with users
     */
    public function updatedByUser()
    {
        return $this->belongsTo(User::class, 'updated_by_user_id');
    }

    /**
     *  Relationship with users
     */
    public function deletedByUser()
    {
        return $this->belongsTo(User::class, 'deleted_by_user_id');
    }


    public function getImageAttribute()
    {
        $file = assets_url('images/default.png');

        if (isset($this->attributes['avatar'])) {
            return config('services.oracle.url') . 'users/' . $this->attributes['avatar'];
        }
        return $file;
    }

    public function registration_tokens()
    {
        return $this->hasMany(RegistrationToken::class, 'user_id');
    }

    public function job_title()
    {
        return $this->belongsTo(Lookup::class, 'job_title_id')->withTrashed();
    }

    public function attendacnces()
    {
        return $this->hasMany(Attendance::class, 'user_id')->orderByDesc('created_at');
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class, 'user_id')->orderByDesc('created_at');
    }

    public function reminderCategories()
    {
        return $this->hasMany(ReminderCategory::class, 'user_id');

    }
    public function scopeFilterByRole($query)
    {
        return $query->where(function ($query) {
            $query->where(function ($query) {
                $query->whereIn('type', ['moderator', 'employee']);
            })
                ->orWhere(function ($query) {
                    $query->where('type', 'admin')
                        ->where('is_supervisor', 1);
                });
        });
    }
    public function scopeFilterByData($query, $data)
    {
        if (!empty($data)) {
            $query->where(function ($query) use ($data) {
                $query->where('uuid', $data)
                    ->orWhere('phone', $data)
                    ->orWhere('name', 'like', "%{$data}%");
            });
        }

        return $query;
    }
}
