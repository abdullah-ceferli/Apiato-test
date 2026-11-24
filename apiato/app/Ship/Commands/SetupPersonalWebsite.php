<?php

namespace App\Ship\Commands;

use App\Ship\Parents\Commands\Command;
use Laravel\Passport\ClientRepository;
use Laravel\Passport\Passport;

final class SetupPersonalWebsite extends Command
{
    protected $signature = 'personal-site:setup {--seed : Add the assignment demo data}';
    protected $description = 'Migrate the personal site and configure its confidential Passport Password Grant client.';

    public function handle(ClientRepository $clients): int
    {
        if ($this->call('migrate', ['--force' => true]) !== self::SUCCESS) {
            return self::FAILURE;
        }
        $private = Passport::keyPath('oauth-private.key');
        $public = Passport::keyPath('oauth-public.key');
        if (!is_file($private) && !is_file($public)) {
            if ($this->call('passport:keys') !== self::SUCCESS) {
                return self::FAILURE;
            }
        } elseif (!is_file($private) || !is_file($public)) {
            $this->error('One Passport key is missing. Restore the matching key before continuing.');

            return self::FAILURE;
        }

        $id = config('appSection-authentication.clients.web.id');
        $secret = config('appSection-authentication.clients.web.secret');
        $clientExists = $id && Passport::client()->newQuery()->whereKey($id)->where('revoked', false)->exists();
        if (!$clientExists || !$secret) {
            $client = $clients->createPasswordGrantClient('Travelista personal website', 'users', true);
            $id = $client->getKey();
            $secret = $client->plainSecret;
            $path = app()->environmentFilePath();
            $environment = file_get_contents($path);
            foreach (['CLIENT_WEB_ID' => $id, 'CLIENT_WEB_SECRET' => $secret] as $key => $value) {
                $line = $key . '=' . $value;
                $pattern = '/^' . preg_quote($key, '/') . '=.*$/m';
                $environment = preg_match($pattern, $environment)
                    ? preg_replace_callback($pattern, static fn () => $line, $environment)
                    : rtrim($environment) . PHP_EOL . $line . PHP_EOL;
            }
            file_put_contents($path, $environment, LOCK_EX);
            config(['appSection-authentication.clients.web.id' => $id, 'appSection-authentication.clients.web.secret' => $secret]);
            $this->info('The Password Grant client was created. Its credentials are stored only in .env.');
        } else {
            $this->info('The existing Password Grant client was retained.');
        }
        if ($this->option('seed') && $this->call('db:seed', ['--class' => \App\Ship\Seeders\PersonalWebsiteSeeder::class, '--force' => true]) !== self::SUCCESS) {
            return self::FAILURE;
        }
        $this->call('storage:link');
        $this->call('config:clear');
        $this->info('Personal website setup completed.');

        return self::SUCCESS;
    }
}
