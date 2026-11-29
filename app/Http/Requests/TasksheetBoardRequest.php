<?php

namespace App\Http\Requests;

use App\Models\TasksheetEntry;
use App\Services\Board\PlanToBoardService;
use Illuminate\Contracts\Validation\Validator;

/**
 * Tasksheet "Add to board": the row's own fields, including the release the
 * plan's tasks go into (validated by the parent), and there must be a plan to
 * split.
 */
class TasksheetBoardRequest extends TasksheetEntryRequest
{
    public function withValidator(Validator $validator): void
    {
        parent::withValidator($validator);

        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            if (in_array($this->input('leave_type'), TasksheetEntry::FULL_DAY_LEAVE_TYPES, true)) {
                $validator->errors()->add('leave_type', 'A full-day leave has no tasks to add to the board.');
            } elseif (PlanToBoardService::plainText((string) $this->input('plan')) === '') {
                $validator->errors()->add('plan', 'Write the task plan first — it is what gets added to the board.');
            }
        });
    }
}
