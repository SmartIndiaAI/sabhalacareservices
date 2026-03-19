<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('vendor_id')
                    ->label('Assigned Vendor')
                    ->relationship('vendor', 'name', fn (Builder $query) => $query->where('role', 'vendor'))
                    ->searchable()
                    ->preload(),
                Forms\Components\Placeholder::make('user_info_display')
                    ->label('Customer Information')
                    ->content(function ($record) {
                        if (!$record) return '-';
                        $info = is_string($record->user_info) ? json_decode($record->user_info, true) : $record->user_info;
                        if (!$info) return 'No information';
                        
                        $html = '<ul class="list-disc pl-4 space-y-1 text-sm text-gray-700">';
                        foreach ($info as $key => $value) {
                            if (!is_string($value)) {
                                $value = json_encode($value);
                            }
                            // skip token
                            if ($key === '_token') continue;
                            $html .= '<li><strong>' . ucfirst(str_replace('_', ' ', $key)) . ':</strong> ' . htmlspecialchars($value) . '</li>';
                        }
                        $html .= '</ul>';
                        
                        return new \Illuminate\Support\HtmlString($html);
                    })
                    ->columnSpanFull(),
                Forms\Components\Placeholder::make('items_display')
                    ->label('Order Items')
                    ->content(function ($record) {
                        if (!$record) return '-';
                        $items = is_string($record->items) ? json_decode($record->items, true) : $record->items;
                        if (!$items) return 'No items';
                        
                        $html = '<div class="space-y-4 mt-2">';
                        foreach ($items as $item) {
                            $pkg = str_replace('_', ' ', ucfirst($item['package'] ?? 'N/A'));
                            $price = number_format($item['price'] ?? 0, 2);
                            $name = htmlspecialchars($item['name'] ?? 'Unknown');
                            $qty = $item['quantity'] ?? 1;
                            
                            $html .= '<div class="p-4 bg-white rounded-lg border border-gray-200 shadow-sm">';
                            $html .= '<p class="font-bold text-gray-900 text-base">' . $name . '</p>';
                            $html .= '<p class="text-sm text-gray-600 mt-1">Quantity: <span class="font-semibold">' . $qty . '</span> | Package: <span class="font-semibold">' . $pkg . '</span> | Price: <span class="font-semibold">₹' . $price . '</span></p>';
                            $html .= '</div>';
                        }
                        $html .= '</div>';
                        
                        return new \Illuminate\Support\HtmlString($html);
                    })
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('total')
                    ->required(),
                Forms\Components\Select::make('payment_status')
                    ->options([
                        'pending' => 'Pending',
                        'success' => 'Success',
                        'failed' => 'Failed',
                        'cod' => 'COD',
                    ])
                    ->required()
                    ->default('pending'),
                Forms\Components\Select::make('status')
                    ->label('Order Status')
                    ->options([
                        'pending' => 'Pending',
                        'shipping' => 'Shipping',
                        'out for delivery' => 'Out for Delivery',
                        'delivered' => 'Delivered',
                    ])
                    ->required()
                    ->default('pending'),
                Forms\Components\Select::make('payment_method')
                    ->options([
                        'razorpay' => 'Razorpay',
                        'cod' => 'Cash on Delivery',
                    ])
                    ->required()
                    ->default('razorpay'),
                Forms\Components\TextInput::make('razorpay_order_id')
                    ->maxLength(255)
                    ->default(null),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('Order ID')
                    ->searchable()
                    ->sortable()
                    ->formatStateUsing(fn ($state) => '#' . str_pad((string)$state, 6, '0', STR_PAD_LEFT)),
                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Customer Name')
                    ->getStateUsing(function (Order $record) {
                        $info = is_string($record->user_info) ? json_decode($record->user_info, true) : $record->user_info;
                        return $info['first_name'] ?? ($info['name'] ?? 'Unknown');
                    }),
                Tables\Columns\TextColumn::make('vendor.name')
                    ->label('Vendor')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('total')
                    ->prefix('₹')
                    ->sortable(),
                Tables\Columns\TextColumn::make('payment_method')
                    ->badge()
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('payment_status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => strtoupper($state))
                    ->color(fn (string $state): string => match ($state) {
                        'success' => 'success',
                        'pending' => 'warning',
                        'failed' => 'danger',
                        'cod' => 'info',
                        default => 'gray',
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Order Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'shipping' => 'info',
                        'out for delivery' => 'primary',
                        'delivered' => 'success',
                        default => 'gray',
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('razorpay_order_id')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
