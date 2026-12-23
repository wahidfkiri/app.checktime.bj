<?php
// app/Models/Setting.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'email',
        'email_is_active',
        'email_employees_is_active',
        'sms_is_active',
        'sms_credit',
    ];

    protected $casts = [
        'email_is_active' => 'boolean',
        'sms_is_active' => 'boolean',
        'email_employees_is_active' => 'boolean',
        'sms_credit' => 'integer',
    ];

    /**
     * Get the client that owns the setting
     */
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function decrement($column, $amount = 1, array $extra = [])
    {
        if ($column === 'sms_credit') {
            $newValue = max(0, $this->sms_credit - $amount);
            $this->sms_credit = $newValue;
            $this->save();
            return $this;
        }
        
        // For other columns, use parent method
        return parent::decrement($column, $amount, $extra);
    }

    /**
     * Tolérance de retard (minutes) configurée via le réglage
     * global « late_tolerance_minutes » (app_settings : la table settings n'est
     * pas en clé/valeur). 0 par défaut si absent.
     */
    public static function lateToleranceMinutes(): int
    {
        try {
            $value = AppSetting::where('key', 'late_tolerance_minutes')->value('value');
            return max(0, (int) $value);
        } catch (\Throwable $e) {
            return 0;
        }
    }

}