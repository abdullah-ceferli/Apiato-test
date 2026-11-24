<?php

namespace App\Containers\AppSection\Contact\UI\API\Transformers;

use App\Containers\AppSection\Contact\Models\ContactMessage;
use App\Ship\Parents\Transformers\Transformer;

final class ContactMessageTransformer extends Transformer
{
    public function transform(ContactMessage $record): array
    {
        return [
            'id' => $record->id,
            'name' => $record->name,
            'email' => $record->email,
            'subject' => $record->subject,
            'message' => $record->message,
            'is_read' => $record->is_read,
            'created_at' => $record->created_at?->toIso8601String(),
        ];
    }
}
