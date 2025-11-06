<?php

namespace App\Filament\Resources\Books;

use App\Filament\Resources\Books\Pages\ManageBooks;
use App\Models\Book;
use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Support\Enums\Size;
use Filament\Tables\Columns\ImageColumn;
use Filament\Infolists\Components\ImageEntry;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Validation\Rules\Unique;

class BookResource extends Resource
{
    protected static ?string $model = Book::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->minLength(3)
                    ->maxLength(255)
                    ->unique(Book::class, 'title', ignoreRecord: true),
                    
                TextInput::make('author')
                    ->required()
                    ->minLength(2)
                    ->maxLength(255),
                    
                TextInput::make('published_year')
                    ->required()
                    ->numeric()
                    ->minValue(1800)
                    ->maxValue(2025),
                    
                FileUpload::make('cover_image')
                ->directory('book-covers')
                ->disk('public')
                ->label('Cover Image')
                ->visibility('public')
                ->previewable()
                ->openable()
                ->imageEditor()
                ->maxSize(2048)
                ->image(),
                
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title'),
                TextEntry::make('author'),
                TextEntry::make('published_year')
                    ->numeric(),
                    
                TextEntry::make('created_at')
                    ->dateTime(),
                TextEntry::make('updated_at')
                    ->dateTime(),

                ImageEntry::make('cover_image')
                ->disk('public')
                
                        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                    
                TextColumn::make('title')
                    ->searchable(),
                TextColumn::make('author')
                    ->searchable(),
                TextColumn::make('published_year')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                ImageColumn::make('cover_image')
                ->disk('public')
                ->rounded()
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageBooks::route('/'),
        ];
    }
}
