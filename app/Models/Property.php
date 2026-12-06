<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Property extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'property_code',
        'property_type',
        'contact_number',
        'email',
        'address',
        'landmark',
        'city',
        'state',
        'pincode',
        'status',
        'created_by',
    ];

    /**
     * User who originally created this property.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Users who have access to this property.
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'property_user')
            ->withPivot([
                'role_id',
                'status',
            ])
            ->withTimestamps();
    }

    /**
     * Property-specific settings.
     */
    public function settings(): HasOne
    {
        return $this->hasOne(PropertySetting::class);
    }

    /**
     * Roles configured for this property.
     */
    public function roles(): HasMany
    {
        return $this->hasMany(Role::class);
    }

    /**
     * Modules available for delegation in this property.
     */
    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(
            Module::class,
            'property_module_permissions'
        )
            ->withPivot('permission_id')
            ->withTimestamps();
    }

    /**
     * Permissions available for delegation in this property.
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(
            Permission::class,
            'property_module_permissions'
        )
            ->withPivot('module_id')
            ->withTimestamps();
    }
}