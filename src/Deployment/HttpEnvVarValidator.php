<?php

namespace Drenso\Shared\Deployment;

use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Finder\Finder;

/**
 * Looks for .env files containing any HTTP_ variables. When found,
 * they will be reported. To be used with the deployer bundle as a pre script.
 *
 * The latest Symfony release (7.4.26) changed the behaviour of
 * env vars starting with HTTP_. This impacts our environment, but
 * instead of submitting a bug report will just ensure we
 * no longer use these envs in our application environment.
 *
 * See https://github.com/symfony/dotenv/compare/v7.4.18...v7.4.26.
 */
final readonly class HttpEnvVarValidator
{
  public function __construct(
    public OutputInterface $output,
    public string $projectDir,
  ) {
  }

  public function __invoke(): int
  {
    $files = new Finder()
      ->files()
      ->in($this->projectDir)
      ->ignoreDotFiles(false)
      ->name('.env*')
      ->contains('/^HTTP_/m')
      ->depth(0);

    if ($files->count() === 0) {
      $this->output->writeln('No .env files found containing HTTP_ variables');

      return Command::SUCCESS;
    }

    foreach ($files as $file) {
      $this->output->writeln(sprintf('Found HTTP_ variable in %s', $file->getRealPath()));
    }

    return Command::FAILURE;
  }
}
