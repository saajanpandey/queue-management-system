# Queue Management System

A Laravel-based queue management system

## Prerequisites

- PHP >= 8.1
- Composer
- Postgres (or another supported database)
- Node.js & npm

## Setup Steps

1. **Clone the repository**

    ```bash
    git clone https://github.com/saajanpandey/queue-management-system.git
    cd queue-management-system
    ```

2. **Install PHP dependencies**

    ```bash
    composer install
    ```

3. **Create the environment file**

    ```bash
    cp .env.example .env
    ```

4. **Generate the application key**

    ```bash
    php artisan key:generate
    ```

5. **Configure the database**

    Open the `.env` file and update the database settings:

    ```env
    DB_CONNECTION=postgres
    DB_HOST=localhost
    DB_PORT=5432
    DB_DATABASE=your_database_name
    DB_USERNAME=your_database_user
    DB_PASSWORD=your_database_password
    ```

6. **Run database migrations**

    ```bash
    php artisan migrate
    ```

7. **Seed the database**

    ```bash
    php artisan db:seed
    ```

8. **Install frontend dependencies**

    ```bash
    npm install
    npm run build
    ```

9. **Start the development server**

    ```bash
    php artisan serve
    ```

    The application will be available at `http://localhost:8000`.

## Useful Commands

- Clear and re-seed the database:

    ```bash
    php artisan migrate:fresh --seed
    ```

## Staff Login Details

- Email: staff@example.com
- Password : password

## Assumptions

- After the ticket is created by the customer, the staff is only allowed to call the customer or skip the customer.
- If the staff call the customer, they should not be able to skip the customer.
- If they skip the customer, they are only allowed to call them back.
- Learning about broadcasting using Laravel Reverb.
- Created Event which can be used for broadcasting when ticket is updated.

## Unfinished Parts

- Was not able to add broadcasting to the frontend.
