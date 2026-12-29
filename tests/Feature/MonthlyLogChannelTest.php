<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class MonthlyLogChannelTest extends TestCase
{
    private string $directory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->directory = storage_path('framework/testing/monthly-log-'.uniqid());
        File::ensureDirectoryExists($this->directory);
        config(['logging.channels.monthly.with.filename' => $this->directory.'/laravel.log']);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->directory);

        parent::tearDown();
    }

    public function test_it_writes_to_a_file_named_by_year_and_month(): void
    {
        Log::channel('monthly')->error('monthly channel works');

        $expected = $this->directory.'/laravel-'.date('Y-m').'.log';

        $this->assertSame([$expected], glob($this->directory.'/*.log'));
        $this->assertStringContainsString('monthly channel works', File::get($expected));
    }

    public function test_old_monthly_files_are_kept(): void
    {
        $old = $this->directory.'/laravel-2020-01.log';
        File::put($old, 'old');

        Log::channel('monthly')->error('new month');

        $this->assertFileExists($old);
    }

    public function test_a_new_monthly_file_is_group_writable(): void
    {
        Log::channel('monthly')->error('permission check');

        $file = $this->directory.'/laravel-'.date('Y-m').'.log';

        $this->assertSame(0664, fileperms($file) & 0777);
    }
}
