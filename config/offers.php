<?php

return [
    'payment_instructions_url' => env('PAYMENT_INSTRUCTIONS_URL'),
    'payment_terms' => 'A 50% deposit starts the work. The balance is due on delivery.',
    'revision_policy' => 'Two revision rounds are included within the written scope. New requests are scoped separately.',

    'packages' => [
        'sci-fi-teaser' => [
            'name' => 'AI sci-fi teaser',
            'format' => '15s',
            'summary' => 'A short cinematic reveal for a concept or launch.',
            'price' => 149,
            'delivery' => '3 business days',
            'category' => 'applied-ai',
        ],
        'sci-fi-trailer' => [
            'name' => 'AI sci-fi trailer',
            'format' => '30s',
            'summary' => 'A cinematic trailer with a clear beginning, build, and reveal.',
            'price' => 249,
            'delivery' => '5 business days',
            'category' => 'applied-ai',
        ],
        'website-chatbot' => [
            'name' => 'Website AI chatbot',
            'summary' => 'Answer common questions from approved material and direct visitors to contact you.',
            'price' => 450,
            'monthly' => 49,
            'delivery' => '7 business days',
            'category' => 'applied-ai',
        ],
        'landing-page' => [
            'name' => 'Landing page in 5 days',
            'summary' => 'One responsive page for a product, launch, or lead form.',
            'price' => 400,
            'delivery' => '5 days',
            'category' => 'product-engineering',
        ],
        'custom-system' => [
            'name' => 'Custom web app / API / AI system',
            'summary' => 'A software build scoped in writing around your workflow.',
            'price' => 1500,
            'from' => true,
            'delivery' => 'Agreed in the written scope',
            'category' => 'custom-software',
        ],
    ],

    'pages' => [
        'ai-video-trailers' => [
            'title' => 'AI sci-fi teasers and trailers',
            'summary' => 'Show the world of your story or product in 15 or 30 seconds, with cinematic AI-generated visuals and a finished edit.',
            'problem' => 'A pitch or product concept can be hard to picture in a short description. A focused trailer gives people a glimpse of the world, its mood, and the moment you want them to remember.',
            'features' => [
                'A visual direction and short shot list based on your brief.',
                'AI-generated sci-fi shots assembled into a finished cut with titles and sound.',
                'One 16:9 MP4 export at the duration you book.',
            ],
            'steps' => [
                ['title' => 'Brief', 'body' => 'Share the premise, references, and the feeling the clip should leave.'],
                ['title' => 'Shot list', 'body' => 'Confirm the visual direction and the scenes that carry the story.'],
                ['title' => 'Cut and deliver', 'body' => 'Review the first cut, send grouped feedback, and receive the final MP4.'],
            ],
            'packages' => ['sci-fi-teaser', 'sci-fi-trailer'],
            'faqs' => [
                ['q' => 'What should I send to start?', 'a' => 'Send a short premise, visual references, and any title or brand assets you want included.'],
                ['q' => 'What is the difference between the two cuts?', 'a' => 'The teaser focuses on a single reveal. The trailer has room for a short sequence with a setup and payoff.'],
                ['q' => 'What file do I receive?', 'a' => 'One 16:9 MP4 at the duration you book. Mention other formats in your inquiry so they can be scoped.'],
                ['q' => 'Can I use my own assets?', 'a' => 'Yes. Share any assets you have permission to use and specify where they should appear.'],
                ['q' => 'How do revisions work?', 'a' => 'Send grouped feedback on the cut. Changes to the premise or duration are scoped separately.'],
            ],
        ],
        'website-chatbots' => [
            'title' => 'Website AI chatbots',
            'summary' => 'Give site visitors a way to ask about your services and find the right next step, using answers based on your approved material.',
            'problem' => 'When common questions go unanswered, visitors have to look for a contact form or wait for a reply. A focused chatbot can answer those questions and send visitors to the right page or inquiry form.',
            'features' => [
                'One website widget using an agreed set of pages or FAQ material.',
                'An inquiry link for questions that need a human reply.',
                'Setup, testing against agreed questions, and written installation instructions.',
            ],
            'steps' => [
                ['title' => 'Collect answers', 'body' => 'Share the source material and the questions the bot should handle.'],
                ['title' => 'Build and test', 'body' => 'Review the widget, answers, and inquiry handoff on a preview.'],
                ['title' => 'Launch', 'body' => 'Install the widget and confirm the agreed questions work on your site.'],
            ],
            'packages' => ['website-chatbot'],
            'faqs' => [
                ['q' => 'What content can the chatbot use?', 'a' => 'Start with approved service pages, help text, or FAQs. We agree on the sources in writing.'],
                ['q' => 'What happens when it cannot answer?', 'a' => 'It can direct the visitor to your inquiry or contact page.'],
                ['q' => 'Can I try an example?', 'a' => 'The demo on this page answers questions about LamLab offers when it is available.'],
                ['q' => 'What does the monthly fee cover?', 'a' => 'It covers operation of the agreed chatbot setup. Any usage limits or additional integration work are included in your written scope.'],
                ['q' => 'Can I review the answers before launch?', 'a' => 'Yes. The preview is tested against agreed questions and the setup includes two revision rounds.'],
            ],
        ],
        'landing-pages' => [
            'title' => 'Landing pages',
            'summary' => 'Launch one responsive page with a clear offer and a single action for your visitors.',
            'problem' => 'A new product or campaign needs a clear place to send people. A focused page explains the offer, answers the essentials, and makes the next step easy to find.',
            'features' => [
                'One responsive page built around your offer and supplied content.',
                'One main action, such as an inquiry form or a booking link.',
                'Page title, meta description, and a handoff for your hosting setup.',
            ],
            'steps' => [
                ['title' => 'Agree on the brief', 'body' => 'Send your copy, assets, and the action you want visitors to take.'],
                ['title' => 'Build the page', 'body' => 'Review a working preview and send grouped feedback.'],
                ['title' => 'Hand off', 'body' => 'Approve the final page for delivery to your agreed hosting setup.'],
            ],
            'packages' => ['landing-page'],
            'faqs' => [
                ['q' => 'When does the five-day window begin?', 'a' => 'It starts once the scope, deposit, and required materials are in place.'],
                ['q' => 'Do I need to supply copy and images?', 'a' => 'Yes. Share the approved copy, images, and brand assets for the page.'],
                ['q' => 'Can the page include a form?', 'a' => 'Yes. A simple inquiry form can be the primary action. Tell us where submissions need to go.'],
                ['q' => 'Can I use my own domain?', 'a' => 'Yes. Share your hosting and domain setup when requesting the written scope.'],
                ['q' => 'Can you add more pages?', 'a' => 'The package covers one page. Describe any additional pages in the inquiry so they can be priced in writing.'],
            ],
        ],
    ],
];
