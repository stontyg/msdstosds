<div>
    @if($submitted)
        <div class="text-center py-6">
            <div class="w-16 h-16 bg-amber-50 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Signups Are Currently Paused</h3>
            <p class="text-sm text-gray-500 mb-4">We're finalizing our conversion engine. Your email has been saved — you'll be among the first to get access when we launch.</p>
            <div class="inline-flex items-center px-4 py-2 bg-green-50 text-green-700 rounded-lg text-sm font-medium">
                ✓ You're on the waitlist!
            </div>
        </div>
    @else
        <form wire:submit="submit" class="space-y-5">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" wire:model="name" id="name" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm" placeholder="Jane Smith">
                @error('name') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Work Email</label>
                <input type="email" wire:model="email" id="email" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm" placeholder="jane@company.com">
                @error('email') <span class="text-xs text-red-500 mt-1">{{ $message }}</span> @enderror
            </div>
            <div>
                <label for="company" class="block text-sm font-medium text-gray-700 mb-1">Company <span class="text-gray-400">(optional)</span></label>
                <input type="text" wire:model="company" id="company" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition text-sm" placeholder="Acme Chemicals">
            </div>
            <button type="submit" class="w-full py-3 bg-blue-700 text-white font-semibold rounded-xl hover:bg-blue-800 transition" wire:loading.attr="disabled">
                <span wire:loading.remove>Create Account</span>
                <span wire:loading>Processing...</span>
            </button>
        </form>
    @endif
</div>
