# YUSUF DESIGN

A local PHP portfolio and brand management prototype for one freelance designer. Visitors can browse six sample studies and request a quote. A private room handles the quote, a simulated deposit, kit reviews, revisions and final delivery.

## Quick start

Use PHP 8.1 or newer with pdo_mysql, mbstring, session and zip. Start a local MySQL or MariaDB instance. The default settings target a local XAMPP installation. Use an empty database dedicated to this project.

1. Extract the project. In a terminal, enter the folder containing this README.
2. Confirm the PHP extensions are enabled with `php -m`. Enable missing extensions in the active php.ini and restart PHP.
3. Run `php -S 127.0.0.1:8000 -t public`. Open http://127.0.0.1:8000/ on the same computer.
4. Create the single designer account using a local demo address and a unique password of 10–72 bytes. No default studio password is supplied. The installer runs locally once and creates the tables and six sample works.
5. Sign in as designer. Open a separate private window in the same browser to work as the client. Reload the room in each window after actions in the other.

For Windows with XAMPP, start MySQL and launch the server from the project directory with `C:\xampp\php\php.exe -S 127.0.0.1:8000 -t public`. If using Apache for a local demo, extract to `C:\xampp\htdocs\yusuf-design`, start Apache and MySQL, and open http://localhost/yusuf-design/public/. Use the command-line server if Apache has custom overrides or routing. Keep the machine-local demo off the public internet.

## Database

The Store class reads operating system environment variables. Local defaults are listed below.

| Setting | Local default |
| --- | --- |
| YD_HOST | 127.0.0.1 |
| YD_PORT | 3306 |
| YD_DB | yusuf_design |
| YD_USER | root |
| YD_PASS | empty |

If your local administrator has a password, set the environment values in your shell before starting PHP. Never commit credentials. If the database account lacks database-creation rights, create an empty database in advance and give that account permission to create and use the tables. Do not run the installer in an existing unrelated database. The schema is in app/schema.sql. The installer loads it automatically.

## Walkthrough

1. Use the client window to select Packaging, open Dune Coffee and choose Use as inspiration. Submit a name, test email and brief. Save the reference and private key immediately. They are the only client sign-in details.
2. On the designer desk, select the new job, set a USD 25 deposit and enter the scope, full fee and timing. The stage becomes Quoted.
3. In the client room, try a decline, then approve the simulated deposit. No real payment, card data or external account is involved.
4. In the designer room, enter two different colours and a typeface. Save the kit and send a review note.
5. Request a revision in the client room. Edit the active kit, send it for review again and approve the revision as the client.
6. As the designer, attach a small, valid ZIP of up to 1 MiB. As the client, download the archive. Use only trusted demonstration files.
7. Test sign-out and return through Track project with the saved pair. The designer can add, hide and edit studies through Designer desk.

## Testing and scope

Run `php tests/unit.php` from the repository root. The 13 checks do not require a database. Use tests/walkthrough.md for browser checks.

The local run used PHP 8.4.27, MariaDB 11.8.9 and Chromium 156 on Linux. The Windows instructions are a proposed local setup. The prototype has one designer, one current project per client session, six built-in cover options, one current kit and one final ZIP per job. No email, real payment, key recovery, archive malware scanning or production hosting is included. Use sample data only. Keep the public document root at public. This repository contains no customer data or database dump.
