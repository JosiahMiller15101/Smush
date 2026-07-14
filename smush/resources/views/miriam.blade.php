<x-app-layout>
    <x-slot name="header">
        <h2 class="text-center font-semibold text-3xl text-gray-800 dark:text-gray-200 leading-tight">Miriam's Page</h2>
    </x-slot>

        <div class="py-12"> 
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Add new log -->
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
        </div>
    </div>
</x-app-layout>