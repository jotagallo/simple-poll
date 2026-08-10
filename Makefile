SHELL := /bin/zsh

ifneq (,$(wildcard .env))
include .env
export
endif

SERVER_DIR := server
CLIENT_DIR := client
DB_DUMP := $(SERVER_DIR)/dump/database.sql.gz
SIMPLETEST_BASE_URL ?= https://simple-poll.lndo.site
SIMPLETEST_DB ?= mysql://drupal11:drupal11@database/drupal11

LANDO_DOCKER_CONTEXT ?= colima
LANDO_COLIMA_PROFILE ?= default
LANDO_DOCKER_HOST ?=

ifeq ($(strip $(LANDO_DOCKER_HOST)),)
ifeq ($(LANDO_DOCKER_CONTEXT),colima)
LANDO_DOCKER_HOST_EFFECTIVE := unix://$(HOME)/.colima/$(LANDO_COLIMA_PROFILE)/docker.sock
else
LANDO_DOCKER_HOST_EFFECTIVE :=
endif
else
LANDO_DOCKER_HOST_EFFECTIVE := $(LANDO_DOCKER_HOST)
endif

LANDO_ENV := DOCKER_CONTEXT=$(LANDO_DOCKER_CONTEXT)
ifneq ($(strip $(LANDO_DOCKER_HOST_EFFECTIVE)),)
LANDO_ENV += DOCKER_HOST=$(LANDO_DOCKER_HOST_EFFECTIVE)
endif

.DEFAULT_GOAL := help

.PHONY: help
help: ## Show this help
	@echo "Simple Poll — available commands:"
	@echo "  Docker context: $(LANDO_DOCKER_CONTEXT)"
	@echo "  Docker host:    $(if $(LANDO_DOCKER_HOST_EFFECTIVE),$(LANDO_DOCKER_HOST_EFFECTIVE),<not set>)"
	@grep -h -E '^[a-zA-Z0-9_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-22s\033[0m %s\n", $$1, $$2}'

## --- Server (Drupal + Lando) --------------------------------------------

.PHONY: server-up
server-up: ## Start the Lando environment
	cd $(SERVER_DIR) && $(LANDO_ENV) lando start

.PHONY: server-down
server-down: ## Stop the Lando environment
	cd $(SERVER_DIR) && $(LANDO_ENV) lando stop

.PHONY: server-destroy
server-destroy: ## Destroy the Lando environment (irreversible, asks for confirmation)
	cd $(SERVER_DIR) && $(LANDO_ENV) lando destroy

.PHONY: server-composer-install
server-composer-install: ## Install PHP dependencies inside the Lando container
	cd $(SERVER_DIR) && $(LANDO_ENV) lando composer install

.PHONY: server-install
server-install: ## Fresh site install + enable simple_poll and its dependencies
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush site:install standard --account-pass=admin -y
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush pm:enable simple_poll admin_toolbar -y
	$(MAKE) server-api-setup
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush cache:rebuild

.PHONY: server-api-setup
server-api-setup: ## Enable REST resources and grant anonymous API permissions (run after install or module reinstall)
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush php:eval "\
	  use Drupal\Core\Serialization\Yaml;\
	  \$$dir = '/app/web/modules/custom/simple_poll/config/install';\
	  \$$storage = \Drupal::service('config.storage');\
	  foreach (glob(\"\$$dir/rest.resource.simple_poll.*.yml\") as \$$f) {\
	    \$$name = basename(\$$f, '.yml');\
	    \$$storage->write(\$$name, Yaml::decode(file_get_contents(\$$f)));\
	  }\
	  echo \"REST resources imported.\\n\";\
	"
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush role:perm:add anonymous \
	  'restful get simple_poll.list,restful get simple_poll.read,restful get simple_poll.results,restful get simple_poll.languages,restful post simple_poll.vote'
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush cache:rebuild

.PHONY: server-seed
server-seed: ## Seed poll content from server/config/seeds/simple_poll_questions.yml
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush php:eval "echo \Drupal::service('simple_poll.seed')->seedDemoContent(); echo PHP_EOL;"

.PHONY: server-install-seed
server-install-seed: server-install server-seed ## Install Drupal and seed demo content in one step

.PHONY: server-reinstall-simple-poll
server-reinstall-simple-poll: ## Reinstall simple_poll module (dev-only, clears Simple Poll content)
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush php:eval '$$votes = \Drupal::entityTypeManager()->getStorage("simple_poll_vote")->loadMultiple(); if (!empty($$votes)) { \Drupal::entityTypeManager()->getStorage("simple_poll_vote")->delete($$votes); }'
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush php:eval '$$options = \Drupal::entityTypeManager()->getStorage("simple_poll_option")->loadMultiple(); if (!empty($$options)) { \Drupal::entityTypeManager()->getStorage("simple_poll_option")->delete($$options); }'
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush php:eval '$$polls = \Drupal::entityTypeManager()->getStorage("simple_poll_poll")->loadMultiple(); if (!empty($$polls)) { \Drupal::entityTypeManager()->getStorage("simple_poll_poll")->delete($$polls); }'
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush pm:uninstall simple_poll -y || true
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush pm:enable simple_poll -y
	$(MAKE) server-api-setup
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush cache:rebuild

