# tirreno

[![Docker Pulls](https://img.shields.io/docker/pulls/tirreno/tirreno?style=flat)](https://hub.docker.com/r/tirreno/tirreno/)

<p align="center">
    <a href="https://www.tirreno.com/" target="_blank">
        <img src="https://www.tirreno.com/firstscreen.jpg" alt="tirreno screenshot" />
    </a>
</p>

[tirreno](https://www.tirreno.com) is a security framework.

tirreno *[tir.ˈrɛ.no]* helps you understand, monitor, and protect your
product from threats and abuse caused by users and AI agents. While
classic cybersecurity focuses on infrastructure and the network perimeter,
most breaches occur through compromised accounts and application logic
abuse that bypass firewalls, SIEMs, WAFs, and other defenses. tirreno
detects threats where they actually happen: inside your product.

tirreno is a hand-written, few-dependency, "low-tech" PHP/PostgreSQL application.
After a straightforward five-minute installation, you can ingest events
through API calls and immediately access a dashboard.

## tirreno is your product's security layer

* **SDKs & API** Integrate tirreno into any product with SDKs.
  Send events with full context in a few lines of code.
* **Built-in dashboard** Monitor and understand your product's
  security and risk events from a single interface.
* **Single user view** Analyze behaviour patterns, risk scores,
  and activity timelines for a specific entity.
* **Rule engine** Calculate risk scores automatically with preset
  rules or create your own customized for your product.
* **Review queue** Automatically suspend entities with risky events
  or flag them for manual review through threshold settings.
* **Field audit trail** Track modifications to important fields,
  including what changed and when to streamline audit and compliance.
* **Blacklist**: Block risky activity from users or agents before it
  reaches your system or product.

## Use cases

* **Threat hunting and forensic analysis**: Monitor your applications
  and centralise user activity in a single tool.
* **Account protection**: Identify suspicious logins to prevent
  unauthorised access to privileged information in your system.
* **AI runtime security**: Detect progressive jailbreaks that unfold
  across turns, sessions, and days.
* **On-premises fraud prevention**: Define normal behaviour for your
  clients or merchants, and review unusual accounts.
* **Agentic AI security**: Monitor agent activity before it reaches
  your applications, or systems, and detect and block suspicious
  behaviour.
* **Compliance monitoring**: Meet regulatory requirements for monitoring
  user accounts.

## Built for

* **Self-hosted, internal and legacy apps**: Embed a security layer that
  adds audit trails, protects user accounts from takeover, detects cyber
  threats, and monitors insider threats.
* **Mission-critical applications**: Protect sensitive applications, even
  in air-gapped deployments.
* **Industrial control systems (ICS) and command & control (C2)**: Protect
  operational technology, command systems, and critical infrastructure
  platforms from unauthorized access and malicious commands.
* **Autonomous systems**: Track every command and action taken by
  autonomous systems or their operators, and detect unauthorized or
  anomalous behavior.
* **SaaS**: Prevent cross-tenant data leakage, privilege escalation,
  data exfiltration, and business logic abuse.
* **Non-human identities (NHIs)**: Monitor service accounts, API keys,
  and bot behaviour, and detect compromised machine identities.
* **API-first applications**: Protect against abuse, rate-limiting
  bypasses, scraping, and unauthorized access.
* **Gen-AI applications**: Monitor how users and agents interact with
  LLM-powered features, and detect misuse.

## Live demo

Check out the live demo at [play.tirreno.com](https://play.tirreno.com) (*admin/tirreno*).

## Requirements

* **PHP**: Version 8.0 to 8.3
* **PostgreSQL**: Version 14 or greater
* **PHP extensions**: `PDO_PGSQL`, `cURL`
* **HTTP web server**: `Apache` with `mod_rewrite` and `mod_headers` enabled
* **Operating system**: A Unix-like system is recommended
* **Minimum hardware requirements**:
  * **PostgreSQL**: 512 MB RAM (4 GB recommended)
  * **Application**: 128 MB RAM (1 GB recommended)
  * **Storage**: Approximately 3 GB PostgreSQL storage per 1 million events

## Docker-based installation

To run tirreno within a Docker container you may use command below:

```bash
curl -sL tirreno.com/t.yml | docker compose -f - up -d
```
Continue with step 4 of [Quickstart](#quickstart-install).

## Quickstart install
1. [Download](https://www.tirreno.com/download/) the latest version of tirreno (ZIP file).
2. Extract the tirreno-master.zip file to the location where you want it installed on your web server.
3. Navigate to `http://localhost:8585/install/index.php` in a browser to launch the installation process.
4. After the successful installation, delete the `install/` directory and its contents.
5. Navigate to `http://localhost:8585/signup/` in a browser to create an administrator account.
6. For cron job setup, insert the following schedule (every 10 minutes) expression with the `crontab -e` command or by editing the `/var/spool/cron/your-web-server` file:

```
*/10 * * * * /usr/bin/php /absolute/path/to/tirreno/index.php /cron
```

## Via Composer and Packagist (optional)

tirreno is published at Packagist and could be installed with Composer:

```
composer create-project tirreno/tirreno
```

or could be pulled into an existing project:

```
composer require tirreno/tirreno
```

## SDKs

* [PHP](https://github.com/tirrenotechnologies/tirreno-php-tracker)
* [Python](https://github.com/tirrenotechnologies/tirreno-python-tracker)
* [NodeJS](https://github.com/tirrenotechnologies/tirreno-nodejs-tracker)
* [WordPress](https://github.com/tirrenotechnologies/tirreno-wordpress-tracker)

## Documentation

See the [User guide](https://github.com/tirrenotechnologies/OPERATOR.md) for details on how to use tirreno, [Developers documentation](https://github.com/tirrenotechnologies/DEVELOPMENT.md) to customize your integration, [Admin documentation](https://github.com/tirrenotechnologies/ADMIN.md) for installation, maintenance and updates.

## API reference

`tirreno('...')` is tirreno's built-in [API](https://github.com/tirrenotechnologies/API.md). It gives your own code the same building blocks the console uses: the current request and page, the ingested data, the rule engine, the tirreno('queries') builder, logging, and utilities. Use it to customize tirreno. The examples below show custom sections built with this API.

### Example: LLM bots

* [llm-bots.example.php](https://github.com/tirrenotechnologies/tirreno/blob/master/assets/pages/llm-bots.example.php)
* [llm-bots.example.html](https://github.com/tirrenotechnologies/tirreno/blob/master/assets/pages/views/llm-bots.example.html)

### Example: Risk users

* [risk-users.example.php](https://github.com/tirrenotechnologies/tirreno/blob/master/assets/pages/risk-users.example.php)
* [risk-users.example.html](https://github.com/tirrenotechnologies/tirreno/blob/master/assets/pages/views/risk-users.example.html)

## About

[tirreno](https://www.tirreno.com) is a free, open-source framework for in-application security.

We solve real people's challenges through love in *ascétique* code and open technologies. tirreno is not VC-motivated. Our inspiration comes from the daily threats posed by organized cybercriminals, driving us to reimagine the place of security in modern organizations.

## Why the name tirreno?

Tyrrhenian people may have lived in Tuscany and eastern Switzerland as far back as 800 BC. The term "Tyrrhenian" became more commonly associated with the Etruscans, and it is from them that the Tyrrhenian Sea derives its name, which is still in use today.

According to historical sources, Tyrrhenian people were the first to use trumpets for signaling about coming threats, which was later adopted by Greek and Roman military forces.

While working on the logo, we conducted our own historical study and traced mentions of 'tirreno' back to the 15th-century printed edition of the Vulgate (the Latin Bible). We kept it lowercase to stay true to the original — quite literally, by the book.

## Links

* [Website](https://www.tirreno.com)
* [Live demo](https://play.tirreno.com)
* [Admin documentation](https://github.com/tirrenotechnologies/ADMIN.md)
* [Developers documentation](https://github.com/tirrenotechnologies/DEVELOPMENT.md)
* [Operator guide](https://github.com/tirrenotechnologies/OPERATOR.md)
* [API reference](https://github.com/tirrenotechnologies/API.md)
* [Event schema](https://github.com/tirrenotechnologies/EVENT_SCHEMA.md)
* [Resource center](https://www.tirreno.com/bat/)
* [Docker Hub](https://hub.docker.com/r/tirreno/tirreno)
* [Packagist](https://packagist.org/packages/tirreno/tirreno)
* [Mattermost community](https://chat.tirreno.com)

## Reporting a security issue

If you've found a security-related issue with tirreno, please email security@tirreno.com. Submitting the issue on GitHub exposes the vulnerability to the public, making it easy to exploit. We will publicly disclose the security issue after it has been resolved.

After receiving a report, tirreno will take the following steps:

* Confirm that the report has been received and is being addressed.
* Attempt to reproduce the problem and confirm the vulnerability.
* Release new versions of all the affected packages.
* Announce the problem prominently in the release notes.
* If requested, give credit to the reporter.

## License

This program is free software: you can redistribute it and/or modify it under the terms of the GNU Affero General Public License (AGPL) as published by the Free Software Foundation version 3.

The name "tirreno" is a registered trademark of tirreno technologies sàrl, and tirreno technologies sàrl hereby declines to grant a trademark license to "tirreno" pursuant to the GNU Affero General Public License version 3 Section 7(e), without a separate agreement with tirreno technologies sàrl.

This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See GNU Affero General Public License for more details.

You should have received a copy of the GNU Affero General Public License along with this program. If not, see [GNU Affero General Public License v3](https://www.gnu.org/licenses/agpl-3.0.txt).

## Authors

tirreno Copyright (C) 2026 tirreno technologies sàrl, Vaud, Switzerland. (License AGPLv3)

't'