<?php

namespace App\Livewire;

use App\Models\Task;
use Livewire\Component;

class UpdateTask extends Component
{
    public $title;
    public $description;
    public $dueDate;
    public $urgency;

    public $task;

    public function mount(Task $task)
    {
        $this->task = $task;
        $this->title = $this->task->title;
        $this->description = $this->task->description;
        $this->dueDate = $this->task->due_date;
        $this->urgency = $this->task->urgency;
    }

    public function rules()
    {
        return [
            'title' => 'required|string|min:2|max:50',
            'description' => 'required|string|min:2|max:50',
            'dueDate' => 'required|date|after:now',
            'urgency' => 'required|string|in:high,medium,low',
        ];
    }

    public function submit()
    {
        $this->validate();
        $this->task->title = $this->title;
        $this->task->description = $this->description;
        $this->task->due_date = $this->dueDate;
        $this->task->urgency = $this->urgency;

        $this->task->save();
        return redirect()->route('home_page');
    }

    public function render()
    {
        return view('livewire.update-task');
    }
}
