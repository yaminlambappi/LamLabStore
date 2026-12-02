<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('studio_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_eyebrow')->default('Software studio');
            $table->string('hero_title');
            $table->text('hero_body');
            $table->text('intro');
            $table->json('why_items');
            $table->json('process_steps');
            $table->string('cta_title');
            $table->text('cta_body');
            $table->string('cta_label')->default('Start a project');
            $table->boolean('show_services')->default(true);
            $table->boolean('show_projects')->default(true);
            $table->boolean('show_skills')->default(true);
            $table->boolean('show_founder')->default(true);
            $table->boolean('show_insights')->default(true);
            $table->boolean('show_products')->default(true);
            $table->boolean('show_testimonials')->default(true);
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->timestamps();
        });

        Schema::create('service_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('summary')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('summary');
            $table->text('body');
            $table->json('features');
            $table->text('pricing_note');
            $table->json('faqs');
            $table->string('image_path')->nullable();
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->timestamps();
        });

        Schema::create('portfolio_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title');
            $table->text('introduction');
            $table->string('photo_path')->nullable();
            $table->string('location')->nullable();
            $table->string('availability')->nullable();
            $table->string('email')->nullable();
            $table->string('resume_path')->nullable();
            $table->string('resume_name')->nullable();
            $table->json('social_links');
            $table->json('highlights');
            $table->text('philosophy')->nullable();
            $table->json('can_build');
            $table->json('process_steps');
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('portfolio_skills', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('name');
            $table->string('proficiency_label')->nullable();
            $table->string('description')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        Schema::create('work_experiences', function (Blueprint $table) {
            $table->id();
            $table->string('company');
            $table->string('position');
            $table->string('employment_type')->default('full_time');
            $table->date('started_on');
            $table->date('ended_on')->nullable();
            $table->boolean('is_current')->default(false);
            $table->text('responsibilities')->nullable();
            $table->json('technologies');
            $table->text('achievements')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('educations', function (Blueprint $table) {
            $table->id();
            $table->string('degree');
            $table->string('institution');
            $table->string('period')->nullable();
            $table->text('details')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });

        Schema::create('portfolio_projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('cover_path')->nullable();
            $table->json('gallery');
            $table->string('summary');
            $table->text('problem')->nullable();
            $table->text('solution')->nullable();
            $table->text('implementation')->nullable();
            $table->json('stack');
            $table->json('features');
            $table->string('live_url')->nullable();
            $table->string('github_url')->nullable();
            $table->boolean('is_private')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->timestamps();
        });

        Schema::create('project_leads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('company')->nullable();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();
            $table->string('service_name')->nullable();
            $table->text('description');
            $table->string('budget')->nullable();
            $table->string('timeline')->nullable();
            $table->string('status')->default('new');
            $table->text('notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamps();
        });

        $now = now();
        DB::table('studio_settings')->insert([
            'hero_eyebrow' => 'LamLab Research & Applied Intelligence',
            'hero_title' => 'Software, built for how your business actually works.',
            'hero_body' => 'LamLab designs and builds web applications, APIs, and applied AI for clients in the United States, the United Kingdom, Europe, and elsewhere. Engagements are scoped in writing before work starts.',
            'intro' => 'LamLab is an independent software studio. The work is custom software, full-stack web development, backend and API engineering, AI integration, and SaaS product engineering.',
            'why_items' => json_encode([
                ['title' => 'A written scope', 'body' => 'You see what will be built, what is out of scope, and how delivery is staged before development starts.'],
                ['title' => 'One engineer, accountable', 'body' => 'The person who estimates the work is the person who builds it. There is no hand-off to an unnamed team.'],
                ['title' => 'International delivery', 'body' => 'Projects are run remotely for clients in the US, UK, Europe, and other markets, in English, with a shared repository.'],
                ['title' => 'Software you can keep', 'body' => 'Ownership of the delivered code is set in the agreement. You are not locked into a proprietary platform to keep the product running.'],
            ]),
            'process_steps' => json_encode([
                ['title' => 'Discover', 'body' => 'A short brief: the problem, the users, the systems already in place, and the deadline.'],
                ['title' => 'Scope', 'body' => 'A written proposal with the work included, the work excluded, a timeline, and a price.'],
                ['title' => 'Build', 'body' => 'Implementation in a shared repository, with a staging environment you can use before anything goes live.'],
                ['title' => 'Hand over', 'body' => 'Deployment, a short operating note, and a defined window for fixes that belong to the agreed scope.'],
            ]),
            'cta_title' => 'Tell us what you need built.',
            'cta_body' => 'Send a short description of the product, the service you need, and a rough timeline. You will get a reply by email, not an automated pitch.',
            'cta_label' => 'Start a project',
            'seo_title' => 'LamLab — software development and applied AI',
            'seo_description' => 'LamLab builds custom software, web applications, APIs, and applied AI for international clients.',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $categories = [
            ['Custom software', 'custom-software', 'Business software, web applications, SaaS products, and larger internal systems.'],
            ['Full-stack web', 'full-stack-web', 'Laravel, Django, PHP, Python, and the interface in front of them.'],
            ['Backend and APIs', 'backend-apis', 'HTTP APIs, integrations, data models, auth, and payments.'],
            ['Applied AI', 'applied-ai', 'AI inside a product you already run, not a demo chatbot with no job.'],
            ['Product engineering', 'product-engineering', 'From a first release to modernising a system that is already in production.'],
        ];
        foreach ($categories as $i => [$name, $slug, $summary]) {
            DB::table('service_categories')->insert([
                'name' => $name, 'slug' => $slug, 'summary' => $summary, 'sort_order' => $i, 'is_published' => true,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        $pricing = 'Each engagement is scoped and quoted in writing. LamLab does not publish a rate card. A short discovery conversation comes before a price.';
        $faqs = json_encode([
            ['q' => 'How does an engagement start?', 'a' => 'You send a project inquiry. If the work is a fit, we agree the scope, timeline, and price in writing before development starts.'],
            ['q' => 'Where do you work?', 'a' => 'Remotely, with clients in the United States, the United Kingdom, Europe, and other international markets.'],
            ['q' => 'Who owns the code?', 'a' => 'Ownership of the delivered work is set in the written agreement for that project.'],
        ]);
        $services = [
            ['custom-software', 'Custom software development', 'custom-software-development', 'Software shaped around one business, not a generic template.', 'Custom business software, web applications, SaaS products, and internal tools. The starting point is the workflow you already have, and the outcome is software your team can run.'],
            ['full-stack-web', 'Full-stack web development', 'full-stack-web-development', 'Laravel, Django, and the interface in front of them.', 'Server-rendered and API-backed web applications in PHP and Python, with a responsive interface. Laravel is the primary stack. Django is used when the product is better served by Python.'],
            ['backend-apis', 'Backend and API engineering', 'backend-and-api-engineering', 'The part of the system other software talks to.', 'REST APIs, third-party integrations, database design, authentication, and payment gateway integration. Built so a frontend, a mobile client, or another service can rely on it.'],
            ['applied-ai', 'AI-powered solutions', 'ai-powered-solutions', 'Models used inside a real workflow.', 'AI integration, business automation, AI agents, and LLM integrations where they remove a specific step of work. The model is not the product. The workflow is.'],
            ['product-engineering', 'SaaS and product engineering', 'saas-and-product-engineering', 'A product you can ship, and a product you can keep running.', 'SaaS architecture, a first release or a full product, modernisation of an existing application, performance work, and deployment onto the infrastructure you already use.'],
        ];
        foreach ($services as $i => [$cat, $name, $slug, $summary, $body]) {
            $features = json_encode([
                'A written scope before development',
                'A shared repository and a staging environment',
                'Delivery notes for the people who will operate it',
            ]);
            DB::table('services')->insert([
                'service_category_id' => DB::table('service_categories')->where('slug', $cat)->value('id'),
                'name' => $name,
                'slug' => $slug,
                'summary' => $summary,
                'body' => $body,
                'features' => $features,
                'pricing_note' => $pricing,
                'faqs' => $faqs,
                'is_published' => true,
                'sort_order' => $i,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        DB::table('portfolio_profiles')->insert([
            'name' => 'Md. Yamin Lam Bappi',
            'title' => 'Software Engineer | Full-Stack Developer | Applied AI Engineer',
            'introduction' => 'I design and build web applications, APIs, and applied AI systems. LamLab is the studio I use for client work and for software products. Experience, education, and project details are added here only when they are ready to be published.',
            'availability' => 'Available for remote engagements.',
            'email' => 'connect@lamlab.me',
            'social_links' => '[]',
            'highlights' => '[]',
            'philosophy' => 'Ship software that a business can operate. Prefer a clear scope over a long feature list. Do not claim a result the work has not earned.',
            'can_build' => json_encode([
                'Custom web applications and internal tools',
                'Laravel and Django backends',
                'REST APIs and third-party integrations',
                'AI features wired into an existing workflow',
                'SaaS products from a first release through deployment',
            ]),
            'process_steps' => json_encode([
                ['title' => 'Listen', 'body' => 'Understand the job, the users, and the constraint that matters most.'],
                ['title' => 'Shape', 'body' => 'Agree what the first release includes, and what it does not.'],
                ['title' => 'Build', 'body' => 'Implement in the open, on a branch you can review.'],
                ['title' => 'Leave it runnable', 'body' => 'Deploy, document how to operate it, and stay for the fixes that belong to the scope.'],
            ]),
            'seo_title' => 'Md. Yamin Lam Bappi — software engineer',
            'seo_description' => 'Portfolio of Md. Yamin Lam Bappi, the engineer behind LamLab. Full-stack development and applied AI.',
            'is_published' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $skills = [
            ['Programming', 'PHP'], ['Programming', 'Python'], ['Programming', 'JavaScript'], ['Programming', 'SQL'],
            ['Backend', 'Laravel'], ['Backend', 'Django'], ['Backend', 'REST APIs'],
            ['Frontend', 'HTML'], ['Frontend', 'CSS'], ['Frontend', 'JavaScript'], ['Frontend', 'Responsive UI'],
            ['Databases', 'MySQL'], ['Databases', 'PostgreSQL'],
            ['AI and automation', 'LLM integrations'], ['AI and automation', 'AI agents'], ['AI and automation', 'Gemini'], ['AI and automation', 'Vertex AI'],
            ['Infrastructure', 'Linux'], ['Infrastructure', 'Git'], ['Infrastructure', 'VPS deployment'], ['Infrastructure', 'Cloudflare'], ['Infrastructure', 'CI/CD fundamentals'],
            ['Tools', 'GitHub'], ['Tools', 'Postman'], ['Tools', 'Cursor'],
        ];
        foreach ($skills as $i => [$category, $name]) {
            DB::table('portfolio_skills')->insert([
                'category' => $category,
                'name' => $name,
                'proficiency_label' => 'In active use',
                'sort_order' => $i,
                'is_visible' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        if (Schema::hasTable('roles') && Schema::hasTable('menus')) {
            (new \Database\Seeders\MenuSeeder)->run();
            app(\App\Services\PermissionSyncService::class)->syncFromRoutes();
            $admin = \App\Models\Role::where('slug', 'admin')->first();
            $admin?->permissions()->syncWithoutDetaching(\App\Models\Permission::pluck('id'));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('project_leads');
        Schema::dropIfExists('portfolio_projects');
        Schema::dropIfExists('educations');
        Schema::dropIfExists('work_experiences');
        Schema::dropIfExists('portfolio_skills');
        Schema::dropIfExists('portfolio_profiles');
        Schema::dropIfExists('services');
        Schema::dropIfExists('service_categories');
        Schema::dropIfExists('studio_settings');
    }
};
