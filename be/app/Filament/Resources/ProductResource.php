<?php

namespace App\Filament\Resources;

use App\Models\Product;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\BulkActionGroup;
use Filament\Tables\Actions\DeleteBulkAction;
use App\Filament\Resources\ProductResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Filament\Resources\ProductResource\Pages\EditProduct;
use App\Filament\Resources\ProductResource\Pages\ViewProduct;
use App\Filament\Resources\ProductResource\Pages\ListProducts;
use App\Filament\Resources\ProductResource\Pages\CreateProduct;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()->schema([
                    FileUpload::make('image')
                        ->label('Image')
                        ->image()
                        ->maxSize(2048)
                        ->required()
                        ->directory('products')
                        ->columnSpanFull(),
                    TextInput::make('title')
                        ->label('Name')
                        ->required()
                        ->columnSpanFull(),
                    Grid::make('3')->schema([
                        Select::make('category_id')
                            ->label('Category')
                            ->searchable()
                            ->required()
                            ->preload()
                            ->live()
                            ->relationship('category', 'name'),
                        TextInput::make('price')
                            ->label('Price')
                            ->prefix('IDR')
                            ->inputMode('decimal')
                            ->formatStateUsing(fn($state) => idr($state)) // <-- Helper kamu
                            ->extraAttributes([
                                'x-data' => '{}',
                                'x-init' => <<<JS
                                \$el.addEventListener('keyup', function(e) {
                                    let value = e.target.value.replace(/[^\\d]/g, '')
                                    value = new Intl.NumberFormat('id-ID').format(value)
                                    e.target.value = value
                                })
                            JS,
                            ])
                            ->dehydrateStateUsing(fn($state) => (int) preg_replace('/[^\d]/', '', $state))
                            ->required(),
                        TextInput::make('weight')
                            ->label('Weight')
                            ->inputMode('decimal')
                            ->numeric()
                            ->placeholder('Weight')
                            ->required(),
                    ]),
                    RichEditor::make('description')
                        ->label('Product Description')
                        ->placeholder('Product Description')
                        ->required(),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->circular(),
                TextColumn::make('title')->searchable(),
                TextColumn::make('category.name')->searchable(),
                TextColumn::make('price')->numeric(decimalPlaces: 0)->money('IDR', locale: 'id'),
                TextColumn::make('description')->html()->limit(50)
            ])
            ->filters([
                //
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),

            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
            'view' => ViewProduct::route('/{record}'),
        ];
    }
}
