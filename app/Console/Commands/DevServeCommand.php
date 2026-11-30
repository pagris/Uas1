<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class DevServeCommand extends Command
{
    protected $signature = 'dev
                            {--host=127.0.0.1 : Host address}
                            {--port=8000 : Port number}';

    protected $description = 'Start dev server with upload limits (64MB file, 128MB post)';

    public function handle(): void
    {
        $host = $this->option('host');
        $port = $this->option('port');

        $this->info("🚀 SeiunStore Dev Server");
        $this->info("   URL    : http://{$host}:{$port}");
        $this->info("   Upload : 64MB per file | 128MB post");
        $this->newLine();

        $process = new Process([
            PHP_BINARY,
            '-d', 'upload_max_filesize=64M',
            '-d', 'post_max_size=128M',
            '-d', 'max_file_uploads=20',
            '-S', "{$host}:{$port}",
            '-t', public_path(),
            public_path('index.php'),
        ]);

        $process->setTimeout(null);
        $process->setTty(false);

        $process->run(function (string $type, string $buffer): void {
            $this->output->write($buffer);
        });
    }
}
