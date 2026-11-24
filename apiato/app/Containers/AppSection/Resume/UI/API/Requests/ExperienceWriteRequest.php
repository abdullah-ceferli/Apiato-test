<?php

namespace App\Containers\AppSection\Resume\UI\API\Requests;

use App\Ship\Requests\AdminRequest;

abstract class ExperienceWriteRequest extends AdminRequest
{
    public function rules(): array
    {
        $required = $this->isMethod('POST') ? 'required' : 'sometimes';

        return [
            'company' => [$required, 'required', 'string', 'max:150'],
            'position' => [$required, 'required', 'string', 'max:150'],
            'description' => ['sometimes', 'nullable', 'string', 'max:20000'],
            'started_at' => [$required, 'required', 'date_format:Y-m-d'],
            'ended_at' => ['sometimes', 'nullable', 'date_format:Y-m-d'],
            'is_current' => ['sometimes', 'boolean'],
            'sort_order' => ['sometimes', 'integer', 'min:0', 'max:100000'],
        ];
    }

    public function after(): array
    {
        return [function (\Illuminate\Validation\Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }
            $previous = $this->isMethod('PATCH')
                ? app(\App\Containers\AppSection\Resume\Actions\FindExperienceAction::class)->run((int) $this->route('id'))
                : null;
            $current = $this->has('is_current') ? $this->boolean('is_current') : (bool) $previous?->is_current;
            $start = $this->input('started_at', $previous?->started_at?->format('Y-m-d'));
            $end = $this->has('ended_at') ? $this->input('ended_at') : $previous?->ended_at?->format('Y-m-d');
            if (!$current && !$end) {
                $validator->errors()->add('ended_at', 'Choose an end date or mark this as your current role.');
            } elseif (!$current && $start && $end < $start) {
                $validator->errors()->add('ended_at', 'The end date must be on or after the start date.');
            }
        }];
    }
}
