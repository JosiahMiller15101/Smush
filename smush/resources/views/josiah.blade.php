<x-app-layout>
    <x-slot name="header">
        <h2 class="text-center font-semibold text-3xl text-gray-800 dark:text-gray-200 leading-tight">Josiah's Page</h2>
    </x-slot>

    <div class="py-12"> 
        <div class="w-full px-6 mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-4 p-6">
                <!-- RIGHT: STATS + VENMO -->
                <div class="flex justify-center">
                    <div class="text-white text-left text-xl text-center space-y-2">
                        <h3>Total Days Worked: {{ $totalDays }}</h3>
                        <h3>Total Earned: ${{ $totalEarned }}</h3>
                        <h3>Total Paid: ${{ $totalPaid }}</h3>
                        <div class="border-t border-gray-600 my-4"></div>
                        <h3 class="font-bold text-xl">Remaining Balance: <span class="underline">${{ $remainingBalance }}</span></h3>

                        <div class="mt-2">
                            <a 
                                href="https://venmo.com/Josiah-Miller-34?txn=pay&amount={{ $remainingBalance }}"
                                target="_blank"
                                class="inline-block font-bold mt-4 bg-blue-500 hover:bg-blue-400 text-white px-4 py-2 rounded">
                                Pay with Venmo
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-4 p-6">
                <div class="text-white text-left text-center space-y-6 w-full">
                    <h3 class="text-center text-white text-xl mb-4">Payment Records</h3>
                        <div class="border-t border-gray-600 my-4"></div>
                    <table class="w-full border border-gray-600 mt-4">
                        <thead>
                            <tr>
                                <th class="border p-2 w-48">Client Name</th>
                                <th class="border p-2 w-48">Payment Date</th>
                                <th class="border p-2 w-48">Amount Paid</th>
                                <th class="border p-2 w-48">Remaining Balance Owed</th>
                            </tr>
                        </thead>
                            <tbody>
                                @php $balance = 0; @endphp

                                @foreach ($records as $record)
                                    @php
                                        if ($record['type'] === 'payments') {
                                            $balance += $record['amount']; // money earned
                                        } else {
                                            $balance -= $record['amount']; // payment made
                                        }
                                    @endphp

                                    <tr>
                                        <td class="border p-2 text-center">
                                            Josiah Miller
                                        </td>

                                        <td class="border p-2 text-center">
                                            {{ $record['date'] }}
                                        </td>

                                        <td class="border p-2 text-center">
                                            @if ($record['type'] === 'payments')
                                                <span class="text-green-400">+${{ $record['amount'] }}</span>
                                            @else
                                                <span class="text-red-400">-${{ $record['amount'] }}</span>
                                            @endif
                                        </td>

                                        <td class="border p-2 text-center font-bold">
                                            ${{ $balance }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                    </table>
                </div>    
            </div>
        </div>
    </div>
</x-app-layout>

