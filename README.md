# JugAuth System Vulnerable Pentesting Lab🧩

> ⚠️ **Intentionally vulnerable lab.** JugAuth was built for web pentest training, with security flaws inserted on purpose. Do not reuse this code in production, do not host it on a public server without isolation, and only test it against instances you own or are authorized to attack.

## About the project

JugAuth is a simple authentication app, built in plain PHP with MySQL, with three features: user registration, login, and password change. Behind an ordinary-looking interface, the system hides logic and implementation flaws typical of real-world applications, so that people training for pentest can practice finding and exploiting them in a controlled environment.

## The flaw: "I can't log in with the password I just created"

A behavior that tends to confuse first-time testers of JugAuth:

1. You go to `/register` and create an account, for example `username: student01`, `password: Training@2024`.
2. The system responds with `"Registration successful"`.
3. You go to `/login` and type the exact same username and password.
4. The system responds with `"Login failed"`.

The password is correct, the account exists, and yet login never works with the "correct" credentials. This isn't a typo on your part, it's the central flaw of the lab.

## Challenge objective

Find a way to authenticate even without being able to log in normally, reach the authenticated area (`/`), access `/change-password`, and change the password successfully. A successful password change redirects to `/login` and reveals a flag in the format `FLAG{...}`.

You don't need to know anyone's real password to complete the challenge.

## Installation

### Prerequisites
- PHP 8+
- MySQL or MariaDB

### Steps

1. Clone the repository.
2. Copy the example environment file:
   ```bash
   cp .env.example .env
   ```
3. Fill in `.env` with your database credentials:
   ```env
   DB_HOST=localhost
   DB_USER=your_user
   DB_PASS=your_password
   DB_NAME=jugauth
   ```
4. Import the schema:
   ```bash
   mysql -u your_user -p < database/schema.sql
   ```
5. Start PHP's built-in server from the project root:
   ```bash
   php -S localhost:8000 -t .
   ```
6. Go to `http://localhost:8000/`

## Project structure

```
JugAuth/
├── Assets/            # CSS and JS for the views
├── Controllers/       # AuthController, ViewController
├── Models/            # User.php (database access)
├── Views/             # login, register, change-password, home
├── database/
│   └── schema.sql
├── .env.example
├── autoload.php
└── index.php
```

## Warning: proceed only if you want the solution

The section below explains the technical cause of the login flaw and a path to bypass it. If you want to try solving the challenge on your own first, stop reading here.

---

```
███████████████████████████████████████████████████████████
█                                                         █
█   ⚠️  SPOILER AHEAD — CHALLENGE SOLUTION                █
█   From here on, the README explains the cause of the    █
█   flaw and how to bypass it. Don't continue if you want █
█   to solve the lab without help.                        █
█                                                         █
███████████████████████████████████████████████████████████
```

### Root cause

Registration correctly hashes the password with `password_hash()`, using the bcrypt algorithm (hash with a `$2y$` prefix). The problem is in login verification: instead of using `password_verify()`, the comparison between the submitted password and the hash stored in the database is done with a loose comparison operator (`==`), something like:

```php
if ($password == $user['password']) {
    // authenticated
}
```

This explains why the correct password never authenticates: the plain-text value sent never equals, byte for byte, the hash stored in the database. The check is comparing two things of a different nature (plain-text password vs. hash), so no legitimate password ever gets through.

### Why this opens a gap: PHP Type Juggling

PHP's `==` operator, when comparing two strings that "look like" numbers, converts both to numbers before comparing. This is known as **type juggling**. Hashes from algorithms like MD5 or SHA1 that start with `0e` followed only by digits are interpreted by PHP as scientific notation, and all of them evaluate to `0`. Classic examples of "magic hashes":

- `md5("240610708")` → `0e462097431906509019562988736854`
- `md5("QNKCDZO")` → `0e830400451993494058024219903391`

If at some point in the flow (for example, in an earlier version of the password hash, in a session token, or in any comparison that uses `==` between two values that can take this format) two "0e..." values are compared against each other, PHP treats them as `0 == 0`, returning true even though the original strings are completely different.

The security lesson behind the challenge is twofold:
1. Never compare passwords or hashes with `==`. Always use `password_verify()` for passwords, and `hash_equals()` to compare hashes or tokens in general, since that function compares in constant time and is not subject to type conversion.
2. Never use MD5 or SHA1 alone for passwords. They're too fast (making brute force easier) and, combined with `==`, they create the magic hash gap above.

### Exploitation path

With the login check using `==` instead of `password_verify()`, the general tactic is to find a pair of values that PHP evaluates as numerically equal, even though they are literally different, and submit that value in place of the real password. Depending on exactly what the stored hash is and how the comparison is built in `AuthController`, this could mean:
- submitting a value that also results in "0e" + digits, making it `0 == 0`;
- or, if the comparison is `0 == "non_numeric_string"`, simply submitting `0`, since PHP converts the non-numeric string to `0` before comparing.

I recommend reviewing your project's `AuthController::login()` to confirm exactly which comparison is being made (`password == hash`, `hash == password`, against which column), since that changes which specific payload works. If you'd like, send me that file and I'll refine this section with the exact step-by-step, including a sample `POST /login` request that completes the bypass.