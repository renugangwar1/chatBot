# Chat App

A web chat app built with Laravel. People can message each other privately or in groups, share files and see who is online.

## Features

- Private and group chats
- File sharing, up to 10 MB per file
- Unread message counts for people and groups
- Online status and last seen time
- Create, edit and delete groups
- Profile photos

## Built with

- PHP 8.1+ and Laravel 10
- MySQL
- Blade and jQuery

## Setup

You need PHP 8.1 or newer, Composer and MySQL.

1. Get the code and install the packages:

   ```bash
   git clone https://github.com/renugangwar1/chatBot.git
   cd chatBot
   composer install
   ```

2. Create your settings file and app key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Create an empty MySQL database, then set its name and login in `.env`:

   ```env
   DB_DATABASE=chat_app
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Create the tables and make shared files visible:

   ```bash
   php artisan migrate
   php artisan storage:link
   ```

5. Start the app and open <http://127.0.0.1:8000/login>:

   ```bash
   php artisan serve
   ```

Register two accounts and log in to each in a different browser to try a conversation.

## How it works

The page asks the server for new messages every 3 seconds, and for online status and unread counts every 5 seconds. There is no WebSocket server to run.

Only the person who created a group can delete it.
