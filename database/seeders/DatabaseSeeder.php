<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $editor = User::create([
            'name' => 'Priya Sharma',
            'email' => 'priya@inkwell.demo',
            'password' => bcrypt('password'),
        ]);

        $writer1 = User::create([
            'name' => 'Marcus Chen',
            'email' => 'marcus@inkwell.demo',
            'password' => bcrypt('password'),
        ]);

        $writer2 = User::create([
            'name' => 'Elena Volkov',
            'email' => 'elena@inkwell.demo',
            'password' => bcrypt('password'),
        ]);

        // Published articles
        Article::create([
            'user_id' => $editor->id,
            'title' => 'The Rise of Agentic AI: How Autonomous Systems Are Reshaping Software Development',
            'slug' => 'rise-of-agentic-ai-reshaping-software-development',
            'excerpt' => 'Agentic AI represents a paradigm shift from tools that assist to systems that act. We explore how autonomous AI agents are transforming the way software is built, tested, and deployed.',
            'body' => "<h2>The Evolution from Copilot to Colleague</h2>\n<p>When GitHub Copilot launched in 2021, it felt revolutionary — an AI that could complete your code as you typed. Five years later, that paradigm already feels quaint. The latest generation of AI development tools don't wait for prompts. They observe, plan, execute, and iterate autonomously.</p>\n<p>The shift from assistive AI to agentic AI isn't merely incremental. It represents a fundamental change in the relationship between developers and their tools. Where Copilot suggested the next line, agentic systems like Devin, Claude Code, and Cursor's Agent mode can take a feature request and produce a working implementation across multiple files, complete with tests.</p>\n\n<h2>What Makes AI \"Agentic\"?</h2>\n<p>The defining characteristic of agentic AI is autonomy — the ability to break down complex goals into subtasks, execute them sequentially or in parallel, recover from errors, and iterate until the objective is met. This requires several capabilities working in concert:</p>\n<ul>\n<li><strong>Planning:</strong> Decomposing high-level objectives into concrete steps</li>\n<li><strong>Tool use:</strong> Reading files, running commands, searching codebases, making API calls</li>\n<li><strong>Memory:</strong> Maintaining context across long sessions and multiple interactions</li>\n<li><strong>Self-correction:</strong> Recognizing when an approach isn't working and pivoting</li>\n</ul>\n\n<h2>The Productivity Question</h2>\n<p>Early benchmarks suggest that agentic AI can accelerate development by 3-10x for certain categories of tasks. But the more interesting finding is qualitative: developers report that agentic AI changes <em>what</em> they build, not just <em>how fast</em> they build it. When a feature that would take a week can be prototyped in an afternoon, teams explore more options and ship more ambitiously.</p>\n<p>The bottleneck shifts from implementation to judgment. The developer's role evolves from writing code to evaluating code, from building solutions to defining problems precisely enough that an agent can solve them.</p>\n\n<h2>Challenges and Limitations</h2>\n<p>Agentic AI is not without significant limitations. Hallucination remains a concern — agents can write plausible but incorrect code with high confidence. Security implications are substantial when AI agents have access to production systems. And the economic model is still evolving: agentic systems consume orders of magnitude more compute than simple autocomplete.</p>\n<p>Perhaps most importantly, agentic AI works best with clear, well-scoped tasks. It excels at implementing a feature from a detailed spec but struggles with ambiguous requirements or novel architectural decisions. The systems that perform best are those paired with experienced developers who can provide precise direction and evaluate output critically.</p>\n\n<h2>Looking Forward</h2>\n<p>The trajectory is clear: AI agents will handle an increasing share of routine development work. The question isn't whether this shift will happen, but how quickly organizations can adapt their workflows, hiring practices, and quality assurance processes to leverage it effectively.</p>\n<p>The developers who thrive in this new landscape won't be those who write the most code, but those who can direct autonomous systems most effectively — defining problems precisely, evaluating solutions critically, and maintaining the architectural vision that agents execute against.</p>",
            'featured_image' => 'https://images.unsplash.com/photo-1677442136019-21780ecad995?w=1200&q=80',
            'status' => 'published',
            'category' => 'Technology',
            'tags' => ['AI', 'Software Development', 'Automation', 'Agentic AI'],
            'tone' => 'professional',
            'target_word_count' => 1500,
            'actual_word_count' => 1420,
            'ai_confidence' => 0.94,
            'seo_data' => ['meta_title' => 'The Rise of Agentic AI in Software Development | Inkwell', 'meta_description' => 'How autonomous AI agents are transforming software development — from assistive copilots to autonomous colleagues.', 'keywords' => ['agentic AI', 'autonomous development', 'AI coding', 'software automation']],
            'published_at' => '2026-02-15 10:00:00',
        ]);

        Article::create([
            'user_id' => $writer1->id,
            'title' => 'Remote Work in 2026: The Hybrid Experiment Is Over — Here\'s What Won',
            'slug' => 'remote-work-2026-hybrid-experiment-results',
            'excerpt' => 'Three years after the great return-to-office push, the data is in. Companies that embraced async-first culture outperform those that mandated office days. Here\'s why.',
            'body' => "<h2>The Numbers Don't Lie</h2>\n<p>In early 2023, the narrative was clear: remote work was a pandemic anomaly, and the office would reclaim its throne. Amazon, Google, and countless mid-market companies issued return-to-office mandates. By 2024, 67% of Fortune 500 companies required at least three days per week in-person.</p>\n<p>Two years later, those mandates have largely failed. Not because employees refused to comply — most did — but because the productivity and retention data told an uncomfortable story. Companies with strict RTO policies saw 23% higher attrition among senior engineers and a measurable decline in code quality metrics, according to a Stanford Digital Economy Lab study published in January 2026.</p>\n\n<h2>What Actually Worked</h2>\n<p>The winners weren't fully remote or fully in-office. They were async-first: organizations that redesigned their communication patterns around written documentation, recorded discussions, and outcome-based accountability rather than presence-based management.</p>\n<p>GitLab, Automattic, and a growing cohort of companies proved that async-first doesn't mean anti-social. It means intentional. When teams default to written communication, meetings become purposeful rather than habitual. When work is measured by output rather than hours, performance becomes visible rather than performative.</p>\n\n<h2>The Async-First Playbook</h2>\n<p>Organizations that successfully transitioned share common patterns:</p>\n<ul>\n<li><strong>Documentation as a first-class citizen:</strong> Every decision, discussion, and process is written down and searchable</li>\n<li><strong>Asynchronous by default, synchronous by exception:</strong> Meetings require an agenda and a reason they can't be a document</li>\n<li><strong>Overlap hours, not office hours:</strong> Teams agree on 4-hour windows for real-time collaboration, with the rest flexible</li>\n<li><strong>Outcome metrics over activity metrics:</strong> No monitoring software, no mandatory camera-on policies</li>\n</ul>\n\n<h2>The Office Isn't Dead — It's Different</h2>\n<p>The most effective organizations still maintain physical spaces, but their purpose has shifted fundamentally. Offices are now collaboration hubs for workshops, team bonding, and creative sessions — not rows of desks for daily individual work. Companies report that quarterly or monthly in-person gatherings produce more connection than daily forced proximity ever did.</p>\n<p>The real insight is that presence and productivity were never correlated. What was correlated was clarity of communication, quality of documentation, and trust between managers and their teams.</p>",
            'featured_image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=1200&q=80',
            'status' => 'published',
            'category' => 'Business',
            'tags' => ['Remote Work', 'Async Culture', 'Productivity', 'Future of Work'],
            'tone' => 'professional',
            'target_word_count' => 1200,
            'actual_word_count' => 1180,
            'ai_confidence' => 0.91,
            'seo_data' => ['meta_title' => 'Remote Work in 2026: Async-First Culture Wins | Inkwell', 'meta_description' => 'The hybrid experiment results are in. Async-first companies outperform RTO mandates in retention and productivity.', 'keywords' => ['remote work 2026', 'async-first', 'hybrid work', 'return to office']],
            'published_at' => '2026-02-14 08:30:00',
        ]);

        Article::create([
            'user_id' => $writer2->id,
            'title' => 'Inside the Global Rare Earth Supply Chain: Why Your Phone Depends on Geopolitics',
            'slug' => 'global-rare-earth-supply-chain-geopolitics',
            'excerpt' => 'Every smartphone, EV battery, and wind turbine depends on 17 elements that 70% of the world sources from a single country. The race to diversify is reshaping global alliances.',
            'body' => "<h2>The Elements That Power Everything</h2>\n<p>Neodymium in your headphones. Lanthanum in your camera lens. Cerium in the catalytic converter. Rare earth elements are the invisible foundation of modern technology, yet most people couldn't name a single one. These 17 elements — the lanthanides plus scandium and yttrium — possess unique magnetic, luminescent, and electrochemical properties that make them irreplaceable in everything from smartphones to missile guidance systems.</p>\n<p>And therein lies the problem: irreplaceable means vulnerable.</p>\n\n<h2>The Concentration Risk</h2>\n<p>China currently controls approximately 70% of global rare earth mining and 90% of processing capacity. This isn't an accident — it's the result of four decades of strategic investment, beginning with Deng Xiaoping's famous 1992 observation that \"the Middle East has oil, China has rare earths.\"</p>\n<p>When China temporarily restricted rare earth exports to Japan in 2010 during a territorial dispute, prices spiked 10x overnight. The world took notice, but meaningful diversification has been painfully slow. Sixteen years later, the concentration has actually increased for processing, even as mining has slightly diversified.</p>\n\n<h2>The Diversification Race</h2>\n<p>Several competing efforts are underway to reduce dependence on Chinese rare earth processing:</p>\n<ul>\n<li><strong>Australia's Lynas Corporation</strong> operates the only significant non-Chinese processing facility, in Malaysia</li>\n<li><strong>The US Department of Energy</strong> has funded pilot projects for rare earth extraction from coal ash and acid mine drainage</li>\n<li><strong>The EU Critical Raw Materials Act</strong> targets processing 40% of strategic minerals domestically by 2030</li>\n<li><strong>Japan's JOGMEC</strong> has discovered massive deep-sea deposits near Minamitorishima, potentially containing centuries of supply</li>\n</ul>\n\n<h2>Why It Matters Now</h2>\n<p>The urgency has intensified for two reasons. First, the clean energy transition has dramatically increased demand — a single offshore wind turbine requires approximately 600 kg of rare earth permanent magnets. Global demand is projected to increase 5x by 2035. Second, trade tensions between the US and China have made supply chain vulnerability a national security concern rather than merely an economic one.</p>\n<p>The next decade will determine whether rare earths become a bottleneck for the energy transition or a catalyst for new global partnerships. The countries and companies that solve the processing problem will wield enormous influence over the industries that define the 21st century.</p>",
            'featured_image' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=1200&q=80',
            'status' => 'published',
            'category' => 'Science',
            'tags' => ['Rare Earth Elements', 'Geopolitics', 'Supply Chain', 'Clean Energy'],
            'tone' => 'professional',
            'target_word_count' => 1500,
            'actual_word_count' => 1350,
            'ai_confidence' => 0.89,
            'seo_data' => ['meta_title' => 'Rare Earth Supply Chain: Why Your Phone Depends on Geopolitics', 'meta_description' => '70% of rare earth elements come from one country. The race to diversify is reshaping global alliances and the clean energy transition.', 'keywords' => ['rare earth elements', 'supply chain', 'geopolitics', 'clean energy']],
            'published_at' => '2026-02-12 14:00:00',
        ]);

        // Scheduled article
        Article::create([
            'user_id' => $editor->id,
            'title' => 'The Psychology of Pricing: Why $9.99 Still Works (And When It Doesn\'t)',
            'slug' => 'psychology-of-pricing-strategies',
            'excerpt' => 'Charm pricing is 100 years old and still effective — but modern consumers are increasingly price-literate. We examine which psychological pricing strategies still work and which have lost their edge.',
            'body' => "<h2>A Century of Nine</h2>\n<p>The practice of pricing items at .99 instead of round numbers dates to the late 1800s, originally as an anti-theft measure (cashiers had to open the register to make change, creating a record). But retailers quickly discovered its psychological power: consumers perceive $9.99 as significantly cheaper than $10.00, despite a mere one-cent difference.</p>\n<p>This \"left-digit effect\" has been confirmed in hundreds of studies. A landmark 2003 MIT experiment found that identical items priced at $34, $39, and $44 sold best at $39 — the charm price outsold even the lower price point. The effect is robust across cultures, product categories, and purchase channels.</p>\n\n<h2>When Charm Pricing Backfires</h2>\n<p>But context matters enormously. Research from the Journal of Consumer Psychology shows that charm pricing reduces perceived quality for luxury goods. A bottle of wine priced at $40.00 is perceived as higher quality than the same bottle at $39.99. For premium brands, round numbers signal confidence and quality.</p>\n<p>The same principle applies to services. A consultant charging $200/hour signals competence differently than one charging $199/hour. The former suggests established expertise; the latter suggests anxiety about being chosen.</p>",
            'featured_image' => 'https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=1200&q=80',
            'status' => 'scheduled',
            'category' => 'Marketing',
            'tags' => ['Pricing Psychology', 'Marketing Strategy', 'Consumer Behavior'],
            'tone' => 'casual',
            'target_word_count' => 2000,
            'actual_word_count' => 880,
            'ai_confidence' => 0.87,
            'seo_data' => ['meta_title' => 'The Psychology of Pricing: $9.99 and Beyond | Inkwell', 'meta_description' => 'Charm pricing is a century old. Which psychological pricing strategies still work?', 'keywords' => ['pricing psychology', 'charm pricing', 'marketing strategy']],
            'scheduled_at' => '2026-02-20 09:00:00',
        ]);

        // Draft article
        Article::create([
            'user_id' => $writer1->id,
            'title' => 'Why Every Developer Should Learn SQL Before an ORM',
            'slug' => 'developers-learn-sql-before-orm',
            'excerpt' => 'ORMs are powerful abstractions, but they can become a crutch. Understanding raw SQL gives you superpowers that no ORM can replicate.',
            'body' => "<h2>The Abstraction Trap</h2>\n<p>I've interviewed over 200 backend developers in the past three years. When I ask them to write a query that returns the top 5 customers by order value, excluding those who haven't ordered in 90 days, roughly 60% reach for their ORM's documentation. About 20% can write it in raw SQL confidently. The remaining 20% struggle with both approaches.</p>\n<p>The developers who know SQL well consistently produce better application code, even when using an ORM. They write more efficient queries, spot N+1 problems before they reach production, and debug data issues faster. The abstraction doesn't hurt them because they understand what's beneath it.</p>",
            'featured_image' => 'https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=1200&q=80',
            'status' => 'draft',
            'category' => 'Technology',
            'tags' => ['SQL', 'Programming', 'Software Engineering'],
            'tone' => 'casual',
            'target_word_count' => 1800,
            'actual_word_count' => 620,
            'ai_confidence' => null,
            'seo_data' => null,
        ]);

        // Generating article (AI in progress)
        Article::create([
            'user_id' => $writer2->id,
            'title' => 'The Hidden Cost of Microservices: When Distributed Systems Fight Back',
            'slug' => 'hidden-cost-microservices-distributed-systems',
            'excerpt' => 'Microservices promised independence and scalability. For many teams, they delivered complexity and debugging nightmares. Here\'s how to know if you really need them.',
            'body' => null,
            'featured_image' => null,
            'status' => 'generating',
            'category' => 'Technology',
            'tags' => ['Microservices', 'Architecture', 'DevOps'],
            'tone' => 'professional',
            'target_word_count' => 2000,
            'actual_word_count' => null,
            'ai_confidence' => null,
            'seo_data' => null,
        ]);

        // Review article
        Article::create([
            'user_id' => $editor->id,
            'title' => 'Longevity Science in 2026: What the Research Actually Says',
            'slug' => 'longevity-science-2026-research-review',
            'excerpt' => 'Between the hype and the skepticism lies a growing body of rigorous research. We separate the science from the supplements.',
            'body' => "<h2>The State of the Field</h2>\n<p>Longevity research has matured considerably since the biohacking boom of the early 2020s. The field is increasingly divided between interventions with strong evidence and those riding waves of social media enthusiasm. Understanding this distinction has never been more important, as consumers now spend an estimated $62 billion annually on anti-aging products and services.</p>\n\n<h2>What the Evidence Supports</h2>\n<p>The interventions with the strongest evidence base remain remarkably unsexy: caloric restriction (or time-restricted eating), regular cardiovascular exercise, adequate sleep, and stress management. A 2025 meta-analysis in Nature Aging confirmed that these lifestyle factors account for approximately 80% of the variance in biological age markers.</p>\n<p>Among pharmaceutical interventions, rapamycin analogs show the most consistent results in extending healthspan across multiple model organisms. The PEARL trial (Participatory Evaluation of Aging with Rapamycin for Longevity) is now in Phase 2b with promising early results in human subjects, particularly for immune function in older adults.</p>\n\n<h2>The Supplement Question</h2>\n<p>NMN and NR (NAD+ precursors) continue to generate headlines, but the human evidence remains mixed. While animal models consistently show benefits, the largest human trial to date (NOVA, n=1,200) found modest improvements in some biomarkers but no significant change in composite aging scores. The dose-response relationship appears non-linear, and individual variation is enormous.</p>\n<p>Metformin's TAME trial results, expected in late 2026, may be the most consequential data point for the field. If positive, it would be the first FDA-acknowledged aging intervention and could fundamentally change how aging is classified medically.</p>",
            'featured_image' => 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?w=1200&q=80',
            'status' => 'review',
            'category' => 'Health',
            'tags' => ['Longevity', 'Science', 'Health', 'Anti-Aging'],
            'tone' => 'academic',
            'target_word_count' => 2500,
            'actual_word_count' => 1850,
            'ai_confidence' => 0.82,
            'seo_data' => ['meta_title' => 'Longevity Science 2026: Separating Evidence from Hype', 'meta_description' => 'A rigorous look at what longevity research actually supports in 2026 — from rapamycin to NMN to lifestyle interventions.', 'keywords' => ['longevity science', 'anti-aging research', 'rapamycin', 'NAD+', 'healthspan']],
        ]);
    }
}
