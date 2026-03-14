# Website Preview Analyzer

A small developer tool that analyzes a website URL and extracts important metadata used for SEO and social media previews.

The application takes a website URL as input and returns metadata such as the page title, description, and Open Graph tags. These tags are commonly used when sharing links on platforms like Facebook, LinkedIn, or Twitter.

---

# Features

Current version (MVP) includes:

* URL validation
* Fetching website HTML
* Extracting metadata

  * Title
  * Meta description
  * Open Graph title
  * Open Graph description
  * Open Graph image
* Displaying results in a preview dashboard
* Simple API endpoint returning JSON

Future features may include:

* Website screenshot generation
* Twitter card preview
* Favicon detection
* SEO preview (Google search snippet)
* History of analyzed URLs
* Social media preview cards

---

# Tech Stack

Backend

* PHP
* Native PHP HTTP requests
* DOMDocument + XPath for HTML parsing

Frontend

* TypeScript
* Fetch API
* Simple HTML UI

---

# Project Structure

```
project-root
├── backend
│   ├── public
│   │   └── index.php
│   └── src
│       ├── Analyzer.php
│       └── Response.php
│
├── frontend
│   ├── index.html
│   └── src
│       ├── main.ts
│       ├── api.ts
│       └── types.ts
│
└── README.md
```

---

# API

## Endpoint

```
POST /
```

## Request

```json
{
  "url": "https://example.com"
}
```

## Response

```json
{
  "url": "https://example.com",
  "title": "Example Domain",
  "description": "Example description",
  "ogTitle": "Example OG Title",
  "ogDescription": "Example OG Description",
  "ogImage": "https://example.com/image.jpg"
}
```

---

# Running the Project

## 1. Start the PHP backend

Navigate to the backend public directory:

```
cd backend/public
```

Start the built-in PHP development server:

```
php -S localhost:8000
```

The API will now be available at:

```
http://localhost:8000
```

---

## 2. Run the frontend

Inside the frontend directory:

```
cd frontend
```

Install dependencies:

```
npm install
```

Start the development server:

```
npm run dev
```

Open the frontend in your browser and enter a website URL to analyze.

---

# License

MIT License
