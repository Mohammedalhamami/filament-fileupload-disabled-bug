<?php

namespace App\Filament\Pages;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Pages\Page;

class TestForm extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    
    protected static string $view = 'filament.pages.test-form';
    
    protected static ?string $title = 'FileUpload Disabled Bug Test';
    
    public ?array $data = [];
    
    public function mount(): void
    {
        $this->form->fill();
    }
    
    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Checkbox::make('is_active')
                    ->label('Active')
                    ->default(true),
                
                Forms\Components\FileUpload::make('image')
                    ->disabled(fn($get) => !$get('is_active'))
                    ->label('Image')
                    ->helperText('This field should become enabled/disabled when the checkbox changes'),
                
                Forms\Components\TextInput::make('test_field')
                    ->disabled(fn($get) => !$get('is_active'))
                    ->label('Test Text Field')
                    ->helperText('This field works correctly for comparison'),
            ])
            ->statePath('data');
    }
    
    public function submit(): void
    {
        $data = $this->form->getState();
        
        // Just for testing - you can add a notification here
    }
}
