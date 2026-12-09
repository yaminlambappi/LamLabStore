<?php

namespace Database\Seeders;

use App\Models\StudioSetting;
use Illuminate\Database\Seeder;

class StudioStorySeeder extends Seeder
{
    public function run(): void
    {
        $studio = StudioSetting::query()->first();
        if (! $studio) {
            return;
        }

        $updates = [
            'process_steps' => [
                'A short brief: the problem, the users, the systems already in place, and the deadline.' => ['Brief', 'Show me the moment that feels harder than it should. A screen recording or a few sentences is plenty.'],
                'A written proposal with the work included, the work excluded, a timeline, and a price.' => ['Scope', 'We put the finish line on paper. You see the price, the dates and exactly what you will receive.'],
                'Implementation in a shared repository, with a staging environment you can use before anything goes live.' => ['Build', 'Try the working draft in your own hands. Tell me what feels right and where it still gets in your way.'],
                'Deployment, a short operating note, and a defined window for fixes that belong to the agreed scope.' => ['Deliver', 'Take the agreed files, links and operating notes with you. Your team knows where to go next.'],
            ],
            'why_items' => [
                'You see what will be built, what is out of scope, and how delivery is staged before development starts.' => ['Know the finish line', 'See what you are buying and what it will cost while you can still change your mind.'],
                'The person who estimates the work is the person who builds it. There is no hand-off to an unnamed team.' => ['Talk to your builder', 'The engineer reading your first message is the one turning your brief into a working release.'],
                'Projects are run remotely for clients in the US, UK, Europe, and other markets, in English, with a shared repository.' => ['Follow from anywhere', 'Written decisions and a shared workspace let you pick up the thread in your own time zone.'],
                'Ownership of the delivered code is set in the agreement. You are not locked into a proprietary platform to keep the product running.' => ['Keep the handoff', 'Agree on ownership up front. Leave with the files and notes your next release depends on.'],
            ],
        ];

        foreach ($updates as $field => $defaults) {
            $items = $studio->$field ?? [];
            foreach ($items as &$item) {
                if (isset($defaults[$item['body']])) {
                    [$item['title'], $item['body']] = $defaults[$item['body']];
                }
            }
            unset($item);
            $studio->$field = $items;
        }
        if ($studio->isDirty()) {
            $studio->save();
        }
    }
}
