<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ImportSqliteCommand extends Command
{
    protected $signature = 'import:sqlite {--tables=users,game_histories} {--preserve-ids=false} {--path=}';

    protected $description = 'Import data from SQLite into MySQL';

    public function handle(): int
    {
        $optPath = $this->option('path');
        $sqlitePath = is_string($optPath) && strlen($optPath) ? $optPath : database_path('database.sqlite');
        $preserveIds = filter_var($this->option('preserve-ids'), FILTER_VALIDATE_BOOLEAN);
        $tables = array_filter(array_map('trim', explode(',', (string) $this->option('tables'))));

        if (!is_string($sqlitePath) || !File::exists($sqlitePath)) {
            $this->error('SQLite database file not found at: ' . (string) $sqlitePath);
            return self::FAILURE;
        }

        Config::set('database.connections.sqlite.database', $sqlitePath);
        $this->info('Source SQLite: ' . $sqlitePath);
        foreach ($tables as $table) {
            if ($table === 'users') {
                [$imp, $skip] = $this->importUsers($preserveIds);
                $this->info("Users imported: {$imp}, skipped: {$skip}");
            } elseif ($table === 'game_histories') {
                [$imp, $skip] = $this->importGameHistories($preserveIds);
                $this->info("Game histories imported: {$imp}, skipped: {$skip}");
            } else {
                $this->warn("Skipping unsupported table: {$table}");
            }
        }

        return self::SUCCESS;
    }

    protected function importUsers(bool $preserveIds): array
    {
        $imported = 0;
        $skipped = 0;
        DB::connection('sqlite')->table('users')->orderBy('id')->chunk(500, function ($rows) use (&$imported, &$skipped, $preserveIds) {
            foreach ($rows as $row) {
                $exists = DB::table('users')->where('email', $row->email)->exists();
                if ($exists) {
                    $skipped++;
                    continue;
                }
                $insert = [
                    'name' => $row->name ?? null,
                    'email' => $row->email ?? null,
                    'password' => $row->password ?? null,
                    'xp' => $row->xp ?? 0,
                    'email_verified_at' => $row->email_verified_at ?? null,
                    'remember_token' => $row->remember_token ?? null,
                    'created_at' => $row->created_at ?? null,
                    'updated_at' => $row->updated_at ?? null,
                ];
                if ($preserveIds && isset($row->id)) {
                    $insert['id'] = (int) $row->id;
                }
                try {
                    DB::table('users')->insert($insert);
                    $imported++;
                } catch (\Throwable $e) {
                    $skipped++;
                }
            }
        });
        return [$imported, $skipped];
    }

    protected function importGameHistories(bool $preserveIds): array
    {
        $imported = 0;
        $skipped = 0;
        DB::connection('sqlite')->table('game_histories')->orderBy('id')->chunk(500, function ($rows) use (&$imported, &$skipped, $preserveIds) {
            foreach ($rows as $row) {
                if (!isset($row->user_id)) {
                    $skipped++;
                    continue;
                }
                $userExists = DB::table('users')->where('id', $row->user_id)->exists();
                if (!$userExists) {
                    $skipped++;
                    continue;
                }
                $insert = [
                    'user_id' => $row->user_id,
                    'game_type' => $row->game_type ?? null,
                    'xp_earned' => $row->xp_earned ?? null,
                    'created_at' => $row->created_at ?? null,
                    'updated_at' => $row->updated_at ?? null,
                ];
                if ($preserveIds && isset($row->id)) {
                    $insert['id'] = (int) $row->id;
                }
                try {
                    DB::table('game_histories')->insert($insert);
                    $imported++;
                } catch (\Throwable $e) {
                    $skipped++;
                }
            }
        });
        return [$imported, $skipped];
    }
}
