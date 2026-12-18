<?php

namespace BeyondCode\ErdGenerator\Tests\ModelsWithMissingKey;

use Illuminate\Database\Eloquent\Model;

class EmailMessage extends Model
{
    public function attachments()
    {
        return $this->hasMany(EmailAttachment::class);
    }
}
