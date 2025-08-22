<?php

namespace App\Livewire;

use App\Models\Task;
use Livewire\Component;
use Livewire\WithPagination;

class TaskManager extends Component
{
    use WithPagination;



    public $title;
    public $description;
    public $dueDate;
    public $urgency;

    public $editingTask;

    public $searchByName = '';
    public $searchByUrgency = '';
    public $searchByDueDate = '';

    public $paginateNb = 10;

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
        $task = new Task();
        $task->title = $this->title;
        $task->description = $this->description;
        $task->due_date = $this->dueDate;
        $task->urgency = $this->urgency;

        $task->save();

        $this->resetInputs();
    }

    public function delete(int $id)
    {
        $task = Task::findOrFail($id);
        $task->delete();
    }



    public function resetInputs()
    {
        $this->title = "";
        $this->description = "";
        $this->dueDate = "";
        $this->urgency = "";
    }

    public function updated()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Task::query();
        if ($this->searchByName !== '') {
            $query->where('title', 'like', '%' . $this->searchByName . '%');
        }
        if ($this->searchByUrgency !== '') {
            $query->where('urgency', $this->searchByUrgency);
        }
        if ($this->searchByDueDate !== '') {
            $query->where('due_date', $this->searchByDueDate);
        }
        // $this->tasks = $query->paginate($this->paginateNb);
        return view('livewire.task-manager', [
            'tasks' => $query->paginate($this->paginateNb)
        ]);
    }
}
