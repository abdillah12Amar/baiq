<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class ImportCsvCommand extends Command
{
    protected $signature = 'import:csv {--dir=storage/app/import} {--users=users.csv} {--games=game_histories.csv} {--preserve-ids=false}';

    protected $description = 'Import data from CSV files into MySQL';

    public function handle(): int
    {
        $dir = $this->option('dir');
        $usersFile = rtrim($dir, '/\\') . DIRECTORY_SEPARATOR . $this->option('users');
        $gamesFile = rtrim($dir, '/\\') . DIRECTORY_SEPARATOR . $this->option('games');
        $preserveIds = filter_var($this->option('preserve-ids'), FILTER_VALIDATE_BOOLEAN);

        if (!File::exists($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $importedUsers = 0;
        $skippedUsers = 0;
        if (File::exists($usersFile)) {
            [$importedUsers, $skippedUsers] = $this->importUsers($usersFile, $preserveIds);
            $this->info("Users imported: {$importedUsers}, skipped: {$skippedUsers}");
        } else {
            $this->warn("Users CSV not found at: {$usersFile}");
        }

        $importedGames = 0;
        $skippedGames = 0;
        if (File::exists($gamesFile)) {
            [$importedGames, $skippedGames] = $this->importGameHistories($gamesFile, $preserveIds);
            $this->info("Game histories imported: {$importedGames}, skipped: {$skippedGames}");
        } else {
            $this->warn("Game histories CSV not found at: {$gamesFile}");
        }

        return self::SUCCESS;
    }

    protected function importUsers(string $path, bool $preserveIds): array
    {
        $h = fopen($path, 'r');
        if ($h === false) {
            $this->error("Failed to open {$path}");
            return [0, 0];
        }
        $headers = fgetcsv($h);
        if (!$headers) {
            fclose($h);
            return [0, 0];
        }
        $headers = array_map(fn($c) => trim((string) $c), $headers);
        $imported = 0;
        $skipped = 0;
        while (($row = fgetcsv($h)) !== false) {
            $data = [];
            foreach ($headers as $i => $col) {
                $data[$col] = $row[$i] ?? null;
            }
            if (!isset($data['email'])) {
                $skipped++;
                continue;
            }
            $exists = DB::table('users')->where('email', $data['email'])->exists();
            if ($exists) {
                $skipped++;
                continue;
            }
            $insert = [];
            foreach (['name','email','password','xp','email_verified_at','remember_token','created_at','updated_at'] as $col) {
                if (array_key_exists($col, $data)) {
                    $insert[$col] = $data[$col];
                }
            }
            if ($preserveIds && isset($data['id'])) {
                $insert['id'] = (int) $data['id'];
            }
            try {
                DB::table('users')->insert($insert);
                $imported++;
            } catch (\Throwable $e) {
                $skipped++;
            }
        }
        fclose($h);
        return [$imported, $skipped];
    }

    protected function importGameHistories(string $path, bool $preserveIds): array
    {
        $h = fopen($path, 'r');
        if ($h === false) {
            $this->error("Failed to open {$path}");
            return [0, 0];
        }
        $headers = fgetcsv($h);
        if (!$headers) {
            fclose($h);
            return [0, 0];
        }
        $headers = array_map(fn($c) => trim((string) $c), $headers);
        $imported = 0;
        $skipped = 0;
        while (($row = fgetcsv($h)) !== false) {
            $data = [];
            foreach ($headers as $i => $col) {
                $data[$col] = $row[$i] ?? null;
            }
            if (!isset($data['user_id'])) {
                $skipped++;
                continue;
            }
            $userExists = DB::table('users')->where('id', $data['user_id'])->exists();
            if (!$userExists) {
                $skipped++;
                continue;
            }
            $insert = [];
            foreach (['user_id','game_type','xp_earned','created_at','updated_at'] as $col) {
                if (array_key_exists($col, $data)) {
                    $insert[$col] = $data[$col];
                }
            }
            if ($preserveIds && isset($data['id'])) {
                $insert['id'] = (int) $data['id'];
            }
            try {
                DB::table('game_histories')->insert($insert);
                $imported++;
            } catch (\Throwable $e) {
                $skipped++;
            }
        }
        fclose($h);
        return [$imported, $skipped];
    }
}
