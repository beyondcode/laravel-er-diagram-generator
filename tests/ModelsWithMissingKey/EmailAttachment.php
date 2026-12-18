<?php

namespace BeyondCode\ErdGenerator\Tests\ModelsWithMissingKey;

use Illuminate\Database\Eloquent\Model;

class EmailAttachment extends Model
{
    /**
     * Laravel guesses the key "message_id" from the method name,
     * but the table column is "email_message_id".
     */
    public function message()
    {
        return $this->belongsTo(EmailMessage::class);
    }

    public function emailMessage()
    {
        return $this->belongsTo(EmailMessage::class);
    }
}
