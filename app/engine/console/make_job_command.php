<?php

namespace MUCRM\engine\console;

final class make_job_command
{
    /**
     * @param list<string> $argv
     */
    public function handle(array $argv): int
    {
        try {
            [$positionals] = scaffolding::parse_argv($argv);

            if ($positionals === []) {
                $this->usage();

                return 1;
            }

            $class = scaffolding::ensure_suffix(scaffolding::snake($positionals[0]), 'job');
            scaffolding::assert_identifier($class, 'Nome do job');

            $dir      = base_path('app/shared/jobs');
            $absolute = $dir . DIRECTORY_SEPARATOR . $class . '.php';

            scaffolding::write_file($absolute, $this->stub($class));
            echo 'Job criado: ' . scaffolding::relative($absolute) . "\n";

            return 0;
        } catch (\Throwable $e) {
            fwrite(STDERR, 'ERRO: ' . $e->getMessage() . "\n");
            $this->usage();

            return 1;
        }
    }

    private function stub(string $class): string
    {
        return <<<PHP
<?php

/**
 * Todos os direitos reservados. Licenciado pela MUCRM.
 * Em caso de dúvidas, acesse: https://mucrm.com.br/docs
 */

namespace MUCRM\\shared\\jobs;

use MUCRM\\engine\\queue\\job;

class {$class} extends job
{
    /**
     * Cron opcional (ex.: '10 3 * * *' ou '@daily').
     * null = só roda quando despachado manualmente.
     */
    public function schedule(): ?string
    {
        return null;
    }

    public function handle(): void
    {
        //
    }
}

PHP;
    }

    private function usage(): void
    {
        fwrite(STDERR, "Uso:\n");
        fwrite(STDERR, "  php mucrm make:job send_report\n");
        fwrite(STDERR, "  php mucrm make:job FinanceRecurrenceJob\n");
    }
}
