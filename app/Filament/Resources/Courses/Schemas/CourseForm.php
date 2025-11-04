<?php

namespace App\Filament\Resources\Courses\Schemas;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CourseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                TextInput::make('code')
                    ->required(),
                TextInput::make('credit')
                    ->required()
                    ->numeric()
                    ->default(3),
                Select::make('students')
                ->multiple()
                ->relationship('students', 'name') // 'name' is the column in the courses table
                ->preload()
                ->searchable(),
               Select::make('teacher_id')
                ->label('Teacher')
                ->relationship('teachers', 'name')
                ->searchable()
                ->required(),
            ]);
    }
}
