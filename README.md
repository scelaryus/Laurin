# Laurin - Interview Platform

A comprehensive Laravel-based interview platform that enables real-time video interviews, matchmaking, and interview management with advanced features like chat, question banks, and performance analytics.

## Features

### Core Functionality
- **Interview Management**: Create, schedule, and manage interviews between interviewers and interviewees
- **Real-time Video Calls**: WebRTC-based video calling for live interviews
- **Matchmaking System**: Automated matching of interviewers and interviewees based on interview fields
- **Public Interview Rooms**: Create public rooms with join codes for flexible interview sessions
- **Chat System**: Real-time chat functionality for both private interviews and public rooms
- **Question Bank**: Comprehensive question management system with multiple categories
- **Interview Results**: Track and analyze interview performance with detailed analytics
- **User Profiles**: Complete user profile management with achievements
- **Interview Invitations**: Send and manage interview invitations via tokens

### Advanced Features
- **Performance Analytics**: Track performance trends and generate detailed reports
- **Feedback System**: Submit and view feedback for answers and overall interviews
- **Role Switching**: Switch between interviewer and interviewee roles in public rooms
- **Round-based Interviews**: Support for multiple rounds in public interview rooms
- **Broadcasting**: Real-time event broadcasting using Laravel Echo and Pusher
- **Session Management**: Track interview sessions with activity monitoring

## Requirements

- PHP >= 8.2
- Composer
- Node.js >= 18.x and npm
- SQLite (default) or MySQL/PostgreSQL
- Pusher account (for real-time features)

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd Laurin
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Configure environment variables**
   Edit `.env` and set:
   - Database configuration
   - `PUSHER_APP_ID`, `PUSHER_APP_KEY`, `PUSHER_APP_SECRET`, `PUSHER_APP_CLUSTER`
   - `BROADCAST_DRIVER=pusher`

6. **Database setup**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. **Build assets**
   ```bash
   npm run build
   # or for development
   npm run dev
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

   Or use the combined dev script:
   ```bash
   composer run dev
   ```
   This starts the server, queue worker, logs, and Vite in parallel.

## Configuration

### Broadcasting Setup

The application uses Pusher for real-time broadcasting. Configure your Pusher credentials in `.env`:

```env
BROADCAST_DRIVER=pusher
PUSHER_APP_ID=your_app_id
PUSHER_APP_KEY=your_app_key
PUSHER_APP_SECRET=your_app_secret
PUSHER_APP_CLUSTER=your_cluster
```

### Database

By default, the application uses SQLite. To use MySQL or PostgreSQL, update your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laurin
DB_USERNAME=root
DB_PASSWORD=
```

## Usage

### Default Test User

After seeding, you can log in with:
- **Email**: `test@example.com`
- **Password**: `password`

### Creating Interviews

1. Navigate to the interviews section
2. Create a new interview and select an interview field
3. Invite an interviewee or use the matchmaking system
4. Start the interview when ready

### Matchmaking

1. Go to the matchmaking form
2. Select your interview field and preferences
3. Join the queue
4. Get automatically matched with a partner

### Public Interview Rooms

1. Create a public room
2. Share the join code with participants
3. Start rounds and switch roles as needed
4. View results after completion

## Project Structure

```
Laurin/
├── app/
│   ├── Console/Commands/      # Artisan commands
│   ├── Events/                # Event classes
│   ├── Http/Controllers/      # Application controllers
│   ├── Models/                # Eloquent models
│   └── Providers/             # Service providers
├── database/
│   ├── migrations/            # Database migrations
│   └── seeders/               # Database seeders
├── resources/
│   ├── css/                   # Stylesheets
│   ├── js/                    # JavaScript files
│   └── views/                 # Blade templates
├── routes/
│   ├── web.php                # Web routes
│   ├── auth.php               # Authentication routes
│   └── channels.php           # Broadcasting channels
├── public/                    # Public assets
└── tests/                     # Test files
```

## Technologies

- **Backend**: Laravel 12.x
- **Frontend**: 
  - Blade templates
  - Alpine.js
  - Tailwind CSS
  - Vite
- **Real-time**: 
  - Laravel Echo
  - Pusher
  - WebRTC (Simple Peer)
- **Database**: SQLite/MySQL/PostgreSQL
- **Testing**: PHPUnit

## Development

### Running Tests
```bash
composer run test
# or
php artisan test
```

### Code Formatting
```bash
./vendor/bin/pint
```

### Queue Worker
For production or when testing queue jobs:
```bash
php artisan queue:work
```

## API Endpoints

### Interview Routes
- `GET /interviews` - List interviews
- `POST /interviews` - Create interview
- `GET /interviews/{id}` - Show interview
- `POST /interviews/{id}/start` - Start interview
- `POST /interviews/{id}/complete` - Complete interview

### Video Call Routes
- `GET /interviews/{id}/video-call` - Join video call
- `POST /interviews/{id}/signal` - Send WebRTC signal
- `GET /interviews/{id}/participants` - Get participants

### Chat Routes
- `POST /interviews/{id}/chat/send` - Send message
- `GET /interviews/{id}/chat/messages` - Get messages
- `DELETE /interviews/{id}/chat/clear` - Clear messages

### Matchmaking Routes
- `GET /matchmaking/form` - Show matchmaking form
- `POST /matchmaking/join` - Join matchmaking queue
- `GET /matchmaking/status` - Check matchmaking status
- `DELETE /matchmaking/leave` - Leave queue

### Public Rooms Routes
- `GET /public-rooms` - List public rooms
- `POST /public-rooms` - Create public room
- `GET /public-rooms/{id}` - Show public room
- `POST /public-rooms/join` - Join by code

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add some amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Support

For issues, questions, or contributions, please open an issue on the repository.