.PHONY: server-db-import
server-db-import: ## Import the committed database dump (server/dump/database.sql.gz)
	cd $(SERVER_DIR) && $(LANDO_ENV) lando db-import dump/database.sql.gz
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush cache:rebuild

.PHONY: server-db-export
server-db-export: ## Export the current database to server/dump/database.sql.gz
	mkdir -p $(SERVER_DIR)/dump
	@# lando db-export appends .gz if the target already ends in .gz, producing
	@# database.sql.gz.gz. We export to a bare name and rename to avoid this.
	cd $(SERVER_DIR) && $(LANDO_ENV) lando db-export dump/database.sql
	@if [ -f $(SERVER_DIR)/dump/database.sql.gz ]; then \
	  mv $(SERVER_DIR)/dump/database.sql.gz $(DB_DUMP); \
	elif [ -f $(SERVER_DIR)/dump/database.sql ]; then \
	  gzip -f $(SERVER_DIR)/dump/database.sql; \
	fi
	@echo "Dump saved to $(DB_DUMP)"

# Legacy aliases kept for compatibility
.PHONY: server-import-db
server-import-db: server-db-import ## Alias for server-db-import

.PHONY: server-export-db
server-export-db: server-db-export ## Alias for server-db-export

.PHONY: server-cex
server-cex: ## Export active config to server/config/sync
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush config:export -y

.PHONY: server-cim
server-cim: ## Import config from server/config/sync
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush config:import -y

.PHONY: server-cr
server-cr: ## Rebuild Drupal caches (drush cr)
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush cache:rebuild

.PHONY: server-anydrush
server-anydrush: ## Run any drush command in Drupal container, e.g. make server-anydrush CMD="status"
	@if [ -z "$(strip $(CMD))" ]; then echo "Usage: make server-anydrush CMD=\"status\""; exit 1; fi
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush $(CMD)

.PHONY: server-drush
server-drush: server-anydrush ## Alias for server-anydrush

.PHONY: server-ssh
server-ssh: ## Open a shell inside the Drupal container
	cd $(SERVER_DIR) && $(LANDO_ENV) lando ssh

.PHONY: server-logs
server-logs: ## Tail Lando logs
	cd $(SERVER_DIR) && $(LANDO_ENV) lando logs -f

.PHONY: server-test-simple-poll
server-test-simple-poll: ## Run Drupal functional tests for the simple_poll module
	cd $(SERVER_DIR) && $(LANDO_ENV) lando ssh -c 'cd /app && mkdir -p web/sites/simpletest/browser_output && chmod -R 777 web/sites/simpletest/browser_output && SIMPLETEST_BASE_URL=$(SIMPLETEST_BASE_URL) SIMPLETEST_DB=$(SIMPLETEST_DB) BROWSERTEST_OUTPUT_DIRECTORY=/app/web/sites/simpletest/browser_output vendor/bin/phpunit -c web/core/phpunit.xml.dist web/modules/custom/simple_poll/tests/src/Functional'

## --- Client (Next.js) ---------------------------------------------------

.PHONY: client-install
client-install: ## Install frontend dependencies
	cd $(CLIENT_DIR) && npm install

.PHONY: client-setup-env
client-setup-env: ## Copy .env.example to client/.env.local (skips if already exists)
	@if [ ! -f $(CLIENT_DIR)/.env.local ]; then \
	  cp $(CLIENT_DIR)/.env.example $(CLIENT_DIR)/.env.local; \
	  echo "Created client/.env.local from .env.example. Edit NEXT_PUBLIC_API_URL if needed."; \
	else \
	  echo "client/.env.local already exists, skipping."; \
	fi

.PHONY: client-dev
client-dev: ## Run the Next.js dev server
	cd $(CLIENT_DIR) && npm run dev

.PHONY: client-build
client-build: ## Build the Next.js app for production
	cd $(CLIENT_DIR) && npm run build

.PHONY: client-start
client-start: ## Start the built Next.js app
	cd $(CLIENT_DIR) && npm run start

## --- Whole project --------------------------------------------------------

.PHONY: up
up: server-up client-install ## Boot the server and install client deps
	@echo "Server is up. Run 'make client-dev' in another terminal."

.PHONY: down
down: server-down ## Stop containers/services started by make up

.PHONY: destroy
destroy: server-destroy ## Destroy the server Lando environment
