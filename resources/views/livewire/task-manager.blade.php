<div class="p-6">

    <!-- Search Input -->
    <div class="max-w-md mx-auto mt-6 space-y-4">

        <!-- Search by Name -->
        <div>
            <input type="text" wire:model.live.debounce.500ms="searchByName" placeholder="Search by name..."
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-blue-300 placeholder-gray-400 transition">
        </div>

        <!-- Search by Urgency -->
        <div>
            <select wire:model.live.debounce.500ms="searchByUrgency"
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-blue-300 transition">
                <option value="">Select urgency</option>
                <option value="low">Low</option>
                <option value="medium">Medium</option>
                <option value="high">High</option>
            </select>
        </div>

        <!-- Search by Due Date -->
        <div>
            <input type="date" wire:model.live.debounce.500ms="searchByDueDate"
                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-300 focus:border-blue-300 transition">
        </div>

    </div>

    <!-- Tasks Table -->
    <table class="w-full border-collapse shadow-lg rounded-lg overflow-hidden mt-6">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-3 text-left">Title</th>
                <th class="p-3 text-left">Description</th>
                <th class="p-3 text-left">Due Date</th>
                <th class="p-3 text-left">Urgency</th>
                <th class="p-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 bg-white">
            @forelse ($tasks as $task)
                <tr wire:key="{{ $task->id }}" class="hover:bg-gray-50">
                    <td class="p-3 font-medium">{{ $task->title }}</td>
                    <td class="p-3 text-gray-700">{{ $task->description }}</td>
                    <td class="p-3 text-gray-600">{{ $task->due_date }}</td>
                    <td class="p-3">
                        @php
                            $color = match ($task->urgency) {
                                'high' => 'bg-red-100 text-red-600 border-red-300',
                                'medium' => 'bg-orange-100 text-orange-600 border-orange-300',
                                'low' => 'bg-blue-100 text-blue-600 border-blue-300',
                            };
                        @endphp
                        <span class="px-3 py-1 text-sm font-semibold border rounded-full {{ $color }}">
                            @if ($task->urgency === 'high')
                                🔴 High
                            @elseif($task->urgency === 'medium')
                                🟠 Medium
                            @else
                                🔵 Low
                            @endif
                        </span>
                    </td>
                    <td class="p-3 flex space-x-2">
                        <a href="{{ route('task_update', $task) }}"
                            class="px-3 py-1 text-sm font-semibold bg-blue-500 text-white rounded-md shadow hover:bg-blue-600 transition">
                            ✏️ Update
                        </a>
                        <button wire:click="delete({{ $task->id }})"
                            class="px-3 py-1 text-sm font-semibold bg-red-500 text-white rounded-md shadow hover:bg-red-600 transition">
                            🗑️ Delete
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-4 text-center text-gray-500">No Tasks Created Yet</td>
                </tr>
            @endforelse

            <!-- Create Task Row -->
            <tr class="bg-gray-50">
                <td colspan="5" class="p-4 font-semibold text-gray-700">Create Task</td>
            </tr>
            <tr>
                <td class="p-2">
                    <input type="text" wire:model.defer="title"
                        class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:ring-blue-300">
                    @error('title')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </td>
                <td class="p-2">
                    <textarea wire:model="description" rows="1"
                        class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:ring-blue-300"></textarea>
                    @error('description')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </td>
                <td class="p-2">
                    <input type="date" wire:model="dueDate"
                        class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:ring-blue-300">
                    @error('dueDate')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </td>
                <td class="p-2">
                    <select wire:model="urgency"
                        class="w-full px-3 py-2 border rounded-md focus:outline-none focus:ring focus:ring-blue-300">
                        <option value="">select urgency </option>
                        <option value="low">Low</option>
                        <option value="medium">Medium</option>
                        <option value="high">High</option>
                    </select>
                    @error('urgency')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </td>
                <td class="p-2">
                    <button wire:click="submit"
                        class="px-4 py-2 bg-green-500 text-white rounded-md shadow hover:bg-green-600 transition">
                        ➕ Create
                    </button>
                </td>
            </tr>
        </tbody>
    </table>
    {{ $tasks->links() }}
</div>
