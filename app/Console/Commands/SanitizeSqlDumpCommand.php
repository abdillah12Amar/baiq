<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class SanitizeSqlDumpCommand extends Command
{
    protected $signature = 'dump:sanitize {input=database/data.sql} {output=database/data_sanitized.sql} {--tables=users,game_histories,sessions}';

    protected $description = 'Sanitize a SQL dump for phpMyAdmin by removing unsupported statements and fixing collations';

    public function handle(): int
    {
        $input = $this->argument('input');
        $output = $this->argument('output');
        $allowedTables = array_filter(array_map('trim', explode(',', (string) $this->option('tables'))));

        if (!File::exists($input)) {
            $this->error('Input dump not found at: ' . $input);
            return self::FAILURE;
        }

        $content = File::get($input);
        if ($content === false) {
            $this->error('Failed to read input: ' . $input);
            return self::FAILURE;
        }

        $lines = preg_split("/\\r?\\n/", $content);
        $buffer = '';
        $out = '';
        foreach ($lines as $line) {
            $trim = ltrim($line);
            if ($trim === '' || str_starts_with($trim, '--') || str_starts_with($trim, '/*')) {
                continue;
            }
            if (preg_match('/^(LOCK TABLES|UNLOCK TABLES|DROP TABLE|CREATE TABLE|ALTER TABLE|SET )/i', $trim)) {
                continue;
            }
            $line = str_replace('COLLATE=utf8mb4_0900_ai_ci', 'COLLATE=utf8mb4_unicode_ci', $line);
            $line = str_replace("COLLATE 'utf8mb4_0900_ai_ci'", "COLLATE 'utf8mb4_unicode_ci'", $line);
            $buffer .= $line . "\n";
            if (str_ends_with(trim($line), ';')) {
                $stmt = trim($buffer);
                $buffer = '';
                if (preg_match('/^INSERT\\s+INTO\\s+`?([a-zA-Z0-9_]+)`?/i', $stmt, $m)) {
                    $table = strtolower($m[1] ?? '');
                    if (!in_array($table, $allowedTables, true)) {
                        continue;
                    }
                    $out .= $stmt . "\n";
                }
            }
        }

        File::put($output, $out);
        $this->info('Sanitized dump written to: ' . $output);
        return self::SUCCESS;
    }
}
