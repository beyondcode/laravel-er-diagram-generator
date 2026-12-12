<?php

namespace BeyondCode\ErdGenerator\Tests\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Model
{

    public function doSomething($foo)
    {

    }

    public static $typedMethodInvocations = 0;

    public function displayName(): string
    {
        self::$typedMethodInvocations++;

        return 'a name';
    }

    public function isAdmin(): bool
    {
        self::$typedMethodInvocations++;

        return false;
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function avatar()
    {
        return $this->hasOne(Avatar::class);
    }

    public function comments()
    {
        return $this->belongsToMany(Comment::class);
    }

}