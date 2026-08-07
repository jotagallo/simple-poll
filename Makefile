SHELL := /bin/zsh

SERVER_DIR := server
CLIENT_DIR := client
DB_DUMP := $(SERVER_DIR)/dump/database.sql.gz
LANDO_ENV := DOCKER_CONTEXT=colima DOCKER_HOST=unix:///Users/joao/.colima/default/docker.sock

.DEFAULT_GOAL := help

.PHONY: help
help: ## Show this help
	@echo "Simple Poll — available commands:"
	@grep -E '^[a-zA-Z0-9_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "  \033[36m%-22s\033[0m %s\n", $$1, $$2}'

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
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush cache:rebuild

.PHONY: server-seed
server-seed: ## Create sample poll content and seed the local database
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush php:eval "\Drupal::service('simple_poll.seed')->seedDemoContent();"

.PHONY: server-install-seed
server-install-seed: server-install server-seed ## Install Drupal and seed demo content in one step

.PHONY: server-import-db
server-import-db: ## Import the committed database dump (server/dump/database.sql.gz)
	cd $(SERVER_DIR) && $(LANDO_ENV) lando db-import dump/database.sql.gz

.PHONY: server-export-db
server-export-db: ## Export the current database to server/dump/database.sql.gz
	mkdir -p $(SERVER_DIR)/dump
	cd $(SERVER_DIR) && $(LANDO_ENV) lando db-export dump/database.sql.gz

.PHONY: server-cex
server-cex: ## Export active config to server/config/sync
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush config:export -y

.PHONY: server-cim
server-cim: ## Import config from server/config/sync
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush config:import -y

.PHONY: server-drush
server-drush: ## Run an arbitrary drush command, e.g. make server-drush CMD="cr"
	cd $(SERVER_DIR) && $(LANDO_ENV) lando drush $(CMD)

.PHONY: server-ssh
server-ssh: ## Open a shell inside the Drupal container
	cd $(SERVER_DIR) && $(LANDO_ENV) lando ssh

.PHONY: server-logs
server-logs: ## Tail Lando logs
	cd $(SERVER_DIR) && $(LANDO_ENV) lando logs -f

## --- Client (Next.js) ---------------------------------------------------

.PHONY: client-install
client-install: ## Install frontend dependencies
	cd $(CLIENT_DIR) && npm install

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

.PHONY: destroy
destroy: server-destroy ## Destroy the server Lando environment
