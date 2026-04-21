<?php

use Illuminate\Database\Capsule\Manager as Capsule;
use Illuminate\Database\Schema\Blueprint;

class Migration
{
    protected static $migrationsPath = __DIR__ . '/migrations';

    public static function run()
    {
        self::createMigrationsTable();
        
        $files = glob(self::$migrationsPath . '/*.php');
        sort($files);

        foreach ($files as $file) {
            $migration = basename($file, '.php');
            
            if (self::hasRun($migration)) {
                echo "Skipped: $migration\n";
                continue;
            }

            $instance = require $file;
            $instance->up();
            self::markAsRun($migration);
            
            echo "Migrated: $migration\n";
        }

        echo "\nMigration completed!\n";
    }

    public static function rollback()
    {
        $lastBatch = self::getLastBatch();
        if (!$lastBatch) {
            echo "Nothing to rollback.\n";
            return;
        }

        $migrations = Capsule::table('migrations')
            ->where('batch', $lastBatch)
            ->orderBy('id', 'desc')
            ->get();

        foreach ($migrations as $migration) {
            $file = self::$migrationsPath . '/' . $migration->migration . '.php';
            if (file_exists($file)) {
                $instance = require $file;
                $instance->down();
                Capsule::table('migrations')->where('id', $migration->id)->delete();
                echo "Rolled back: {$migration->migration}\n";
            }
        }

        echo "\nRollback completed!\n";
    }

    protected static function createMigrationsTable()
    {
        if (!Capsule::schema()->hasTable('migrations')) {
            Capsule::schema()->create('migrations', function (Blueprint $table) {
                $table->id();
                $table->string('migration');
                $table->integer('batch');
            });
        }
    }

    protected static function hasRun($migration)
    {
        return Capsule::table('migrations')->where('migration', $migration)->exists();
    }

    protected static function markAsRun($migration)
    {
        $batch = self::getLastBatch() + 1;
        Capsule::table('migrations')->insert([
            'migration' => $migration,
            'batch' => $batch
        ]);
    }

    protected static function getLastBatch()
    {
        return Capsule::table('migrations')->max('batch') ?? 0;
    }
}
