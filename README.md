# AI-Assisted Inventory Management System

> **An initial exploration into building AI-assisted web applications using natural language processing.**

This project demonstrates how to integrate AI language models into a web application to automate inventory and asset management through conversational interfaces. It's a proof-of-concept that shows the potential of AI-driven database manipulation and business logic execution.

---

## 📋 Table of Contents

- [Project Overview](#project-overview)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [System Architecture](#system-architecture)
- [Project Structure](#project-structure)
- [Prerequisites](#prerequisites)
- [Installation & Setup](#installation--setup)
- [Configuration](#configuration)
- [Running the Application](#running-the-application)
- [Usage Guide](#usage-guide)
- [AI Integration Details](#ai-integration-details)
- [Database Schema](#database-schema)
- [Troubleshooting](#troubleshooting)
- [Future Enhancements](#future-enhancements)
- [Learning Outcomes](#learning-outcomes)

---

## 🎯 Project Overview

This project explores the intersection of AI and web development by building an **AI-assisted inventory management system**. Instead of traditional UI forms, users interact with the system through natural language commands, which are processed by AI language models (Gemini, GPT, or Llama via OpenRouter).

The system intelligently converts natural language requests into structured database operations, enabling:
- **Asset Assignment**: Assign devices/assets to employees using conversational commands
- **Inventory Tracking**: View unassigned assets and inventory items
- **Damage Reporting**: Mark assets as damaged using simple text commands
- **Employee Asset Lookup**: Query what assets each employee has

This is an **initial learning project** demonstrating core concepts for building AI-assisted applications.

---

## ✨ Features

### Core Features

1. **AI-Powered Natural Language Chat Interface**
   - Conversational asset management without traditional forms
   - Support for multiple AI models with automatic fallback
   - Real-time error handling and user feedback

2. **Asset Management System**
   - Assign assets to employees with `"Assign a laptop to John"`
   - View unassigned/available assets
   - Mark assets as damaged
   - Track which assets are assigned to which employees

3. **Inventory Item Management**
   - Track inventory items by category (Electronics, Clothing, Furniture, etc.)
   - Monitor stock status (In Stock, Low Stock, Out of Stock)
   - Store images for inventory items
   - Categorize by SKU and pricing

4. **Employee Management**
   - Create and manage employee records
   - Track asset assignments per employee
   - View asset history and assignments

5. **Multi-Model AI Support**
   - **Gemini API**: Direct integration with Google's Gemini models
   - **OpenRouter**: Gateway to multiple AI providers (Gemini, GPT, Llama, Claude, etc.)
   - Automatic model fallback on rate-limiting or unavailability
   - Configurable backoff strategies for API resilience

6. **Dual AI Processing Strategies**
   - **GeminiService**: Native Gemini API with model fallback
   - **OpenRouterService**: Unified interface to multiple LLM backends
   - Intelligent intent parsing with JSON function calling

---

## 🛠️ Tech Stack

### Backend
- **Framework**: Laravel 13.x
- **PHP**: 8.3+
- **Database**: SQLite (development) / PostgreSQL/MySQL (production)
- **API Integration**: Gemini, OpenRouter

### Frontend
- **JavaScript Framework**: Vue.js (via Vite)
- **Styling**: Tailwind CSS 4.0
- **Build Tool**: Vite
- **Task Runner**: Composer, npm

### Development Tools
- **Testing**: PHPUnit 12.5+
- **Code Quality**: Laravel Pint
- **Live Reload**: Laravel Vite Plugin
- **Queue System**: Laravel Queues
- **Logging**: Monolog (via Laravel Pail)

### APIs & Services
- Google Gemini API
- OpenRouter API

---

## 🏗️ System Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                      USER INTERFACE                         │
│                   (Chat Interface)                          │
└─────────────────┬───────────────────────────────────────────┘
                  │ Natural Language Input
                  │ (e.g., "Assign laptop to John")
                  │
┌─────────────────▼───────────────────────────────────────────┐
│                   LARAVEL BACKEND                           │
│  ┌──────────────────────────────────────────────────────┐   │
│  │  ChatController                                      │   │
│  │  - Receives user message                             │   │
│  │  - Orchestrates AI processing                        │   │
│  └──────────────────────────────────────────────────────┘   │
│  ┌──────────────────────────────────────────────────────┐   │
│  │  OpenRouterService / GeminiService                   │   │
│  │  - Sends prompt to AI model                          │   │
│  │  - Parses JSON response                              │   │
│  │  - Handles rate limiting & fallback                  │   │
│  └──────────────────────────────────────────────────────┘   │
│  ┌──────────────────────────────────────────────────────┐   │
│  │  AssetService                                        │   │
│  │  - Dispatches function calls                         │   │
│  │  - Executes database operations                      │   │
│  │  - Returns formatted results                         │   │
│  └──────────────────────────────────────────────────────┘   │
└─────────────────┬───────────────────────────────────────────┘
                  │ JSON Response
                  │
┌─────────────────▼───────────────────────────────────────────┐
│              DATABASE & MODELS                              │
│  - Assets / Employees / InventoryItems / Users             │
└─────────────────────────────────────────────────────────────┘
```

### Data Flow

1. **Input**: User types a natural language message in the chat interface
2. **AI Processing**: Message is sent to OpenRouter or Gemini API
3. **Intent Parsing**: AI returns structured JSON with function name and arguments
4. **Validation**: System validates the parsed intent
5. **Execution**: AssetService executes the corresponding database operation
6. **Output**: Result is formatted and sent back to the frontend

---

## 📁 Project Structure

```
ai_inventory/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── ChatController.php         # Handles chat messages
│   │       ├── InventoryItemController.php # Inventory CRUD
│   │       └── Controller.php
│   ├── Models/
│   │   ├── User.php                       # User authentication
│   │   ├── Employee.php                   # Employee records
│   │   ├── Asset.php                      # Company assets
│   │   └── InventoryItem.php              # Inventory items
│   ├── Services/
│   │   ├── OpenRouterService.php          # Multi-model AI gateway
│   │   ├── GeminiService.php              # Native Gemini integration
│   │   └── AssetService.php               # Business logic dispatcher
│   └── Providers/
│       └── AppServiceProvider.php
├── routes/
│   └── web.php                            # Web routes
├── database/
│   ├── migrations/                        # Schema definitions
│   ├── factories/                         # Test data factories
│   └── seeders/                           # Database seeders
├── resources/
│   ├── views/
│   │   ├── chat/                          # Chat interface views
│   │   ├── inventory/                     # Inventory views
│   │   └── layouts/                       # Layout templates
│   ├── css/
│   │   └── app.css                        # Tailwind styles
│   └── js/
│       ├── app.js                         # Main app JS
│       └── bootstrap.js                   # Bootstrap configuration
├── config/                                # Configuration files
├── tests/                                 # PHPUnit tests
├── composer.json                          # PHP dependencies
├── package.json                           # NPM dependencies
├── vite.config.js                         # Vite configuration
├── phpunit.xml                            # PHPUnit configuration
└── README.md
```

---

## 📦 Prerequisites

- **PHP**: 8.3 or higher
- **Node.js**: 16+ (for npm)
- **Composer**: Latest version
- **Database**: SQLite, PostgreSQL, or MySQL
- **API Keys**:
  - Google Gemini API key (optional)
  - OpenRouter API key (optional, but recommended)

---

## 🚀 Installation & Setup

### 1. Clone the Repository

```bash
cd ~/Documents/projects
git clone <your-repo-url> ai_inventory
cd ai_inventory
```

### 2. Run the Automated Setup

Run the composer setup script which handles all configuration:

```bash
composer run setup
```

This script will automatically:
- Install PHP dependencies via composer
- Copy `.env.example` to `.env`
- Generate the application key
- Run database migrations
- Install npm dependencies
- Build frontend assets with Vite

### 3. Manual Alternative Setup (if needed)

```bash
# Install PHP dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Run migrations to create tables
php artisan migrate

# Install frontend dependencies
npm install

# Build frontend assets
npm run build
```

---

## ⚙️ Configuration

### Environment Variables

Edit `.env` file and set the following for AI integration:

```env
# Gemini API (optional - for direct Gemini integration)
GEMINI_API_KEY=your_gemini_api_key_here

# OpenRouter API (recommended - for multi-model support)
OPENROUTER_API_KEY=your_openrouter_api_key_here

# Database
DB_CONNECTION=sqlite
# or for PostgreSQL/MySQL:
# DB_CONNECTION=pgsql
# DB_HOST=localhost
# DB_DATABASE=ai_inventory
# DB_USERNAME=your_username
# DB_PASSWORD=your_password

# Mail (if needed)
MAIL_FROM_ADDRESS=noreply@example.com
```

### Getting API Keys

#### Google Gemini API
1. Go to [Google AI Studio](https://makersuite.google.com/app/apikey)
2. Click "Create API Key"
3. Copy the key to `.env` as `GEMINI_API_KEY`

#### OpenRouter API
1. Visit [OpenRouter.ai](https://openrouter.ai)
2. Sign up and get your API key
3. Copy to `.env` as `OPENROUTER_API_KEY`

---

## 🎮 Running the Application

### Development Mode (Recommended)

Run the complete development environment with hot-reload:

```bash
composer run dev
```

This starts:
- **Laravel Server** on `http://localhost:8000`
- **Queue Listener** for async jobs
- **Log Viewer** (Pail) for real-time logs
- **Vite Dev Server** for frontend hot-reload

### Access Points

- **Application**: http://localhost:8000/
- **Chat Interface**: http://localhost:8000/chat

### Individual Commands

```bash
# Start Laravel development server only
php artisan serve

# Start Vite dev server (in another terminal)
npm run dev

# Run queue listener (for async jobs)
php artisan queue:listen

# View live logs
php artisan pail
```

### Production Build

```bash
# Build frontend assets
npm run build

# Serve with production settings
php artisan serve --env=production
```

---

## 💬 Usage Guide

### Chat Interface

The chat interface at `/chat` is the main entry point for interacting with the system.

#### Example Commands

**1. Assign an Asset to an Employee**
```
"Assign a laptop to John"
"Give Sarah a monitor"
"Please assign the Dell Latitude to Mike"
```

**2. View Unassigned Assets**
```
"What assets are available?"
"Show me unassigned assets"
"List all available items"
```

**3. View Employee's Assets**
```
"What assets does John have?"
"Show me Sarah's equipment"
"List assets for Mike"
```

**4. Mark Asset as Damaged**
```
"Mark asset 5 as damaged"
"Asset 3 is broken"
"Report asset ID 7 as damaged"
```

### How It Works

1. Type your command in natural language
2. The system sends it to the AI service
3. AI converts it to a structured function call
4. The function is executed against the database
5. Results are displayed in the chat

---

## 🤖 AI Integration Details

### Supported Functions

The AI can parse and execute these functions:

#### 1. `assign_asset`
Assigns an available asset to an employee.
- **Parameters**: `employee_name` (required), `asset_type` (required), `asset_name` (optional)
- **Example**: Assign a laptop named "Dell Latitude 5540" to "John Doe"

#### 2. `get_unassigned_assets`
Retrieves all available assets not currently assigned to anyone.
- **Parameters**: None required

#### 3. `mark_asset_damaged`
Marks a specific asset as damaged by its numeric ID.
- **Parameters**: `asset_id` (required, must be a number)

#### 4. `get_assets_by_employee`
Retrieves all assets assigned to a specific employee.
- **Parameters**: `employee_name` (required)

### AI Services

#### OpenRouterService
- **Support**: Multiple AI models (Gemini, GPT, Llama, Claude, etc.)
- **Fallback**: Automatic model switching on rate-limiting
- **Advantage**: More resilient, supports diverse models
- **Recommended**: For production use

#### GeminiService
- **Support**: Google Gemini models (2.0 Flash, 1.5 Flash, 1.5 Flash-8B)
- **Fallback**: Automatic downgrade on rate-limiting
- **Advantage**: Direct integration, no third-party gateway
- **Use Case**: When you specifically want Gemini models

### Intent Parsing

Both services:
1. Send the user message with a detailed system prompt
2. Request strictly formatted JSON output
3. Parse the JSON response
4. Validate function calls against allowed functions
5. Return structured data to the controller

### Error Handling

The system handles:
- **Missing Parameters**: Returns user-friendly error messages
- **Rate Limiting (429)**: Automatically waits and tries next model
- **Invalid Employees**: Suggests using exact names from database
- **Missing Assets**: Provides helpful feedback
- **API Failures**: Returns descriptive error messages

---

## 🗄️ Database Schema

### Users Table
```sql
- id
- name
- email
- password
- created_at, updated_at
```

### Employees Table
```sql
- id
- name
- email
- department
- created_at, updated_at
```

### Assets Table
```sql
- id
- name                (e.g., "Dell Latitude 5540")
- asset_type          (e.g., "laptop", "monitor")
- employee_id         (nullable - if unassigned)
- status              ("available", "assigned", "damaged")
- created_at, updated_at
```

### InventoryItems Table
```sql
- id
- name
- sku
- category
- description
- image
- quantity
- price
- status              ("in_stock", "low_stock", "out_of_stock")
- created_at, updated_at
```

---

## 🧪 Testing

### Run All Tests
```bash
composer run test
```

### Run Specific Test File
```bash
php artisan test tests/Feature/ExampleTest.php
```

### Run Tests with Coverage
```bash
php artisan test --coverage
```

---

## 🐛 Troubleshooting

### Issue: API Key Errors

**Problem**: `Missing API Key` or `Unauthorized` errors

**Solution**:
1. Verify your API key is correctly set in `.env`
2. Check that the key hasn't expired or been revoked
3. Ensure the API service is active and has quota remaining

### Issue: Database Migration Errors

**Problem**: `SQLSTATE` or migration errors

**Solution**:
```bash
# Reset the database
php artisan migrate:reset

# Re-run migrations
php artisan migrate
```

### Issue: Vite Build Errors

**Problem**: CSS or JavaScript not loading

**Solution**:
```bash
# Rebuild frontend assets
npm run build

# Clear cache
php artisan view:clear
php artisan cache:clear
```

### Issue: Natural Language Not Being Understood

**Problem**: AI returns error about missing parameters

**Solution**:
1. Be explicit about what you want (e.g., "Assign a laptop to John" instead of "Give John something")
2. Use proper employee names that exist in the database
3. Provide asset IDs as numbers when marking as damaged

### Issue: "Employee Not Found"

**Problem**: AI says employee doesn't exist

**Solution**:
1. First, create the employee via database seeder or admin interface
2. Use the exact employee name as stored in the database
3. Try `"Show me all employees"` to see available names

---

## 🔮 Future Enhancements

### Phase 2: Expanded AI Capabilities
- [ ] Multi-turn conversations with context tracking
- [ ] Assistant memory/chat history
- [ ] More complex asset queries (filter by category, date range, etc.)
- [ ] Approval workflows before executing commands

### Phase 3: Advanced Features
- [ ] Support for bulk operations via natural language
- [ ] Predictive analytics for inventory levels
- [ ] Automated reporting via AI-generated summaries
- [ ] Voice input/output for hands-free operation
- [ ] Mobile app with AI assistant

### Phase 4: Enterprise Features
- [ ] Role-based access control and permissions
- [ ] Audit trails for all AI-executed operations
- [ ] Integration with third-party inventory systems
- [ ] Custom AI function definitions per organization
- [ ] Advanced error recovery and transaction management

### Phase 5: ML & Optimization
- [ ] Fine-tuned models for domain-specific language
- [ ] Cost optimization across AI providers
- [ ] Local LLM support (Ollama, LLaMA, Mistral)
- [ ] Performance monitoring and analytics

---

## 📚 Learning Outcomes

This project demonstrates:

1. **AI Integration Patterns**
   - How to integrate LLM APIs into web applications
   - Intent parsing and function calling
   - Error handling and fallback strategies

2. **Natural Language Processing for Automation**
   - Converting user intents to database operations
   - Constraint-based prompt engineering
   - Multi-model support and resilience

3. **System Architecture**
   - Separation of concerns (Controller → Service → Model)
   - Dependency injection in Laravel
   - Service-to-service communication

4. **Full-Stack Development**
   - Laravel backend with API endpoints
   - Frontend interactivity with Vite
   - Real-time communication patterns

5. **Best Practices**
   - Configuration management
   - Error handling and validation
   - Logging and debugging
   - API integration patterns

---

## 📖 References & Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Google Gemini API Docs](https://ai.google.dev/docs)
- [OpenRouter Documentation](https://openrouter.ai/docs)
- [Tailwind CSS](https://tailwindcss.com)
- [Vite Documentation](https://vitejs.dev)

---

## 📝 License

This project is open source and available under the [MIT License](LICENSE).

---

## 🤝 Contributing

Contributions are welcome! This is a learning project, so feel free to:
- Report issues
- Suggest enhancements
- Submit pull requests
- Share your learnings

---

## 📧 Contact & Support

For questions or issues with this project, please reach out or open an issue in the repository.

---

**Happy coding and exploring AI-assisted web development! 🚀**

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
