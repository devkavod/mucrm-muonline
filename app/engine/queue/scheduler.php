<?php

namespace MUCRM\engine\queue;

use MUCRM\engine\support\cron;
use ReflectionClass;

class scheduler
{
    public function run(): void
    {
        foreach ($this->discover_jobs() as $jobClass) {

            $job = new $jobClass();

            $expression = $job->schedule();

            if (!$expression) {
                continue;
            }

            if (!Cron::matches($expression)) {
                continue;
            }

            Queue::push($job);
        }
    }

    protected function discover_jobs(): array
    {
        $jobs = [];

        foreach (glob(base_path('app/Jobs/*.php')) as $file) {

            $class = 'MUCRM\\Jobs\\' .
                basename($file, '.php');

            if (!class_exists($class)) {
                continue;
            }

            $reflection = new ReflectionClass($class);

            if ($reflection->isAbstract()) {
                continue;
            }

            if (!$reflection->isSubclassOf(job::class)) {
                continue;
            }

            $jobs[] = $class;
        }

        return $jobs;
    }
}
