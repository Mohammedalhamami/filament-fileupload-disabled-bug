<x-filament-panels::page>
    <x-filament-forms::form wire:submit="submit">
        {{ $this->form }}
        
        <x-filament::button type="submit" class="mt-4">
            Submit
        </x-filament::button>
    </x-filament-forms::form>
    
    <div class="mt-8 p-4 bg-gray-100 rounded-lg">
        <h3 class="text-lg font-semibold mb-2">Bug Description:</h3>
        <p class="text-sm text-gray-700 mb-2">
            This form demonstrates the FileUpload disabled() bug in Filament 3.x.
        </p>
        <ol class="text-sm text-gray-700 list-decimal list-inside space-y-1">
            <li>Toggle the "Active" checkbox</li>
            <li>Notice that the "Test Text Field" updates correctly</li>
            <li>Notice that the "Image" FileUpload field does NOT update</li>
            <li>This is the bug - FileUpload fields don't re-render when disabled() dependencies change</li>
        </ol>
    </div>
</x-filament-panels::page>
