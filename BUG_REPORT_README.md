# Filament 3.x FileUpload Disabled Bug Reproduction

This repository demonstrates a bug in Filament 3.x where `FileUpload` fields with `disabled()` closures don't properly re-render when their dependencies change.

## Bug Description

When using a `FileUpload` field with a `disabled()` closure that depends on another field (like `is_active`), the field doesn't re-render when the dependent field changes.

## Steps to Reproduce

1. **Install and Setup**
   ```bash
   composer install
   npm install
   cp .env.example .env
   php artisan key:generate
   php artisan migrate
   npm run dev
   php artisan serve
   ```

2. **Access the Test Form**
   - Navigate to `/admin/test-form` (or whatever your admin URL is)
   - You'll see a form with a checkbox and a FileUpload field

3. **Reproduce the Bug**
   - Toggle the "Active" checkbox
   - Notice that the "Test Text Field" updates correctly (becomes enabled/disabled)
   - Notice that the "Image" FileUpload field does NOT update (remains in previous state)
   - This demonstrates the bug

## Expected Behavior

The FileUpload field should become enabled/disabled and re-render when the checkbox changes, just like the TextInput field does.

## Actual Behavior

The FileUpload field doesn't re-render, maintaining its previous state even when the `disabled()` condition changes.

## Code Example

The bug is demonstrated in `app/Filament/Pages/TestForm.php`:

```php
Forms\Components\Checkbox::make('is_active')
    ->label('Active')
    ->default(true),

Forms\Components\FileUpload::make('image')
    ->disabled(fn($get) => !$get('is_active'))  // This doesn't work properly
    ->label('Image'),

Forms\Components\TextInput::make('test_field')
    ->disabled(fn($get) => !$get('is_active'))  // This works correctly
    ->label('Test Text Field'),
```

## Environment

- **Filament Version**: 3.3.36
- **Laravel Version**: 12.x
- **PHP Version**: 8.3.x
- **Node.js Version**: 18.x (Note: Vite 7.x requires Node.js 20.6.0+ for full functionality)

## Additional Notes

- This affects the user experience as users expect the form to be reactive to their input changes
- The bug specifically affects `FileUpload` components, not other form components
- Text inputs, checkboxes, and other components work correctly with `disabled()` closures
- This appears to be a Filament-specific issue, not a general Laravel or Livewire issue

## Files to Review

- `app/Filament/Pages/TestForm.php` - The test form demonstrating the bug
- `resources/views/filament/pages/test-form.blade.php` - The view file
- `composer.json` - Dependencies and versions
- `package.json` - Frontend dependencies

## Testing the Bug

1. Start with the checkbox checked (enabled)
2. The FileUpload field should be enabled
3. Uncheck the checkbox
4. The FileUpload field should become disabled but doesn't
5. Re-check the checkbox
6. The FileUpload field should become enabled but doesn't
7. Compare with the TextInput field which works correctly

This reproduction clearly demonstrates the issue and provides a minimal test case for the Filament development team to investigate and fix.
