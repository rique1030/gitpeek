# Git-Peek

<p align="center">
  <img src="public/images/general-data-background.jpg" width="400" alt="Git Peek Banner">
</p>


## About Git-Peek

Analyze GitHub repositories at a glance. Git-Peek provides detailed information on repository activity, popularity, technical stack, and more. Just enter a repository name and get a full report.

This project is built with the Laravel framework.

## Features

*   **Repository Analysis:** Get a comprehensive overview of any public GitHub repository.
*   **Key Metrics:** View statistics on stars, forks, watchers, and subscribers.
*   **Activity Tracking:** See recent commit activity, pull request counts, and contributor numbers.
*   **Technical Details:** Understand the languages used, license, and repository size.

## Installation

1.  Clone the repository: `git clone https://github.com/your-username/git-peek.git`
2.  Install dependencies: `composer install` and `npm install`
3.  Create your environment file: `cp .env.example .env`
4.  Generate an application key: `php artisan key:generate`
5.  Create a personal access token on GitHub and add it to your `.env` file:
    `GIT_TOKEN=your-github-token`
6.  Start the development server: `npm run dev`

## Usage

Once the application is running, open your web browser and navigate to the provided local URL. Enter a GitHub repository in the format `owner/repository` (e.g., `laravel/laravel`) and click "Fetch".

## Contributing

Contributions are welcome! Please feel free to submit a pull request.

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).