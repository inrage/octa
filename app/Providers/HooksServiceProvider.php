<?php

namespace App\Providers;

use App\Attributes\Cron;
use App\Attributes\Hook;
use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;
use ReflectionAttribute;
use ReflectionClass;
use ReflectionMethod;

class HooksServiceProvider extends ServiceProvider
{
    public const SCHEDULED_CRONS_OPTION = 'octa_scheduled_crons';

    public function boot(): void
    {
        $crons = [];

        foreach ($this->hookClasses() as $class) {
            $instance = $this->app->make($class);

            foreach ((new ReflectionClass($instance))->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
                foreach ($method->getAttributes(Hook::class, ReflectionAttribute::IS_INSTANCEOF) as $attribute) {
                    $hook = $attribute->newInstance();
                    $hook->register([$instance, $method->getName()]);

                    if ($hook instanceof Cron) {
                        $crons[$hook->hook] = $hook->recurrence;
                    }
                }
            }
        }

        add_action('init', fn () => $this->syncCrons($crons));
    }

    private function hookClasses(): array
    {
        $directory = $this->app->path('Hooks');

        if (! is_dir($directory)) {
            return [];
        }

        return collect(File::allFiles($directory))
            ->map(fn ($file) => 'App\\Hooks\\'.str_replace(['/', '.php'], ['\\', ''], $file->getRelativePathname()))
            ->filter(fn ($class) => class_exists($class) && (new ReflectionClass($class))->isInstantiable())
            ->values()
            ->all();
    }

    private function syncCrons(array $crons): void
    {
        foreach ($crons as $hook => $recurrence) {
            if (wp_get_schedule($hook) === $recurrence) {
                continue;
            }

            if (wp_clear_scheduled_hook($hook) === false) {
                logger()->error("Unable to unschedule the {$hook} cron before rescheduling it");

                continue;
            }

            $scheduled = wp_schedule_event(time(), $recurrence, $hook, [], true);

            if (is_wp_error($scheduled)) {
                logger()->error("Unable to schedule the {$hook} cron: {$scheduled->get_error_message()}");
            }
        }

        $previous = get_option(self::SCHEDULED_CRONS_OPTION, []);
        $previous = is_array($previous) ? $previous : [];
        $tracked = array_keys($crons);

        foreach (array_diff($previous, $tracked) as $hook) {
            if (wp_clear_scheduled_hook($hook) === false) {
                logger()->error("Unable to unschedule the removed {$hook} cron, retrying on the next request");
                $tracked[] = $hook;
            }
        }

        if ($previous !== $tracked) {
            update_option(self::SCHEDULED_CRONS_OPTION, $tracked, true);
        }
    }
}
