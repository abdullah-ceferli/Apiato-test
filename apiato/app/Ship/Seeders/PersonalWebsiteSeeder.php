<?php

namespace App\Ship\Seeders;

use App\Containers\AppSection\Profile\Models\Profile;
use App\Containers\AppSection\Project\Models\Project;
use App\Containers\AppSection\Resume\Models\Skill;
use App\Containers\AppSection\Resume\Models\Experience;
use App\Containers\AppSection\Blog\Models\Category;
use App\Containers\AppSection\Blog\Models\Post;
use App\Containers\AppSection\Contact\Models\ContactMessage;
use App\Containers\AppSection\User\Models\User;
use App\Ship\Parents\Seeders\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Development fixtures. Re-running this seeder preserves existing edited records. */
final class PersonalWebsiteSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            \App\Containers\AppSection\Authorization\Data\Seeders\AuthorizationSeeder_1::class,
            \App\Containers\AppSection\Authorization\Data\Seeders\SuperAdminSeeder_2::class,
        ]);
        $data = json_decode(<<<'SEED_JSON'
{
  "profile": {
    "full_name": "Abdullah Ceferli",
    "profession": "Junior Backend Developer",
    "short_bio": "I build practical web applications with clean code and dependable foundations.",
    "about": "I'm Abdullah, a junior backend developer working with PHP and Laravel. I enjoy building applications that solve a clear problem and learning what happens underneath the framework.\n\nMy current focus is on API design, database relationships and writing code that another developer can comfortably pick up.\n\nOutside the editor, I like reading about how software is built, taking things apart and trying a slightly better approach the next time.",
    "email": "hello@example.com",
    "phone": "+994 00 000 00 00",
    "location": "Baku, Azerbaijan",
    "avatar": "/assets/images/travelista/user-img/user-info.png",
    "github_url": "https://github.com",
    "linkedin_url": "https://www.linkedin.com"
  },
  "projects": [
    {
      "id": 1,
      "title": "Travelista Community",
      "slug": "travelista-community",
      "summary": "A travel community website with stories, profiles and a shared interest in exploring.",
      "description": "An example portfolio entry for the Travelista website.\n\nTravelista brings together travel stories, user profiles and a community experience. The original project has Django and Laravel versions.\n\nThis preview adapts the original Travelista photographs, navigation and visual style to a personal portfolio.",
      "cover_image": "/assets/images/travelista/hero-bg.jpg",
      "technologies": [
        "Laravel",
        "MySQL",
        "JavaScript"
      ],
      "github_url": "https://github.com",
      "demo_url": "https://example.com",
      "is_published": true,
      "is_featured": true,
      "sort_order": 1,
      "kind": "WEB APPLICATION",
      "created_at": "2026-11-10"
    },
    {
      "id": 2,
      "title": "Inventory REST API",
      "slug": "inventory-rest-api",
      "summary": "An API for products, stock movements and the small details in between.",
      "description": "A backend project for managing products and their stock levels.\n\nI used this project to practise resource-oriented endpoints, request validation and consistent JSON responses. Changes to stock are recorded so that the current quantity has a clear history.\n\nThe next iteration will focus on access permissions and a small reporting interface.",
      "cover_image": "/assets/images/travelista/blog-home-img/feature-img1.jpg",
      "technologies": [
        "PHP",
        "REST API",
        "MySQL"
      ],
      "github_url": "https://github.com",
      "demo_url": "https://example.com",
      "is_published": true,
      "is_featured": true,
      "sort_order": 2,
      "kind": "BACKEND / API",
      "created_at": "2026-10-25"
    },
    {
      "id": 3,
      "title": "Developer Journal",
      "slug": "developer-journal",
      "summary": "A small publishing space for projects, technical notes and lessons learned.",
      "description": "A personal website and publishing tool for a developer.\n\nThe public website brings together a profile, selected projects and a blog. The admin workspace is designed to keep everyday content changes straightforward.\n\nThis project helped me think about how the public reading experience and the editing experience can work together.",
      "cover_image": "/assets/images/travelista/blog-home-img/feature-img2.jpg",
      "technologies": [
        "Blade",
        "CSS",
        "JavaScript"
      ],
      "github_url": "https://github.com",
      "demo_url": "https://example.com",
      "is_published": true,
      "is_featured": true,
      "sort_order": 3,
      "kind": "PERSONAL WEBSITE",
      "created_at": "2026-10-02"
    },
    {
      "id": 4,
      "title": "Reading List",
      "slug": "reading-list",
      "summary": "A simple place to collect useful articles and reading notes.",
      "description": "An early project outline.",
      "cover_image": "/assets/images/travelista/blog-home-img/feature-img3.jpg",
      "technologies": [
        "PHP",
        "SQLite"
      ],
      "github_url": "https://github.com",
      "demo_url": "",
      "is_published": false,
      "is_featured": false,
      "sort_order": 4,
      "kind": "IN PROGRESS",
      "created_at": "2026-11-19"
    }
  ],
  "skills": [
    {
      "id": 1,
      "name": "PHP",
      "category": "Backend",
      "sort_order": 1
    },
    {
      "id": 2,
      "name": "Laravel",
      "category": "Backend",
      "sort_order": 2
    },
    {
      "id": 3,
      "name": "MySQL",
      "category": "Database",
      "sort_order": 3
    },
    {
      "id": 4,
      "name": "JavaScript",
      "category": "Frontend",
      "sort_order": 4
    },
    {
      "id": 5,
      "name": "Git",
      "category": "Tools",
      "sort_order": 5
    },
    {
      "id": 6,
      "name": "HTML & CSS",
      "category": "Frontend",
      "sort_order": 6
    }
  ],
  "experiences": [
    {
      "id": 1,
      "company": "Example Studio",
      "position": "Junior Backend Developer",
      "description": "Building and maintaining small Laravel applications. Working on API endpoints, validation and database relationships.",
      "started_at": "2026-06-01",
      "ended_at": null,
      "is_current": true,
      "sort_order": 1
    },
    {
      "id": 2,
      "company": "Independent projects",
      "position": "Learning through building",
      "description": "Developed personal projects while learning PHP, Laravel, SQL and the fundamentals of web development.",
      "started_at": "2025-10-01",
      "ended_at": "2026-05-31",
      "is_current": false,
      "sort_order": 2
    }
  ],
  "categories": [
    {
      "id": 1,
      "name": "Laravel",
      "slug": "laravel"
    },
    {
      "id": 2,
      "name": "Databases",
      "slug": "databases"
    },
    {
      "id": 3,
      "name": "Development",
      "slug": "development"
    }
  ],
  "posts": [
    {
      "id": 1,
      "title": "Keeping controllers small in Laravel",
      "slug": "keeping-controllers-small",
      "category_id": 1,
      "excerpt": "A few habits that make request handling easier to read, change and test.",
      "published_at": "2026-11-18",
      "is_published": true,
      "author_id": 1,
      "cover_image": "/assets/images/travelista/blog-home-img/feature-img1.jpg",
      "content": "A few habits that make request handling easier to read, change and test.\n\nWhen I started working on this, I tried to keep the example as small as possible. One form, one clear use case, and a response I could inspect in the browser.\n\nStart with the request\n\nThe useful question is simple: what does the user need to do, and what information does the server need to complete it? Naming the operation clearly makes the rest of the code easier to follow.\n\nKeep the responsibilities clear\n\nI let the request validate the input and keep the controller focused on handing work to the right part of the application. Smaller steps are easier to read and easier to check when something goes wrong.\n\nWhat I took away\n\nA small working example teaches me more than a large unfinished one. I prefer to get one complete flow right, inspect the result, and then apply the same idea to the next part of the project.",
      "created_at": "2026-11-18"
    },
    {
      "id": 2,
      "title": "Getting database relationships right",
      "slug": "database-relationships",
      "category_id": 2,
      "excerpt": "Understanding the connection between a user, a project and the records around them.",
      "published_at": "2026-11-12",
      "is_published": true,
      "author_id": 1,
      "cover_image": "/assets/images/travelista/blog-home-img/feature-img3.jpg",
      "content": "Understanding the connection between a user, a project and the records around them.\n\nWhen I started working on this, I tried to keep the example as small as possible. One form, one clear use case, and a response I could inspect in the browser.\n\nStart with the request\n\nThe useful question is simple: what does the user need to do, and what information does the server need to complete it? Naming the operation clearly makes the rest of the code easier to follow.\n\nKeep the responsibilities clear\n\nI let the request validate the input and keep the controller focused on handing work to the right part of the application. Smaller steps are easier to read and easier to check when something goes wrong.\n\nWhat I took away\n\nA small working example teaches me more than a large unfinished one. I prefer to get one complete flow right, inspect the result, and then apply the same idea to the next part of the project.",
      "created_at": "2026-11-12"
    },
    {
      "id": 3,
      "title": "What happens after you click Submit",
      "slug": "after-you-click-submit",
      "category_id": 3,
      "excerpt": "Following a request from a form, through validation, and back to the browser.",
      "published_at": "2026-11-06",
      "is_published": true,
      "author_id": 1,
      "cover_image": "/assets/images/travelista/blog-home-img/feature-img2.jpg",
      "content": "Following a request from a form, through validation, and back to the browser.\n\nWhen I started working on this, I tried to keep the example as small as possible. One form, one clear use case, and a response I could inspect in the browser.\n\nStart with the request\n\nThe useful question is simple: what does the user need to do, and what information does the server need to complete it? Naming the operation clearly makes the rest of the code easier to follow.\n\nKeep the responsibilities clear\n\nI let the request validate the input and keep the controller focused on handing work to the right part of the application. Smaller steps are easier to read and easier to check when something goes wrong.\n\nWhat I took away\n\nA small working example teaches me more than a large unfinished one. I prefer to get one complete flow right, inspect the result, and then apply the same idea to the next part of the project.",
      "created_at": "2026-11-06"
    },
    {
      "id": 4,
      "title": "Building a REST API, one endpoint at a time",
      "slug": "building-a-rest-api",
      "category_id": 1,
      "excerpt": "Starting small with resources, clear responses and predictable behaviour.",
      "published_at": "2026-10-27",
      "is_published": true,
      "author_id": 1,
      "cover_image": "/assets/images/travelista/blog-home-img/feature-img1.jpg",
      "content": "Starting small with resources, clear responses and predictable behaviour.\n\nWhen I started working on this, I tried to keep the example as small as possible. One form, one clear use case, and a response I could inspect in the browser.\n\nStart with the request\n\nThe useful question is simple: what does the user need to do, and what information does the server need to complete it? Naming the operation clearly makes the rest of the code easier to follow.\n\nKeep the responsibilities clear\n\nI let the request validate the input and keep the controller focused on handing work to the right part of the application. Smaller steps are easier to read and easier to check when something goes wrong.\n\nWhat I took away\n\nA small working example teaches me more than a large unfinished one. I prefer to get one complete flow right, inspect the result, and then apply the same idea to the next part of the project.",
      "created_at": "2026-10-27"
    },
    {
      "id": 5,
      "title": "Validation rules I use in every project",
      "slug": "practical-validation",
      "category_id": 1,
      "excerpt": "Why checking the input is one of the most useful parts of an application.",
      "published_at": "2026-10-20",
      "is_published": true,
      "author_id": 1,
      "cover_image": "/assets/images/travelista/blog-home-img/feature-img3.jpg",
      "content": "Why checking the input is one of the most useful parts of an application.\n\nWhen I started working on this, I tried to keep the example as small as possible. One form, one clear use case, and a response I could inspect in the browser.\n\nStart with the request\n\nThe useful question is simple: what does the user need to do, and what information does the server need to complete it? Naming the operation clearly makes the rest of the code easier to follow.\n\nKeep the responsibilities clear\n\nI let the request validate the input and keep the controller focused on handing work to the right part of the application. Smaller steps are easier to read and easier to check when something goes wrong.\n\nWhat I took away\n\nA small working example teaches me more than a large unfinished one. I prefer to get one complete flow right, inspect the result, and then apply the same idea to the next part of the project.",
      "created_at": "2026-10-20"
    },
    {
      "id": 6,
      "title": "Getting comfortable with Git branches",
      "slug": "git-branches",
      "category_id": 3,
      "excerpt": "A simple workflow for making changes without losing track of the working version.",
      "published_at": "2026-10-14",
      "is_published": true,
      "author_id": 1,
      "cover_image": "/assets/images/travelista/blog-home-img/feature-img2.jpg",
      "content": "A simple workflow for making changes without losing track of the working version.\n\nWhen I started working on this, I tried to keep the example as small as possible. One form, one clear use case, and a response I could inspect in the browser.\n\nStart with the request\n\nThe useful question is simple: what does the user need to do, and what information does the server need to complete it? Naming the operation clearly makes the rest of the code easier to follow.\n\nKeep the responsibilities clear\n\nI let the request validate the input and keep the controller focused on handing work to the right part of the application. Smaller steps are easier to read and easier to check when something goes wrong.\n\nWhat I took away\n\nA small working example teaches me more than a large unfinished one. I prefer to get one complete flow right, inspect the result, and then apply the same idea to the next part of the project.",
      "created_at": "2026-10-14"
    },
    {
      "id": 7,
      "title": "A first look at database indexes",
      "slug": "database-indexes",
      "category_id": 2,
      "excerpt": "Looking at the queries an application makes before trying to make them faster.",
      "published_at": "2026-10-08",
      "is_published": true,
      "author_id": 1,
      "cover_image": "/assets/images/travelista/blog-home-img/feature-img1.jpg",
      "content": "Looking at the queries an application makes before trying to make them faster.\n\nWhen I started working on this, I tried to keep the example as small as possible. One form, one clear use case, and a response I could inspect in the browser.\n\nStart with the request\n\nThe useful question is simple: what does the user need to do, and what information does the server need to complete it? Naming the operation clearly makes the rest of the code easier to follow.\n\nKeep the responsibilities clear\n\nI let the request validate the input and keep the controller focused on handing work to the right part of the application. Smaller steps are easier to read and easier to check when something goes wrong.\n\nWhat I took away\n\nA small working example teaches me more than a large unfinished one. I prefer to get one complete flow right, inspect the result, and then apply the same idea to the next part of the project.",
      "created_at": "2026-10-08"
    },
    {
      "id": 8,
      "title": "Lessons from my first CRUD application",
      "slug": "first-crud-application",
      "category_id": 3,
      "excerpt": "The small decisions that helped me turn a collection of endpoints into a useful application.",
      "published_at": "2026-09-28",
      "is_published": true,
      "author_id": 1,
      "cover_image": "/assets/images/travelista/blog-home-img/feature-img3.jpg",
      "content": "The small decisions that helped me turn a collection of endpoints into a useful application.\n\nWhen I started working on this, I tried to keep the example as small as possible. One form, one clear use case, and a response I could inspect in the browser.\n\nStart with the request\n\nThe useful question is simple: what does the user need to do, and what information does the server need to complete it? Naming the operation clearly makes the rest of the code easier to follow.\n\nKeep the responsibilities clear\n\nI let the request validate the input and keep the controller focused on handing work to the right part of the application. Smaller steps are easier to read and easier to check when something goes wrong.\n\nWhat I took away\n\nA small working example teaches me more than a large unfinished one. I prefer to get one complete flow right, inspect the result, and then apply the same idea to the next part of the project.",
      "created_at": "2026-09-28"
    },
    {
      "id": 9,
      "title": "Session authentication and API tokens",
      "slug": "session-and-api-tokens",
      "category_id": 1,
      "excerpt": "Draft notes on keeping browser sessions and API authentication separate.",
      "published_at": null,
      "is_published": false,
      "author_id": 1,
      "cover_image": "/assets/images/travelista/blog-home-img/feature-img2.jpg",
      "content": "Draft notes on keeping browser sessions and API authentication separate.\n\nWhen I started working on this, I tried to keep the example as small as possible. One form, one clear use case, and a response I could inspect in the browser.\n\nStart with the request\n\nThe useful question is simple: what does the user need to do, and what information does the server need to complete it? Naming the operation clearly makes the rest of the code easier to follow.\n\nKeep the responsibilities clear\n\nI let the request validate the input and keep the controller focused on handing work to the right part of the application. Smaller steps are easier to read and easier to check when something goes wrong.\n\nWhat I took away\n\nA small working example teaches me more than a large unfinished one. I prefer to get one complete flow right, inspect the result, and then apply the same idea to the next part of the project.",
      "created_at": "2026-11-20"
    },
    {
      "id": 10,
      "title": "Background jobs: notes for a future project",
      "slug": "background-jobs",
      "category_id": 1,
      "excerpt": "An outline about moving work out of the request cycle.",
      "published_at": null,
      "is_published": false,
      "author_id": 1,
      "cover_image": "/assets/images/travelista/blog-home-img/feature-img1.jpg",
      "content": "An outline about moving work out of the request cycle.\n\nWhen I started working on this, I tried to keep the example as small as possible. One form, one clear use case, and a response I could inspect in the browser.\n\nStart with the request\n\nThe useful question is simple: what does the user need to do, and what information does the server need to complete it? Naming the operation clearly makes the rest of the code easier to follow.\n\nKeep the responsibilities clear\n\nI let the request validate the input and keep the controller focused on handing work to the right part of the application. Smaller steps are easier to read and easier to check when something goes wrong.\n\nWhat I took away\n\nA small working example teaches me more than a large unfinished one. I prefer to get one complete flow right, inspect the result, and then apply the same idea to the next part of the project.",
      "created_at": "2026-11-20"
    }
  ],
  "messages": [
    {
      "id": 1,
      "name": "Jamie Carter",
      "email": "jamie@example.com",
      "subject": "A question about your Travelista project",
      "message": "Hi Abdullah,\n\nI came across your Travelista project and liked the travel stories and the website design.\n\nWould you be open to sharing a little more about how you built the blog?\n\nThanks,\nJamie",
      "is_read": false,
      "created_at": "2026-11-22T10:30:00"
    },
    {
      "id": 2,
      "name": "Morgan Lee",
      "email": "morgan@example.com",
      "subject": "A junior developer opportunity",
      "message": "Hi Abdullah,\n\nWe are putting together a small example team for a learning project and thought your Laravel experience could be a good fit.\n\nIf that sounds interesting, it would be great to have a conversation about it.\n\nBest,\nMorgan",
      "is_read": false,
      "created_at": "2026-11-20T14:10:00"
    },
    {
      "id": 3,
      "name": "Sam Wilson",
      "email": "sam@example.com",
      "subject": "Thanks for the database article",
      "message": "Hi Abdullah,\n\nYour notes about database relationships helped me understand hasMany and belongsTo a little better. Thanks for writing it up.\n\nSam",
      "is_read": true,
      "created_at": "2026-11-18T09:00:00"
    }
  ]
}
SEED_JSON, true, 512, JSON_THROW_ON_ERROR);
        $admin = User::where('email', env('DEMO_ADMIN_EMAIL', 'admin@example.com'))->firstOrFail();
        $regular = User::firstOrCreate(['email' => env('DEMO_USER_EMAIL', 'user@example.com')], [
            'name' => 'Example User',
            'password' => env('DEMO_USER_PASSWORD', 'User12345!'),
        ]);
        $regular->markEmailAsVerified();

        if (!Profile::exists()) {
            $profile = $data['profile'];
            $profile['avatar'] = $this->copyImage($profile['avatar'], 'profiles');
            Profile::create($profile);
        }
        foreach ($data['projects'] as $record) {
            if (!Project::where('slug', $record['slug'])->exists()) {
                $record = Arr::except($record, ['id', 'kind', 'created_at']);
                $record['cover_image'] = $this->copyImage($record['cover_image'], 'projects');
                Project::create($record);
            }
        }
        foreach ($data['skills'] as $record) {
            Skill::firstOrCreate(Arr::only($record, ['name', 'category']), Arr::only($record, ['sort_order']));
        }
        foreach ($data['experiences'] as $record) {
            Experience::firstOrCreate(Arr::only($record, ['company', 'position']), Arr::except($record, ['id']));
        }
        $categoryIds = [];
        foreach ($data['categories'] as $record) {
            $categoryIds[$record['id']] = Category::firstOrCreate(['slug' => $record['slug']], ['name' => $record['name']])->id;
        }
        foreach ($data['posts'] as $record) {
            if (!Post::where('slug', $record['slug'])->exists()) {
                $record = Arr::except($record, ['id', 'created_at']);
                $record['author_id'] = $admin->id;
                $record['category_id'] = $categoryIds[$record['category_id']];
                $record['cover_image'] = $this->copyImage($record['cover_image'], 'posts');
                Post::create($record);
            }
        }
        foreach ($data['messages'] as $record) {
            ContactMessage::firstOrCreate(Arr::only($record, ['email', 'subject']), Arr::except($record, ['id']));
        }
    }

    private function copyImage(string $source, string $folder): ?string
    {
        $file = public_path(ltrim($source, '/'));
        if (!is_file($file)) {
            return null;
        }
        $path = $folder . '/' . Str::uuid() . '.' . pathinfo($file, PATHINFO_EXTENSION);
        Storage::disk('public')->put($path, file_get_contents($file));

        return $path;
    }
}
