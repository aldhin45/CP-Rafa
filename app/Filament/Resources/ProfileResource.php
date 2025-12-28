<?php

namespace App\Filament\Resources;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Section;

use App\Filament\Resources\ProfileResource\Pages;
use App\Models\Profile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProfileResource extends Resource
{
    protected static ?string $model = Profile::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Data Diri')
                ->schema([
                    TextInput::make('name')
                        ->required()
                        ->label('Nama Lengkap'),
                    
                    FileUpload::make('photo_profile')
                        ->image() // Hanya boleh gambar
                        ->directory('profiles')
                        ->maxSize(5120) // Maks 5MB
                        ->preserveFilenames(false) // Acak nama file
                        ->label('Foto Profil'),

                    Textarea::make('about_me')
                        ->label('Tentang Saya')
                        ->columnSpanFull(),
                ]),

                Section::make('Berkas & CV')
                ->schema([
                    FileUpload::make('cv_file')
                        ->label('Upload CV (PDF)')
                        ->directory('cv')
                        ->acceptedFileTypes(['application/pdf']) // HANYA PDF
                        ->maxSize(5120) // Maks 5MB
                        ->preserveFilenames(false) // Acak nama file
                        ->columnSpanFull(),
                ]),

                Section::make('Kontak & Sosmed')
                ->schema([
                    TextInput::make('email')->email(),
                    TextInput::make('phone')->tel()->label('No HP'),
                    TextInput::make('address')->label('Alamat'),
                    TextInput::make('github_link')->url()->label('Link Github'),
                    TextInput::make('linkedin_link')->url()->label('Link LinkedIn'),
                ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Nama'),
                Tables\Columns\TextColumn::make('email')->label('Email'),
            ])
            ->filters([])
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProfiles::route('/'),
            'create' => Pages\CreateProfile::route('/create'),
            'edit' => Pages\EditProfile::route('/{record}/edit'),
        ];
    }
}