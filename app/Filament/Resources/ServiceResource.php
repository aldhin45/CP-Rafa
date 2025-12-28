<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Models\Service;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\FileUpload;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group'; 

    protected static ?string $navigationLabel = 'Pengalaman Organisasi';
    protected static ?string $modelLabel = 'Pengalaman Organisasi';
    protected static ?string $pluralModelLabel = 'Pengalaman Organisasi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('organization')
                    ->label('Nama Organisasi / Kepanitiaan')
                    ->placeholder('Contoh: BEM Fakultas Teknik')
                    ->required(),

                TextInput::make('role')
                    ->label('Jabatan')
                    ->placeholder('Contoh: Ketua Divisi Acara')
                    ->required(),

                TextInput::make('duration')
                    ->label('Periode Menjabat')
                    ->placeholder('Contoh: 2022 - 2023')
                    ->required(),

                Textarea::make('description')
                    ->label('Deskripsi Tugas / Pencapaian')
                    ->required()
                    ->columnSpanFull(),

                FileUpload::make('certificate')
                    ->label('Upload Sertifikat (PDF / Gambar)')
                    ->directory('certificates')
                    ->acceptedFileTypes(['application/pdf', 'image/*']) // PDF atau Gambar
                    ->maxSize(5120) // Maks 5MB
                    ->preserveFilenames(false) // Acak nama file (Keamanan)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('organization')
                    ->label('Organisasi')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('role')
                    ->label('Jabatan')
                    ->searchable(),

                TextColumn::make('duration')
                    ->label('Periode'),
            ])
            ->filters([])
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

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }
}