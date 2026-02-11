<?php

namespace App\Livewire;

use App\Models\Job;
use Livewire\Component;

class JobModal extends Component
{
    public Job $job;

    public function mount($jobId)
    {
        $this->job = Job::with('company')->findOrFail($jobId);
    }

    public static function modalMaxWidth(): string
    {
        return '3xl';
    }

    public function render()
    {
        return view('livewire.job-modal');
    }
}
