<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AlumniResource\Pages;
use App\Filament\Resources\AlumniResource\RelationManagers;
use App\Models\Alumni;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AlumniResource extends Resource
{
    protected static ?string $model = Alumni::class;

    protected static ?string $navigationLabel = 'Alumni';

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Master Data';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Pribadi')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Lengkap')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('nisn')
                            ->unique()
                            ->label('NISN')
                            ->numeric()
                            ->required()
                            ->maxLength(255),
                        Forms\Components\DatePicker::make('birth')
                            ->label('Tanggal Lahir')
                            ->required(),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->label('Email')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('phone')
                            ->label('Nomor Telepon')
                            ->tel()
                            ->maxLength(255),
                        Forms\Components\TextArea::make('address')
                            ->label('Alamat')
                            ->required()
                            ->columnSpanFull()
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Akademik')
                    ->schema([
                        Forms\Components\Select::make('major')
                            ->label('Jurusan')
                            ->placeholder('Pilih Jurusan')
                            ->options(
                                collect([
                                    'IPA' => 'IPA',
                                    'IPS' => 'IPS',
                                    'Bahasa Indonesia' => 'Bahasa Indonesia',
                                ])
                            )
                            ->native(false)
                            ->required(),
                        Forms\Components\Select::make('graduation_year')
                            ->label('Tahun Kelulusan')
                            ->placeholder('Pilih Tahun Lulus')
                            ->options(
                                collect(range(date('Y'), 1990))->mapWithKeys(fn($year) => [$year => $year])
                            )
                            ->searchable()
                            ->required(),
                    ])
                    ->columns(2),
                // Forms\Components\Toggle::make('is_registered')
                //     ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nisn')
                    ->label('NISN')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Lengkap')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('birth')
                    ->label('Tanggal Lahir')
                    ->date(),
                Tables\Columns\TextColumn::make('address')
                    ->label('Alamat')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('graduation_year')
                    ->label('Tahun Kelulusan')
                    ->sortable(),
                Tables\Columns\TextColumn::make('major')
                    ->label('Jurusan')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Nomor Telepon')
                    ->searchable(),
                Tables\Columns\IconColumn::make('is_registered')
                    ->boolean()
                    ->toggleable(isToggledHiddenByDefault: true),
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
                SelectFilter::make('major')
                    ->label('Filter by Jurusan')
                    ->options(
                        collect([
                            'IPA' => 'IPA',
                            'IPS' => 'IPS',
                            'Bahasa Indonesia' => 'Bahasa Indonesia',
                        ])
                    )
                    ->searchable(),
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
            'index' => Pages\ListAlumni::route('/'),
            'create' => Pages\CreateAlumni::route('/create'),
            'edit' => Pages\EditAlumni::route('/{record}/edit'),
        ];
    }
}
