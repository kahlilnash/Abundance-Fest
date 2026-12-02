# Abundance Fest

A full-stack festival web application built with **PHP**, **MySQL**, **HTML**, and **CSS**. The platform manages event details, ticket purchasing, donations, and community participation sign-ups.

## Features
* **Event Lineup & Schedule (`lineup.php`, `schedule.php`):** Dynamic pages showcasing festival performers, speakers, and event timings.
* **Ticketing & Checkout (`tickets.php`, `ticket-payment.php`, `create-payment.php`):** Ticket selection and payment processing workflows.
* **Donations (`donate.php`, `donation.php`):** Dedicated contribution pages to support the event.
* **Get Involved (`perform.php`, `teach_speak.php`, `vend.php`, `volunteer.php`):** Application forms for performers, speakers, vendors, and volunteers.
* **Modular Architecture (`includes/`, `models/`):** Separates reusable layout components (headers, footers, navigation) from database and backend logic.

## Tech Stack
* **Front-End:** HTML5, CSS3 (`style.css`)
* **Back-End:** PHP
* **Database:** MySQL

## Local Setup
1. Clone this repository into your local server directory (such as MAMP `htdocs` or XAMPP `htdocs`):
   ```bash
   git clone https://github.com
   ```
2. Start your local Apache and MySQL servers.
3. Configure your database connection inside the `models/` directory.
4. Open `http://localhost/Abundance-Fest/` in your browser.
