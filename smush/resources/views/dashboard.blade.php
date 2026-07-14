<x-app-layout>
    <x-slot name="header">
        <h2 class="text-center font-semibold text-3xl text-gray-800 dark:text-gray-200 leading-tight">Sleepover Logs</h2>
    </x-slot>

    <div class="py-12"> 
        <div class="w-full px-6 mx-auto sm:px-6 lg:px-8">

            <!-- Add new log -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-4 p-6">
                <h3 class="text-center text-white text-xl mb-4">My Records</h3>
                    <div class="border-t border-gray-600 my-4"></div>

                <div class="flex items-start">

                    <!-- LEFT: FORM -->
                    <div class="w-1/2">
                        <form method="POST" action="/logs">
                            @csrf
                            <label class="block text-sm text-white font-medium mb-1">Client:</label>
                            <input 
                                type="text" 
                                name="client_name" 
                                value="John Miller"
                                class="text-black px-2 py-1 rounded mb-4 w-48"
                                required
                            >

                            <label class="block text-sm text-white font-medium mb-1">Date:</label>
                            <input 
                                type="date" 
                                name="date" 
                                class="text-black px-3 py-1 rounded border border-gray-600 mb-4 w-48"
                                required
                            >

                            <button class="block mt-1 bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded shadow">
                                Record New Day
                            </button>
                        </form>
                    </div>

                    <!-- RIGHT: STATS + VENMO -->
                    <div class="w-1/2 flex justify-center mt-4">
                        <div class="text-white text-left text-lg space-y-2">
                            <h3>Total Days Worked: {{ $totalDays }}</h3>
                            <h3>Total Earned: ${{ $totalEarned }}</h3>
                            <h3>Total Paid: ${{ $totalPaid }}</h3>
                            <div class="border-t border-gray-600 my-4"></div>
                            <h3 class="font-bold text-xl">Remaining Balance: <span class="underline">${{ $remainingBalance }}</span></h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Record Payment -->
            <div class="bg-white text-white dark:bg-gray-800 p-6 rounded-lg shadow mt-4">

                <h2 class="text-lg font-semibold mb-4">Record a Payment</h2>

                <form method="POST" action="/payments" class="flex gap-4 items-end">
                    @csrf

                    <div>
                        <label class="text-sm">Amount</label>
                        <input type="number" name="amount" class="text-black px-2 py-1 rounded" placeholder="Enter Amount">
                    </div>

                    <div>
                        <label class="text-sm">Date</label>
                        <input type="date" name="date_paid" class="text-black px-2 py-1 rounded">
                    </div>

                    <button class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded">
                        Add Payment
                    </button>
                </form>
            </div>

            <!-- Table -->
             <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mt-4">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="GET" class="mb-4">
                        <select name="user_id" onchange="this.form.submit()" class="text-black px-8 py-2 rounded">
                            <option value="">All Users</option>
                            @foreach ($users as $u)
                                <option value="{{ $u->id }}" {{ $filterUserId == $u->id ? 'selected' : '' }}>
                                    {{ $u->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                    
                    <table class="w-full border">
                        <thead>
                            <tr>
                                <th class="border p-2 w-48">Name</th>
                                <th class="border p-2 w-48">Client</th>
                                <th class="border p-2 w-48">Date</th>
                                <th class="border p-2 w-48">Status</th>
                                <th class="border p-2 w-48">Amount Earned</th>
                                <th class="border p-2 w-48">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($logs as $log)
                            <tr>
                                <td class="border p-2 text-center min-w-[200px]">{{ $log->user->name ?? 'You' }}</td>

                                <td class="border p-2 text-center">
                                    {{ $log->client_name }}
                                </td>

                                <td class="border p-2 text-center">
                                    {{ $log->date }}
                                </td>

                                <td class="border p-2 text-center">
                                    {{ $log->paid ? 'Paid' : 'Unpaid' }}
                                </td>

                                <td class="border p-2 text-center">
                                    ${{ $log->amount_earned }}
                                </td>

                                <td class="border p-2 text-center min-w-[200px]">
                                    <div class="flex justify-center gap-3">
                                        <!-- EDIT BUTTON -->
                                        <button 
                                            type="button"
                                            onclick="toggleEdit('{{ $log->id }}')"
                                            class="bg-gray-900 hover:bg-gray-700 text-white px-2 py-1 rounded">
                                            Edit
                                        </button>

                                        <!-- DELETE -->
                                        <form method="POST" action="/logs/{{ $log->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="bg-red-900 hover:bg-red-800 text-white px-2 py-1 rounded">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- Hidden Edit Row -->
                            <tr id="edit-{{ $log->id }}" class="hidden">
                                <td colspan="4" class="p-4 bg-gray-700">
                                    <form method="POST" action="/logs/{{ $log->id }}">
                                        @csrf
                                        @method('PUT')

                                        <input 
                                            type="text" 
                                            name="client_name" 
                                            value="{{ $log->client_name }}"
                                            class="text-black px-2 py-1 rounded"
                                        >

                                        <input 
                                            type="date" 
                                            name="date" 
                                            value="{{ $log->date }}"
                                            class="text-black px-2 py-1 rounded"
                                        >

                                        <button class="bg-green-500 text-white px-3 py-1 rounded ml-2">
                                            Save
                                        </button>

                                        <button 
                                            type="button"
                                            onclick="toggleEdit('{{ $log->id }}')"
                                            class="bg-gray-500 text-white px-3 py-1 rounded ml-2">
                                            Cancel
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center p-4">
                                    No logs yet
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script>
    function toggleEdit(id) {
        const row = document.getElementById('edit-' + id);

        if (!row) {
            console.error('Row not found for id:', id);
            return;
        }

        if (row.style.display === "none") {
            row.style.display = "table-row";
        } else {
            row.style.display = "none";
        }
    }
    </script>
</x-app-layout>

