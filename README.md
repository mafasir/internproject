# Intern Project

## Installation

1.  **Clone the repository:**
    ```bash
    git clone https://github.com/mafasir/internproject
    cd internproject
    ```

2.  **Install dependencies:**
    ```bash
    composer install
    ```

3.  **Set up the environment:**
    -   Create a copy of the `.env.example` file and rename it to `.env`:
        ```bash
        cp .env.example .env
        ```
    -   Generate an application key:
        ```bash
        php artisan key:generate
        ```

4.  **Database setup:**
    -   Configure your database connection in the `.env` file.
    -   Run migrations to create the database schema:
        ```bash
        php artisan migrate
        ```

## Running the application

To run the application locally, start the Laravel development server:
```bash
php artisan serve