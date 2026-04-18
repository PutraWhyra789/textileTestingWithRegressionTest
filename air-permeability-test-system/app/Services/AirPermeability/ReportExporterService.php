<?php

namespace App\Services\AirPermeability;

use App\Models\ExportHistoryItem;
use App\Models\ExportReport;
use App\Models\TestHistory;
use App\Models\TestSession;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReportExporterService
{
    public function export(TestSession $session, array $payload): ExportReport
    {
        return DB::transaction(function () use ($session, $payload): ExportReport {
            $histories = TestHistory::query()
                ->with(['result.parameter', 'result.classification', 'evaluation'])
                ->where('session_id', $session->session_id)
                ->where('is_deleted', false)
                ->orderBy('sequence_no')
                ->get();

            if ($histories->isEmpty()) {
                throw ValidationException::withMessages([
                    'history' => 'No history records exist for this session.',
                ]);
            }

            $content = $payload['export_format'] === 'csv'
                ? $this->buildCsvContent($histories)
                : $this->buildTxtContent($histories);

            $report = ExportReport::query()->create([
                'session_id' => $session->session_id,
                'exported_by' => $payload['exported_by'],
                'export_format' => $payload['export_format'],
                'export_method' => $payload['export_method'],
                'record_count' => $histories->count(),
                'file_content' => $content,
                'generated_at' => now(),
            ]);

            $histories->each(function (TestHistory $history) use ($report): void {
                ExportHistoryItem::query()->create([
                    'export_id' => $report->export_id,
                    'history_id' => $history->history_id,
                ]);
            });

            return $report;
        });
    }

    private function buildCsvContent(Collection $histories): string
    {
        $rows = ['sequence_no,sample_name,ap_value_mms,classification,pressure_pa,pass_fail_status'];

        foreach ($histories as $history) {
            $rows[] = implode(',', [
                $history->sequence_no,
                $this->escapeForCsv((string) $history->result?->parameter?->sample_name),
                $history->result?->ap_value_mms,
                $history->result?->classification?->label?->value,
                $history->result?->parameter?->pressure_pa,
                $history->evaluation?->status?->value,
            ]);
        }

        return implode(PHP_EOL, $rows);
    }

    private function buildTxtContent(Collection $histories): string
    {
        $lines = [];

        foreach ($histories as $history) {
            $lines[] = sprintf(
                '#%d | %s | AP=%s mm/s | class=%s | pressure=%s Pa | status=%s',
                $history->sequence_no,
                (string) $history->result?->parameter?->sample_name,
                (string) $history->result?->ap_value_mms,
                (string) $history->result?->classification?->label?->value,
                (string) $history->result?->parameter?->pressure_pa,
                (string) $history->evaluation?->status?->value,
            );
        }

        return implode(PHP_EOL, $lines);
    }

    private function escapeForCsv(string $value): string
    {
        return '"'.str_replace('"', '""', $value).'"';
    }
}
