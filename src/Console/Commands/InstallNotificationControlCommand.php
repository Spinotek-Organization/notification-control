<?php

namespace Devspinotek\NotificationControl\Console\Commands;

use Illuminate\Console\Command;

class InstallNotificationControlCommand extends Command
{
    protected $signature = 'notification-control:install {--views : Also publish Blade views for UI customization} {--force : Overwrite existing published files}';

    protected $description = 'Publish the Notification Control configuration (and optionally views)';

    public function handle(): int
    {
        $force = (bool) $this->option('force');

        $this->call('vendor:publish', [
            '--tag' => 'notification-control-config',
            '--force' => $force,
        ]);

        if ($this->option('views')) {
            $this->call('vendor:publish', [
                '--tag' => 'notification-control-views',
                '--force' => $force,
            ]);
        }

        $this->info('Notification Control installed successfully.');

        return self::SUCCESS;
    }
}
