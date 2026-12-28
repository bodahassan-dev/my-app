<?php



namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\FileUpload;
class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('slug')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('brand')
                    ->required()
                    ->default('Boda'),
                TextInput::make('price')
                    ->required()
                    ->numeric()
                    ->prefix('$'),
                    TextInput::make('stock')
                    ->required()
                    ->numeric()
                    ->default(10),
              FileUpload::make('image')
                    ->image()
                    ->disk('public')
                    ->directory('products')
                    ->required(),
            ]);
    }
}