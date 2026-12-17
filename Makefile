PACKAGES := money br-documents
NODE := bash -c 'source "$$HOME/.nvm/nvm.sh" >/dev/null 2>&1; nvm use >/dev/null 2>&1; "$$@"' --

.PHONY: help up down install check check-packages check-api check-web

help:
	@echo "make up        start PostgreSQL, Redis and Mailpit"
	@echo "make install   install PHP and Node dependencies"
	@echo "make check     run every check (packages, api, web)"
	@echo "make down      stop the services"

up:
	docker compose up -d --wait

down:
	docker compose down

install:
	@for p in $(PACKAGES); do (cd packages/$$p && composer install --no-interaction) || exit 1; done
	cd apps/api && composer install --no-interaction
	cd apps/web && $(NODE) npm ci

check: check-packages check-api check-web

check-packages:
	@for p in $(PACKAGES); do echo "== packages/$$p"; (cd packages/$$p && composer check) || exit 1; done

check-api:
	cd apps/api && composer check

check-web:
	cd apps/web && $(NODE) npm run check
