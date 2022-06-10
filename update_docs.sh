rm -rf ./database/migrations/*.php
composer dumpautoload
php artisan vendor:publish --provider="Rockapps\RkLaravel\RkLaravelServiceProvider"
php artisan dev:model-columns-full ./models.json pacote
rm -rf ./database/migrations/*.php
