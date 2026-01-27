<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ImportSqlDumpCommand extends Command
{
    protected $signature = 'import:sql {path=database/data.sql} {--tables=users,game_histories}';

    protected $description = 'Import INSERT statements from a SQL dump into current MySQL database';

    public function handle(): int
    {
        $path = $this->argument('path');
        $tables = array_filter(array_map('trim', explode(',', (string) $this->option('tables'))));

        if (!File::exists($path)) {
            $this->error('SQL dump not found at: ' . $path);
            return self::FAILURE;
        }

        $content = File::get($path);
        if ($content === false) {
            $this->error('Failed to read dump file: ' . $path);
            return self::FAILURE;
        }

        $lines = preg_split("/\\r?\\n/", $content);
        $buffer = '';
        $imported = 0;
        $skipped = 0;

        foreach ($lines as $line) {
            $trim = ltrim($line);
            if ($trim === '' || str_starts_with($trim, '--')) {
                continue;
            }
            if (str_starts_with($trim, '/*')) {
                continue;
            }
            if (preg_match('/^(LOCK TABLES|UNLOCK TABLES|DROP TABLE|CREATE TABLE|ALTER TABLE|SET )/i', $trim)) {
                continue;
            }
            $buffer .= $line . "\n";
            if (str_ends_with(trim($line), ';')) {
                $stmt = trim($buffer);
                $buffer = '';
                if (!preg_match('/^INSERT\\s+INTO\\s+`?([a-zA-Z0-9_]+)`?/i', $stmt, $m)) {
                    $skipped++;
                    continue;
                }
                $table = strtolower($m[1] ?? '');
                if (!in_array($table, $tables, true)) {
                    $skipped++;
                    continue;
                }
                try {
                    DB::unprepared($stmt);
                    $imported++;
                } catch (\Throwable $e) {
                    $skipped++;
                }
            }
        }

        $this->info("Statements imported: {$imported}, skipped: {$skipped}");
        return self::SUCCESS;
    }
}
