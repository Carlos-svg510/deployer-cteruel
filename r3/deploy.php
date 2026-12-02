<?php
namespace Deployer;

require 'recipe/laravel.php';

set('application', 'mi-app');
set('repository', 'https://github.com/Carlos-svg510/deployer-cteruel.git');
set('sub_directory', 'r3');

host('54.144.174.133')
    ->set('remote_user', 'cteruel-deployer')
    ->set('identity_file', '/home/batoi/.ssh/daw-carlos-2627.pem')
    ->set('deploy_path', '/var/www/lan-cipfpbatoi-cteruel/html');

task('reload:php-fpm', function () {
    run('sudo /etc/init.d/php8.5-fpm restart');
});
after('deploy', 'reload:php-fpm');
after('deploy:failed', 'deploy:unlock');
