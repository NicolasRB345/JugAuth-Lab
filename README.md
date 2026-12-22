# JugAuth System Vulnerable Pentesting Lab🧩

> ⚠️ **Intentionally vulnerable lab.** JugAuth was built for web pentest training, with security flaws inserted on purpose. Do not reuse this code in production, do not host it on a public server without isolation, and only test it against instances you own or are authorized to attack.

## About the project

JugAuth is a simple authentication app, built in plain PHP with MySQL, with three features: user registration, login, and password change. Behind an ordinary-looking interface, the system hides logic and implementation flaws typical of real-world applications, so that people training for pentest can practice finding and exploiting them in a controlled environment. BUT, there are not only security failures... But also a proposital backend logic failure which you are able to explore! 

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