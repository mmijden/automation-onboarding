<?php

namespace App\Console\Commands;

use Illuminate\Foundation\Console\ServeCommand as BaseServeCommand;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Process\Process;
use Throwable;

use function Illuminate\Support\php_binary;

class ServeWithSchedulerCommand extends BaseServeCommand
{
    private ?Process $schedulerProcess = null;

    public function handle()
    {
        if (! $this->option('without-scheduler')) {
            $this->startSchedulerWorker();
        }

        try {
            return parent::handle();
        } finally {
            $this->stopSchedulerWorker();
        }
    }

    protected function getOptions(): array
    {
        return array_merge(parent::getOptions(), [
            ['without-scheduler', null, InputOption::VALUE_NONE, 'Do not start the scheduler worker automatically'],
        ]);
    }

    private function startSchedulerWorker(): void
    {
        if ($this->schedulerProcess) {
            return;
        }

        $command = array_merge(
            [php_binary()],
            ['artisan', 'schedule:work', '--sleep=' . $this->schedulerSleepInterval()]
        );

        $process = new Process($command, base_path());
        $process->setTimeout(null);
        $process->setIdleTimeout(null);

        try {
            $process->start(function ($type, $buffer) {
                $buffer = trim($buffer);

                if ($buffer === '') {
                    return;
                }

                $label = $type === Process::ERR ? 'scheduler err' : 'scheduler';
                $this->output->writeln("  <fg=gray>[$label]</> {$buffer}");
            });

            if ($process->isRunning()) {
                $this->schedulerProcess = $process;
                $this->components->info(sprintf(
                    'Scheduler worker gestart (schedule:work --sleep=%d).',
                    $this->schedulerSleepInterval()
                ));
            } else {
                $this->components->error('Scheduler worker kon niet worden gestart.');
            }
        } catch (Throwable $exception) {
            $this->components->error('Scheduler worker start faalde: ' . $exception->getMessage());
        }
    }

    private function stopSchedulerWorker(): void
    {
        if (! $this->schedulerProcess) {
            return;
        }

        try {
            $signal = defined('SIGTERM') ? SIGTERM : null;
            $this->schedulerProcess->stop(5, $signal);
        } catch (Throwable) {
            // ignore stop failures
        } finally {
            $this->schedulerProcess = null;
        }
    }

    private function schedulerSleepInterval(): int
    {
        return (int) env('SERVE_SCHEDULER_SLEEP', 60);
    }
}
