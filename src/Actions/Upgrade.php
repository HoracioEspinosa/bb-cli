<?php

namespace BBCli\BBCli\Actions;

use BBCli\BBCli\Base;

/**
 * Self Update for BB-CLI
 *
 * @see https://bb-cli.github.io/docs/upgrade
 */
class Upgrade extends Base
{
    /**
     * Checks the repo .git folder.
     */
    const CHECK_GIT_FOLDER = false;

    /**
     * Upgrade default command.
     */
    const DEFAULT_METHOD = 'index';

    /**
     * Upgrade.
     *
     * Self-update is disabled on fork builds. The upstream routine overwrites
     * the running binary with the latest upstream release, which would drop the
     * changes this fork carries. Rebuild from the fork checkout instead.
     *
     * @return void
     */
    public function index()
    {
        o('Self-update is disabled on this build.', 'yellow');
        o('This binary is built from a fork ('.APP_VERSION.'). Downloading an upstream', 'yellow');
        o('release would overwrite it and drop the changes this fork carries.', 'yellow');
        o('To update, rebuild from your fork checkout:', 'green');
        o('  git pull && php --define phar.readonly=0 create-phar.php', 'green');
        o('  cp bb.phar "$(command -v bb)"', 'green');
    }
}
