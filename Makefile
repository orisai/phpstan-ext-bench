_: list

## Config

PHP ?= php8.4
COMPOSER ?= composer
# Checkouts of orisai/phpstan-nette and/or orisai/phpstan-spaghetti to measure instead of the installed ones, comma-separated
LIB ?=
VARIANT = $(if $(LIB),$(LIB),vendor)
# Runs of each kind per variant, PHPStan's parallel processes, the kinds of run
N ?= 3
PROCESSES ?= 8
KINDS ?=
# The application analysed, by default this repository's app/ (a directory written by tools/generate.php)
APP ?= $(CURDIR)
# The size of `make generate`: presenters, form controls, grids, scripts, models
SIZE ?= 120 200 60 120 2000

RUN_ENV = PHP=$(PHP) APP=$(APP) N=$(N) PROCESSES=$(PROCESSES) $(if $(KINDS),KINDS="$(KINDS)")
GENERATED = app lib scripts config/services.neon container-loader.php

## Install

install: ## Install dependencies
	$(PHP) $$(command -v $(COMPOSER)) install

## Application

generate: ## Regenerate the application in place (SIZE="120 200 60 120 2000"), or into OUT=<dir>
	$(PHP) tools/generate.php $(if $(OUT),$(OUT),.) $(SIZE)

check-generated: ## Fail when the checked-in application differs from a fresh generation
	rm -rf var/generated
	$(PHP) tools/generate.php var/generated
	for path in $(GENERATED); do diff -r $$path var/generated/$$path || exit 1; done
	rm -rf var/generated
	@echo "the application matches a fresh generation"

## Benchmarks

bench: ## First, cold and warm runs N times (N=3 PROCESSES=8 LIB=<checkout>[,<checkout>] KINDS="first cold warm")
	$(RUN_ENV) tools/bench.sh $(VARIANT)

bench-debug: ## First and cold runs N times in one process with --debug (N=3 LIB=<checkout>[,<checkout>])
	$(RUN_ENV) DEBUG=1 tools/bench.sh $(VARIANT)

compare: ## Runs of two variants interleaved A, B, A, B (A=<vendor|checkout[,checkout]> B=<vendor|checkout[,checkout]>)
	@test -n "$(A)" -a -n "$(B)" || { echo 'usage: make compare A=<vendor|checkout[,checkout]> B=<vendor|checkout[,checkout]>'; exit 2; }
	$(RUN_ENV) tools/bench.sh $(A) $(B)

profile: ## A sampled single-process run and its attribution by domain (LIB=<checkout>[,<checkout>] KIND=first|cold)
	PHP=$(PHP) APP=$(APP) $(if $(KIND),KIND=$(KIND)) tools/profile/profile.sh $(VARIANT)

## Findings

findings: ## Write the sorted findings of a run from empty stores to expected/ (LIB=<checkout>[,<checkout>])
	PHP=$(PHP) APP=$(APP) PROCESSES=$(PROCESSES) tools/findings.sh $(VARIANT) expected

check-findings: ## Fail when the findings of a run from empty stores differ from expected/ (LIB=<checkout>[,<checkout>])
	PHP=$(PHP) APP=$(APP) PROCESSES=$(PROCESSES) tools/findings.sh $(VARIANT) var/findings
	diff -ru expected var/findings > var/findings.diff || { cat var/findings.diff; exit 1; }
	@echo "the findings match expected/"

## Tools

shellcheck: ## Check the shell scripts
	shellcheck -x tools/*.sh tools/ci/*.sh tools/profile/*.sh

clean: ## Delete var/ (stores, logs, reports)
	rm -rf var

## Utilities

.SILENT: _ list
.PHONY: _ list install generate check-generated bench bench-debug compare profile findings check-findings shellcheck clean
list:
	awk 'BEGIN {FS = ":.*##"; printf "Usage:\n  make \033[36m<target>\033[0m\n"} /^[a-zA-Z0-9_-]+:.*?##/ { printf "  \033[36m%-16s\033[0m %s\n", $$1, $$2 } /^##/ { printf "\n\033[1m%s\033[0m\n", substr($$0, 4) }' $(MAKEFILE_LIST)
