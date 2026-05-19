<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CameraResource\Pages;
use App\Models\Camera;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CameraResource extends Resource
{
    protected static ?string $model = Camera::class;
    protected static ?string $navigationIcon = 'heroicon-o-video-camera';
    protected static ?string $navigationGroup = 'Monitoring';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Dasar')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('location_name')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('address')
                            ->columnSpanFull(),
                        Forms\Components\Select::make('region')
                            ->options([
                                'Jakarta Pusat' => 'Jakarta Pusat',
                                'Jakarta Barat' => 'Jakarta Barat',
                                'Jakarta Timur' => 'Jakarta Timur',
                                'Jakarta Selatan' => 'Jakarta Selatan',
                                'Jakarta Utara' => 'Jakarta Utara',
                            ]),
                        Forms\Components\Select::make('categories')
                            ->multiple()
                            ->relationship('categories', 'name')
                            ->preload(),
                    ])->columns(2),
                
                Forms\Components\Section::make('Konfigurasi Streaming')
                    ->schema([
                        Forms\Components\TextInput::make('rtsp_url')
                            ->url()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('stream_path')
                            ->helperText('Contoh: cctv_thamrin')
                            ->maxLength(255),
                        Forms\Components\FileUpload::make('thumbnail')
                            ->image()
                            ->directory('thumbnails'),
                        Forms\Components\Select::make('status')
                            ->options([
                                'online' => 'Online',
                                'offline' => 'Offline',
                                'maintenance' => 'Maintenance',
                            ])
                            ->default('online')
                            ->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Peta Lokasi')
                    ->schema([
                        Forms\Components\TextInput::make('latitude')
                            ->numeric(),
                        Forms\Components\TextInput::make('longitude')
                            ->numeric(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumbnail')
                    ->defaultImageUrl('https://images.unsplash.com/photo-1449824913935-59a10b8d2000?q=80&w=2070&auto=format&fit=crop'),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('region')
                    ->searchable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'success' => 'online',
                        'danger' => 'offline',
                        'warning' => 'maintenance',
                    ]),
                Tables\Columns\TextColumn::make('viewers_count')
                    ->numeric()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('region')
                    ->options([
                        'Jakarta Pusat' => 'Jakarta Pusat',
                        'Jakarta Barat' => 'Jakarta Barat',
                        'Jakarta Timur' => 'Jakarta Timur',
                        'Jakarta Selatan' => 'Jakarta Selatan',
                        'Jakarta Utara' => 'Jakarta Utara',
                    ]),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'online' => 'Online',
                        'offline' => 'Offline',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCameras::route('/'),
            'create' => Pages\CreateCamera::route('/create'),
            'edit' => Pages\EditCamera::route('/{record}/edit'),
        ];
    }
}
