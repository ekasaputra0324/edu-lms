<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        $pdo = DB::connection()->getPdo();
        $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
        $dbName = DB::getDatabaseName();

        // ===== Drop ALL FK constraints and ALL non-primary indexes in the entire database =====
        $allFks = DB::select("
            SELECT TABLE_NAME, CONSTRAINT_NAME
            FROM information_schema.TABLE_CONSTRAINTS
            WHERE TABLE_SCHEMA = ? AND CONSTRAINT_TYPE = 'FOREIGN KEY'
        ", [$dbName]);
        foreach ($allFks as $fk) {
            try { $pdo->exec("ALTER TABLE `{$fk->TABLE_NAME}` DROP FOREIGN KEY `{$fk->CONSTRAINT_NAME}`"); } catch (\Exception $e) {}
        }

        $allIdx = DB::select("
            SELECT DISTINCT TABLE_NAME, INDEX_NAME
            FROM information_schema.STATISTICS
            WHERE TABLE_SCHEMA = ? AND INDEX_NAME != 'PRIMARY'
        ", [$dbName]);
        foreach ($allIdx as $idx) {
            try { $pdo->exec("ALTER TABLE `{$idx->TABLE_NAME}` DROP INDEX `{$idx->INDEX_NAME}`"); } catch (\Exception $e) {}
        }

        // All tables that need UUID primary keys
        $tables = [
            'users', 'type_courses', 'courses', 'videos', 'materials',
            'tools', 'vouchers', 'payments', 'transactions', 'reviews',
            'instructors', 'video_watches', 'teaching_materials',
            'news_events', 'certificates', 'notifications', 'device_tokens',
            'quizzes', 'quiz_questions', 'quiz_options', 'quiz_attempts', 'quiz_answers',
            'user_vouchers', 'partner_logos',
        ];

        // FK columns that need to be converted from integer to char(36)
        $fkMap = [
            'courses' => ['type_courses_id' => 'type_courses'],
            'videos' => ['course_id' => 'courses'],
            'quizzes' => ['course_id' => 'courses'],
            'materials' => ['course_id' => 'courses', 'video_id' => 'videos', 'quiz_id' => 'quizzes'],
            'transactions' => ['user_id' => 'users', 'course_id' => 'courses', 'payment_id' => 'payments', 'voucher_id' => 'vouchers'],
            'reviews' => ['user_id' => 'users', 'course_id' => 'courses'],
            'video_watches' => ['user_id' => 'users', 'video_id' => 'videos'],
            'teaching_materials' => ['video_id' => 'videos'],
            'certificates' => ['user_id' => 'users', 'course_id' => 'courses'],
            'notifications' => ['user_id' => 'users'],
            'device_tokens' => ['user_id' => 'users'],
            'quiz_questions' => ['quiz_id' => 'quizzes'],
            'quiz_options' => ['quiz_question_id' => 'quiz_questions'],
            'quiz_attempts' => ['user_id' => 'users', 'quiz_id' => 'quizzes'],
            'quiz_answers' => ['quiz_attempt_id' => 'quiz_attempts', 'quiz_question_id' => 'quiz_questions', 'quiz_option_id' => 'quiz_options'],
            'user_vouchers' => ['user_id' => 'users', 'voucher_id' => 'vouchers'],
            'email_verification_codes' => ['user_id' => 'users'],
        ];

        // ===== For each table: ensure id is char(36) UUID =====
        foreach ($tables as $table) {
            if (!Schema::hasTable($table)) continue;

            $idType = $this->getColumnType($table, 'id');

            if ($idType && str_contains($idType, 'char')) {
                // Already converted — just clean up leftover uuid column
                if (Schema::hasColumn($table, 'uuid')) {
                    $pdo->exec("ALTER TABLE `{$table}` DROP COLUMN `uuid`");
                }
            } else {
                // Not yet converted — add uuid, fill, swap
                if (!Schema::hasColumn($table, 'uuid')) {
                    $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `uuid` CHAR(36) NULL AFTER `id`");
                }

                // Generate UUIDs for records without one
                $rows = DB::table($table)->whereNull('uuid')->pluck('id');
                foreach ($rows as $rid) {
                    $uuid = Str::uuid()->toString();
                    $stmt = $pdo->prepare("UPDATE `{$table}` SET `uuid` = ? WHERE `id` = ?");
                    $stmt->execute([$uuid, $rid]);
                }

                // Convert: remove auto_increment → drop PK → drop id → rename uuid → add PK
                $pdo->exec("ALTER TABLE `{$table}` MODIFY `id` BIGINT UNSIGNED NOT NULL");
                $pdo->exec("ALTER TABLE `{$table}` DROP PRIMARY KEY");
                $pdo->exec("ALTER TABLE `{$table}` DROP COLUMN `id`");
                $pdo->exec("ALTER TABLE `{$table}` CHANGE `uuid` `id` CHAR(36) NOT NULL");
                $pdo->exec("ALTER TABLE `{$table}` ADD PRIMARY KEY (`id`)");
            }
        }

        // ===== For each FK column: ensure it's char(36) =====
        foreach ($fkMap as $table => $columns) {
            if (!Schema::hasTable($table)) continue;

            foreach ($columns as $fkCol => $parentTable) {
                if (!Schema::hasColumn($table, $fkCol)) continue;

                $fkType = $this->getColumnType($table, $fkCol);
                $uuidCol = $fkCol . '_uuid';

                if ($fkType && str_contains($fkType, 'char')) {
                    // Already converted — clean up leftover _uuid column
                    if (Schema::hasColumn($table, $uuidCol)) {
                        $pdo->exec("ALTER TABLE `{$table}` DROP COLUMN `{$uuidCol}`");
                    }
                } else {
                    // Need to convert FK column to char(36)
                    $parentIdType = $this->getColumnType($parentTable, 'id');
                    $parentAlreadyUuid = $parentIdType && str_contains($parentIdType, 'char');

                    if (Schema::hasColumn($table, $uuidCol)) {
                        // _uuid column exists from previous partial run — use it
                        $pdo->exec("ALTER TABLE `{$table}` DROP COLUMN `{$fkCol}`");
                        $pdo->exec("ALTER TABLE `{$table}` CHANGE `{$uuidCol}` `{$fkCol}` CHAR(36) NULL");
                    } elseif ($parentAlreadyUuid) {
                        // Parent already UUID — can't JOIN to backfill, just change column type directly
                        // Set values to NULL first (orphaned data)
                        $pdo->exec("ALTER TABLE `{$table}` MODIFY `{$fkCol}` VARCHAR(36) NULL");
                        $pdo->exec("UPDATE `{$table}` SET `{$fkCol}` = NULL");
                        $pdo->exec("ALTER TABLE `{$table}` MODIFY `{$fkCol}` CHAR(36) NULL");
                    } else {
                        // Normal case: parent still has integer id with uuid column
                        $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `{$uuidCol}` CHAR(36) NULL");
                        $pdo->exec("
                            UPDATE `{$table}` child
                            INNER JOIN `{$parentTable}` parent ON child.`{$fkCol}` = parent.id
                            SET child.`{$uuidCol}` = parent.uuid
                        ");
                        $pdo->exec("ALTER TABLE `{$table}` DROP COLUMN `{$fkCol}`");
                        $pdo->exec("ALTER TABLE `{$table}` CHANGE `{$uuidCol}` `{$fkCol}` CHAR(36) NULL");
                    }
                }
            }
        }

        // ===== Pivot tables =====
        $pivots = [
            'course_instructor' => ['course_id' => 'courses', 'instructor_id' => 'instructors'],
            'tool_video' => ['tool_id' => 'tools', 'video_id' => 'videos'],
        ];

        foreach ($pivots as $table => $cols) {
            if (!Schema::hasTable($table)) continue;
            foreach ($cols as $fkCol => $parentTable) {
                $fkType = $this->getColumnType($table, $fkCol);
                if ($fkType && str_contains($fkType, 'char')) continue; // Already done

                $parentIdType = $this->getColumnType($parentTable, 'id');
                $parentAlreadyUuid = $parentIdType && str_contains($parentIdType, 'char');

                $uuidCol = $fkCol . '_uuid';
                if (Schema::hasColumn($table, $uuidCol)) {
                    $pdo->exec("ALTER TABLE `{$table}` DROP COLUMN `{$fkCol}`");
                    $pdo->exec("ALTER TABLE `{$table}` CHANGE `{$uuidCol}` `{$fkCol}` CHAR(36) NULL");
                } elseif ($parentAlreadyUuid) {
                    $pdo->exec("ALTER TABLE `{$table}` MODIFY `{$fkCol}` VARCHAR(36) NULL");
                    $pdo->exec("UPDATE `{$table}` SET `{$fkCol}` = NULL");
                    $pdo->exec("ALTER TABLE `{$table}` MODIFY `{$fkCol}` CHAR(36) NULL");
                } else {
                    $pdo->exec("ALTER TABLE `{$table}` ADD COLUMN `{$uuidCol}` CHAR(36) NULL");
                    $pdo->exec("
                        UPDATE `{$table}` child
                        INNER JOIN `{$parentTable}` parent ON child.`{$fkCol}` = parent.id
                        SET child.`{$uuidCol}` = parent.uuid
                    ");
                    $pdo->exec("ALTER TABLE `{$table}` DROP COLUMN `{$fkCol}`");
                    $pdo->exec("ALTER TABLE `{$table}` CHANGE `{$uuidCol}` `{$fkCol}` CHAR(36) NULL");
                }
            }
        }

        // ===== Activity Log morph columns =====
        if (Schema::hasTable('activity_log')) {
            $pdo->exec("ALTER TABLE `activity_log` MODIFY `subject_id` VARCHAR(36) NULL");
            $pdo->exec("ALTER TABLE `activity_log` MODIFY `causer_id` VARCHAR(36) NULL");
        }

        // ===== Sessions table =====
        if (Schema::hasTable('sessions') && Schema::hasColumn('sessions', 'user_id')) {
            $pdo->exec("ALTER TABLE `sessions` MODIFY `user_id` VARCHAR(36) NULL");
        }

        $pdo->exec('SET FOREIGN_KEY_CHECKS=1');
    }

    private function getColumnType(string $table, string $column): ?string
    {
        $result = DB::select("SHOW COLUMNS FROM `{$table}` WHERE Field = ?", [$column]);
        return $result ? $result[0]->Type : null;
    }

    public function down(): void
    {
        throw new \RuntimeException('UUID migration cannot be reversed. Restore from backup.');
    }
};
