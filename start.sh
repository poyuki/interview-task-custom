#! /bin/bash

cp .env.example .env
composer install --ignore-platform-reqs
docker compose up --build --remove-orphans -d
docker compose run app bin/console doc:mig:mig --no-interaction
