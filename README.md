# CopyForward Publishing: Library & Charity Donation Platform

A full-stack web application where members browse and download library titles, comment on them, and donate to charities. Authors add titles, and admins manage users, charities and committees. Built for COMP 353 (Databases) at Concordia University.

**Stack:** PHP (PDO) · MySQL · HTML / CSS / JavaScript

## Features

**Accounts and security**
- Sign-up and login with hashed passwords (`password_hash` / `password_verify`)
- Three roles with their own dashboards: **member**, **author** and **admin**
- Members can request to become authors; admins approve the request

**Members**
- Browse the library of titles, download them and leave comments
- Donate to charities and view their donation history
- Join committees and file reports (for example, plagiarism reports)

**Authors**
- Add new titles to the library from their own dashboard

**Admins**
- Create, edit and delete users, charities and committees
- Review author requests and promote members to authors

## Database

17 tables in MySQL, including members, authors, books, charities, donations, committees, comments, downloads, reports and plagiarism status. The full schema is in [`sql/new_schema3.sql`](COMP-353-project-main/sql/new_schema3.sql) and sample data is in [`sql/insert.sql`](COMP-353-project-main/sql/insert.sql).

## Running it locally

1. Install [XAMPP](https://www.apachefriends.org/) (or any PHP 8 + MySQL stack) and start Apache and MySQL.
2. Create a database and import `sql/new_schema3.sql`, then `sql/insert.sql`.
3. Copy the `COMP-353-project-main` folder into `htdocs/`.
4. Set your own database name and credentials in `COMP-353-project-main/database/config.php`. Do not commit real passwords.
5. Open `http://localhost/<folder-name>/` in your browser.

The sample accounts in `sql/insert.sql` include one admin, one author and two members. Their shared test password is noted in that file.

## Project structure

```
COMP-353-project-main/
  index.php             Landing page
  login/                Sign-up, login, admin login
  member/               Member dashboard and actions (donate, comment, download, committees, reports)
  author/               Author dashboard and title submission
  admin_dashboard/      User, charity and committee management
  library/              Title listing
  database/config.php   Database connection (PDO)
  sql/                  Schema and sample data
  css/, js/, Images/    Front-end assets
```
