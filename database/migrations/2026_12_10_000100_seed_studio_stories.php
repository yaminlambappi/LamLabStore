<?php

use App\Models\Faq;
use App\Models\Menu;
use App\Models\Permission;
use App\Models\Role;
use App\Services\PermissionSyncService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('studio_settings', fn (Blueprint $table) => $table->json('page_copy')->nullable());
        DB::table('studio_settings')->update(['page_copy' => json_encode(config('studio_stories'))]);

        foreach ([
            'hero_title' => ['Software, built for how your business actually works.', 'Give your idea a working form.'],
            'hero_body' => ['LamLab builds custom software, web applications, APIs, and applied AI for international clients.', 'A launch film people can feel. A page that makes your offer click. A tool your team wants to use. Tell me what you want to put into the world.'],
            'cta_title' => ['Tell us what you need built.', 'What keeps coming back to mind?'],
            'cta_body' => ['Send a short description of the product, the service you need, and a rough timeline. You will get a reply by email, not an automated pitch.', 'Send the sketch, the awkward workflow or the launch date on your calendar. We’ll turn that first note into a written scope you can decide on.'],
        ] as $field => [$old, $new]) {
            DB::table('studio_settings')->where($field, $old)->update([$field => $new]);
        }
        (new \Database\Seeders\StudioStorySeeder)->run();
        $defaults = config('offers.buyer_faqs');
        foreach (array_keys($defaults) as $order => $question) {
            Faq::firstOrCreate(['question' => $question], ['group' => 'booking', 'answer' => $defaults[$question], 'sort_order' => $order, 'is_published' => true]);
        }

        $about = 'LamLab builds software around the work your team already does. Projects range from campaign pages and promotional video to web applications, APIs and applied AI.';
        $aboutNew = 'A studio brief often begins with a sentence like “every Friday we do this by hand.” LamLab starts there, with the people doing the work. Sometimes the answer is a small internal tool. Sometimes it’s a better way to show the world what you make.';
        $page = DB::table('pages')->where('slug', 'about')->first();
        if ($page && str_contains((string) $page->body, $about)) {
            DB::table('pages')->where('id', $page->id)->where('body', $page->body)->update(['body' => str_replace($about, $aboutNew, $page->body)]);
        }
        DB::table('services')->where('pricing_note', 'Each engagement is scoped and quoted in writing. LamLab does not publish a rate card. A short discovery conversation comes before a price.')
            ->update(['pricing_note' => 'Share one workflow and the result you need. You’ll receive a written scope, timeline and price before deciding.']);
        foreach ([
            ['Software shaped around one business, not a generic template.', 'Replace the spreadsheet that only one person knows how to run.'],
            ['Laravel, Django, and the interface in front of them.', 'Give people one place to finish a task, from their first click to their last confirmation.'],
            ['The part of the system other software talks to.', 'Let your systems pass work to each other while your team gets on with its day.'],
            ['Models used inside a real workflow.', 'Start with a question your team answers every day. Build an AI tool around that one job.'],
            ['A product you can ship, and a product you can keep running.', 'Put the smallest useful version in someone’s hands, then learn what deserves to come next.'],
        ] as [$old, $new]) {
            DB::table('services')->where('summary', $old)->update(['summary' => $new]);
        }

        $studio = Menu::where('title', 'Studio')->whereNull('parent_menu_id')->first();
        if ($studio) {
            $menu = Menu::firstOrCreate(['title' => 'Offers', 'parent_menu_id' => $studio->id], ['route_name' => 'offers.index', 'menu_order' => 2, 'is_active' => 1]);
            Role::where('slug', 'admin')->first()?->menus()->syncWithoutDetaching([$menu->id]);
        }
        $controller = 'Agency\\StudioOfferController';
        app(PermissionSyncService::class)->syncController($controller);
        Role::where('slug', 'admin')->first()?->permissions()->syncWithoutDetaching(Permission::where('controller', $controller)->pluck('id'));
    }

    public function down(): void
    {
        Schema::table('studio_settings', fn (Blueprint $table) => $table->dropColumn('page_copy'));
    }
};
