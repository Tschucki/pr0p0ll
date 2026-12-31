<?php

declare(strict_types=1);

namespace App\Filament\Exports;

use App\Models\Answer;
use App\Models\AnswerTypes\TextAnswer;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class AnswerExporter extends Exporter
{
    protected static ?string $model = Answer::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')
                ->label('ID'),
            ExportColumn::make('poll.id')->label('Poll_ID'),
            ExportColumn::make('question.title')->label('Question_Title'),
            ExportColumn::make('answerable_type')->label('Answer_Type'),
            ExportColumn::make('answerable.answer_value')->label('Answer_Value'),
            self::participatorColumn('id', 'Participator_ID'),
            self::participatorColumn('age', 'Participator_Age'),
            self::participatorColumn('nationality', 'Participator_Nationality'),
            self::participatorColumn('gender', 'Participator_Gender'),
            self::participatorColumn('region', 'Participator_Region'),
        ];
    }

    // Freitexte verraten oft den Autor. Mit Teilnehmerdaten ließen sie sich den übrigen Antworten zuordnen.
    private static function participatorColumn(string $attribute, string $label): ExportColumn
    {
        return ExportColumn::make('anonymousUser.'.$attribute)
            ->label($label)
            ->state(fn (Answer $record): mixed => $record->answerable_type === TextAnswer::class ? null : $record->anonymousUser?->{$attribute});
    }

    public function getFileName(Export $export): string
    {
        return 'poll-answers-export-'.now()->format('Y-m-d_H-i-s').'.csv';
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Dein Export ist abgeschlossen. '.self::formatRows($export->successful_rows).' exportiert.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' '.self::formatRows($failedRowsCount).' nicht exportiert.';
        }

        return $body;
    }

    private static function formatRows(int $count): string
    {
        return Number::format($count, locale: 'de').' '.($count === 1 ? 'Zeile' : 'Zeilen');
    }
}
