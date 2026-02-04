<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PeminjamanResource\Pages;
use App\Filament\Resources\PeminjamanResource\RelationManagers;
use App\Models\Peminjaman;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PeminjamanResource extends Resource
{
    protected static ?string $model = Peminjaman::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationGroup = 'Transaksi';

    protected static ?string $modelLabel = 'Peminjaman';
    protected static ?string $pluralModelLabel = 'Peminjaman';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Peminjaman')
                    ->schema([
                        Forms\Components\Select::make('peminjam_id')
                            ->relationship('peminjam', 'nama_peminjam')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Forms\Components\DatePicker::make('tanggal_pinjam')
                            ->default(now())
                            ->required(),
                        Forms\Components\Select::make('status_peminjaman')
                            ->options([
                                'dipinjam' => 'Dipinjam',
                                'kembali' => 'Kembali',
                            ])
                            ->default('dipinjam')
                            ->required()
                            ->disabled(fn (string $context): bool => $context === 'edit'),
                    ])->columns(3),

                Forms\Components\Section::make('Detail Barang')
                    ->schema([
                        Forms\Components\Repeater::make('detailPeminjamans')
                            ->relationship()
                            ->schema([
                                Forms\Components\Select::make('barang_id')
                                    ->relationship('barang', 'nama')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                    ->reactive()
                                    ->afterStateUpdated(fn ($state, callable $set) => $set('max_jumlah', \App\Models\Barang::find($state)?->jumlah ?? 0)),
                                Forms\Components\TextInput::make('jumlah')
                                    ->numeric()
                                    ->required()
                                    ->minValue(1)
                                    ->suffix(fn ($get) => "Stok: " . (\App\Models\Barang::find($get('barang_id'))?->jumlah ?? 0))
                                    ->rules([
                                        fn ($get): \Closure => function (string $attribute, $value, \Closure $fail) use ($get) {
                                            $barang = \App\Models\Barang::find($get('barang_id'));
                                            if ($barang && $value > $barang->jumlah) {
                                                $fail("Jumlah melebihi stok yang tersedia ({$barang->jumlah})");
                                            }
                                        },
                                    ]),
                            ])
                            ->columns(2)
                            ->minItems(1)
                            ->required(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('peminjam.nama_peminjam')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tanggal_pinjam')
                    ->date()
                    ->sortable(),
                Tables\Columns\TextColumn::make('tanggal_kembali')
                    ->date()
                    ->sortable()
                    ->placeholder('Belum Kembali'),
                Tables\Columns\TextColumn::make('status_peminjaman')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'dipinjam' => 'warning',
                        'kembali' => 'success',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('detailPeminjamans_count')
                    ->counts('detailPeminjamans')
                    ->label('Jumlah Barang'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status_peminjaman')
                    ->options([
                        'dipinjam' => 'Dipinjam',
                        'kembali' => 'Kembali',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('kembalikan')
                    ->label('Kembalikan')
                    ->icon('heroicon-o-arrow-path')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->status_peminjaman === 'dipinjam')
                    ->action(function ($record) {
                        \DB::transaction(function () use ($record) {
                            $record->update([
                                'status_peminjaman' => 'kembali',
                                'tanggal_kembali' => now(),
                            ]);

                            foreach ($record->detailPeminjamans as $detail) {
                                $detail->barang->increment('jumlah', $detail->jumlah);
                            }
                        });

                        \Filament\Notifications\Notification::make()
                            ->title('Berhasil dikembalikan')
                            ->success()
                            ->send();
                    }),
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
            'index' => Pages\ListPeminjamen::route('/'),
            'create' => Pages\CreatePeminjaman::route('/create'),
            'edit' => Pages\EditPeminjaman::route('/{record}/edit'),
        ];
    }
}
