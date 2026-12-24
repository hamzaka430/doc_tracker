<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

class WorkNote extends Model
{
    protected $connection = 'mysql_chat';
    protected $fillable = ['title', 'body'];
    protected $appends = ['updated_label'];

    // Title + body encrypted at rest, same as chat messages.
    public function setTitleAttribute($v): void { $this->attributes['title'] = ($v === null || $v === '') ? $v : Crypt::encryptString($v); }
    public function getTitleAttribute($v) { if (!$v) return $v; try { return Crypt::decryptString($v); } catch (DecryptException) { return $v; } }
    public function setBodyAttribute($v): void { $this->attributes['body'] = ($v === null || $v === '') ? $v : Crypt::encryptString($v); }
    public function getBodyAttribute($v) { if (!$v) return $v; try { return Crypt::decryptString($v); } catch (DecryptException) { return $v; } }

    public function getUpdatedLabelAttribute(): string
    {
        return $this->updated_at ? $this->updated_at->copy()->setTimezone('Asia/Karachi')->format('j M Y, g:i A') : '';
    }
}
