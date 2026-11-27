<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * One row with the SMTP settings saved from Admin > Mail settings.
 * When the row exists it overrides the MAIL_* values from .env.
 */
class MailSetting extends Model
{
    protected $fillable = [
        'mailer', 'host', 'port', 'username', 'password',
        'encryption', 'from_address', 'from_name',
    ];

    protected $hidden = ['password'];

    /** Password is stored encrypted (APP_KEY). */
    public function setPasswordAttribute($value): void
    {
        $this->attributes['password'] = ($value === null || $value === '') ? null : Crypt::encryptString($value);
    }

    public function getDecryptedPassword(): ?string
    {
        if (empty($this->attributes['password'])) {
            return null;
        }

        try {
            return Crypt::decryptString($this->attributes['password']);
        } catch (Throwable) {
            return null;   // APP_KEY changed - password must be saved again
        }
    }

    /** Copy the saved settings into Laravel's mail config. */
    public static function applyToConfig(): void
    {
        try {
            if (! Schema::hasTable('mail_settings')) {
                return;
            }
            $s = static::first();
        } catch (Throwable) {
            return;        // database not ready (e.g. during install)
        }

        if (! $s || ! $s->host) {
            return;
        }

        config([
            'mail.default'                 => $s->mailer ?: 'smtp',
            'mail.mailers.smtp.host'       => $s->host,
            'mail.mailers.smtp.port'       => $s->port ?: 587,
            'mail.mailers.smtp.username'   => $s->username,
            'mail.mailers.smtp.password'   => $s->getDecryptedPassword(),
            'mail.mailers.smtp.scheme'     => $s->encryption === 'ssl' ? 'smtps' : null,
            'mail.from.address'            => $s->from_address ?: config('mail.from.address'),
            'mail.from.name'               => $s->from_name ?: config('mail.from.name'),
        ]);
    }
}
