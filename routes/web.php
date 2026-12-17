<?php

use App\Http\Controllers\ContactSubmissionController;
use Illuminate\Support\Facades\Route;

Route::view('/contact', 'pages.contact')->name('contact');

Route::post('/contact', ContactSubmissionController::class)
    ->middleware('throttle:5,1')
    ->name('contact.submit');

Route::view('/', 'pages.home', [
    'testimonials' => [
        ['quote' => 'My lesson with Masomo was incredible. Having had a career as a teacher in the US, I can definitely tell the teacher is trained and has structure to how she teaches. She is timely for lessons and starts with the fundamentals of the language, which is important. I am really excited about continuing my lessons with her and my journey of learning Swahili. She definitely exceeded my expectations.', 'name' => 'white934', 'location' => 'United States', 'country_code' => 'US', 'image' => 'https://6b1a7c5ccfb5ff904cf1efc3.imgix.net/sandbox/Sample_User_Icon.png'],
        ['quote' => 'Great Swahili tutor, starts off with simple concepts to gain confidence in the language. Looking forward to more lessons! Highly recommend.', 'name' => 'sharonmburu', 'location' => 'USA', 'country_code' => 'US', 'image' => 'https://6b1a7c5ccfb5ff904cf1efc3.imgix.net/sandbox/Sample_User_Icon.png'],
        ['quote' => 'Peris and her team (the Masomo tutors) were great! I am waiting to hear how my brother did on his test. But my brother expressed to me that he had the most enjoyable learning experience with Peris and her team.', 'name' => 'Shola', 'location' => 'United Kingdom', 'country_code' => 'GB', 'image' => 'https://6b1a7c5ccfb5ff904cf1efc3.imgix.net/sandbox/Sample_User_Icon.png'],
        ['quote' => 'Masomo responded very fast to enquiries and asked the right questions to ensure she delivered the needed interventions. Will continue to use them for AP tutoring for my child.', 'name' => 'ememdunn', 'location' => 'United States', 'country_code' => 'US', 'image' => 'https://6b1a7c5ccfb5ff904cf1efc3.imgix.net/sandbox/Sample_User_Icon.png'],
        ['quote' => 'We have only had a small number of tutorials, but my daughter was able to consolidate some of her chemistry learning and was able to pass her exam. Many thanks 😊', 'name' => 'doomadgee0', 'location' => 'Australia', 'country_code' => 'AU', 'image' => 'https://6b1a7c5ccfb5ff904cf1efc3.imgix.net/sandbox/Sample_User_Icon.png'],
        ['quote' => 'The teacher was really great with my high school student. She came prepared with materials and worked with him in Physics. We will definitely hire her again - Thank you!', 'name' => 'jobvertise', 'location' => 'Qatar', 'country_code' => 'QA', 'image' => 'https://6b1a7c5ccfb5ff904cf1efc3.imgix.net/sandbox/Sample_User_Icon.png'],
        ['quote' => 'I ordered a few French lessons from Masomomo school and must say it was very good :) The tutors are engaging, driven, and very passionate about teaching. Thank you 🙂', 'name' => 'Kahin', 'location' => 'United States', 'country_code' => 'US', 'image' => 'https://6b1a7c5ccfb5ff904cf1efc3.imgix.net/sandbox/Sample_User_Icon.png'],
    ],
])->name('home');

Route::view('/academic-support', 'pages.academic-support')->name('academic-support');

Route::view('/homeschooling', 'pages.public', [
    'eyebrow' => 'Learning at home',
    'title' => 'A learning plan that fits your family',
    'description' => 'Support your learner with a flexible online plan, clear goals and regular guidance from a tutor.',
    'tagline' => 'Make learning at home feel organised and manageable.',
    'imageClass' => 'homeschooling',
    'sectionEyebrow' => 'A thoughtful start',
    'sectionTitle' => 'Support built around your learner',
    'sectionDescription' => 'Set a pace that works for your household, then adjust the plan as your learner grows.',
    'features' => [
        ['title' => 'A plan with purpose', 'body' => 'Choose clear learning goals and focus each session on the next useful step.'],
        ['title' => 'Flexible scheduling', 'body' => 'Arrange online lessons around your family’s routine and other commitments.'],
        ['title' => 'Personal tutor support', 'body' => 'Give your learner space to ask questions and practise with guidance.'],
        ['title' => 'Progress you can discuss', 'body' => 'Use regular check-ins to talk about what is working and what to adjust.'],
    ],
    'steps' => [
        ['title' => 'Share your goals', 'body' => 'Tell us about your learner, subjects and preferred schedule.'],
        ['title' => 'Plan the lessons', 'body' => 'Choose a learning path and arrange a first session.'],
        ['title' => 'Review and adjust', 'body' => 'Build a steady routine and revisit goals as needs change.'],
    ],
    'ctaTitle' => 'Let’s plan a better learning week.',
    'ctaDescription' => 'Tell us what your family is looking for and we’ll help you choose a starting point.',
])->name('homeschooling');

Route::view('/skills-development', 'pages.skills', [
    'eyebrow' => 'Skills for the future',
    'title' => 'Skills for the Real World',
    'description' => 'Give young people the skills they need to thrive in school, university and beyond. Our programmes build confidence, creativity and practical knowledge for a changing world.',
    'features' => [
        ['icon' => 'finance', 'title' => 'Financial Literacy', 'body' => 'Make smart money decisions for your future.', 'image' => asset('images/skills/financial.jpeg')],
        ['icon' => 'communication', 'title' => 'Communication', 'body' => 'Speak clearly. Listen well. Lead confidently.', 'image' => asset('images/skills/communication.jpeg')],
        ['icon' => 'entrepreneurship', 'title' => 'Entrepreneurship', 'body' => 'Turn ideas into opportunities.', 'image' => asset('images/skills/entrepreneurship.jpeg')],
        ['icon' => 'leadership', 'title' => 'Leadership', 'body' => 'Build initiative, teamwork and decision-making.', 'image' => asset('images/skills/leadership.jpeg')],
        ['icon' => 'digital', 'title' => 'Digital & AI Skills', 'body' => 'Use technology to create new possibilities.', 'image' => asset('images/skills/digital.jpeg')],
        ['icon' => 'speaking', 'title' => 'Public Speaking', 'body' => 'Express your ideas with confidence.', 'image' => asset('images/skills/public_speaking.jpeg')],
        ['icon' => 'leadership', 'title' => 'Strategic Planning', 'body' => 'Set clear goals, evaluate options and turn ideas into practical next steps.', 'image' => asset('images/skills/strategic.jpeg')],
        ['icon' => 'speaking', 'title' => 'Employability Skills', 'body' => 'Strengthen communication, teamwork and problem-solving skills for the workplace.', 'image' => asset('images/skills/employability.jpeg')],
        ['icon' => 'communication', 'title' => 'Emotional Intelligence', 'body' => 'Build self-awareness, empathy and positive ways to respond to emotions.', 'image' => asset('images/skills/communication.jpeg')],
    ],
    'audiences' => [
        ['icon' => 'book', 'title' => 'Young Learners', 'detail' => 'Ages 6–10'],
        ['icon' => 'spark', 'title' => 'Teens', 'detail' => 'Ages 11–18'],
        ['icon' => 'graduate', 'title' => 'Young Adults', 'detail' => 'Ages 19+'],
        ['icon' => 'professional', 'title' => 'Professionals', 'detail' => 'Career growth and development'],
    ],
    'steps' => [
        ['title' => 'Choose a skill', 'body' => 'Explore our programmes and pick your starting point.'],
        ['title' => 'Start your learning', 'body' => 'Join live sessions with expert tutors.'],
        ['title' => 'Practise & apply', 'body' => 'Work on real-life projects and activities.'],
        ['title' => 'Build your future', 'body' => 'Gain confidence and prepare for what’s next.'],
    ],
    'benefits' => [
        ['icon' => 'confidence', 'title' => 'Greater confidence'],
        ['icon' => 'career', 'title' => 'Better career opportunities'],
        ['icon' => 'mindset', 'title' => 'Entrepreneurial mindset'],
        ['icon' => 'independence', 'title' => 'Financial independence'],
    ],
    'ctaTitle' => 'Invest in your next step.',
    'ctaDescription' => 'Build practical skills, explore career options and plan confidently for what comes next.',
])->name('skills');

Route::view('/swahili', 'pages.language-course', [
    'language' => [
        'name' => 'Swahili',
        'eyebrow' => 'Learn Swahili',
        'description' => 'Beginner-friendly online Swahili lessons for adults, children, travelers and professionals. Build real conversation skills and connect with the East African region.',
        'skills' => [
            ['icon' => 'conversation', 'title' => 'Conversation', 'body' => 'Speak with confidence in real-life situations.'],
            ['icon' => 'reading', 'title' => 'Reading', 'body' => 'Understand and enjoy Swahili texts.'],
            ['icon' => 'writing', 'title' => 'Writing', 'body' => 'Express yourself clearly.'],
            ['icon' => 'listening', 'title' => 'Listening', 'body' => 'Understand native speakers.'],
            ['icon' => 'expressions', 'title' => 'Kenyan & East African expressions', 'body' => 'Use natural, everyday phrases.'],
            ['icon' => 'vocabulary', 'title' => 'Real-life vocabulary', 'body' => 'From travel to work and beyond.'],
        ],
        'tutor' => [
            'name' => 'Amina Mwangi',
            'rating' => '5.0 (120+ lessons)',
            'role' => 'Native Swahili Speaker',
            'location' => 'Kenya | Flexible time zones',
            'image' => 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=crop&w=320&q=85',
            'highlights' => ['Patient and encouraging', 'Interactive and practical lessons', 'Cultural insights and real-life context'],
        ],
        'reasons' => [
            ['icon' => 'tutors', 'text' => 'Native-speaking tutors'],
            ['icon' => 'lessons', 'text' => '1:1 and small group lessons'],
            ['icon' => 'schedule', 'text' => 'Flexible scheduling'],
            ['icon' => 'progress', 'text' => 'Progress tracking'],
        ],
        'plans' => [
            ['name' => '1 Lesson', 'price' => '$20', 'unit' => '/ lesson', 'featured' => false, 'features' => ['1 live session (50 mins)', 'Personalized plan', 'Access to learning materials']],
            ['name' => '4 Lessons', 'price' => '$70', 'unit' => '/ 4 lessons', 'featured' => true, 'features' => ['4 live sessions (50 mins each)', 'Personalized plan', 'Access to learning materials']],
            ['name' => '8 Lessons', 'price' => '$120', 'unit' => '/ 8 lessons', 'featured' => false, 'features' => ['8 live sessions (50 mins each)', 'Personalized plan', 'Access to learning materials']],
        ],
    ],
])->name('swahili');

Route::view('/german', 'pages.language', [
    'language' => [
        'key' => 'german',
        'name' => 'German',
        'eyebrow' => 'Learn German',
        'title' => 'Learn German for everyday life.',
        'description' => 'Build your German step by step with guided online lessons, useful phrases and plenty of time to practise speaking.',
        'introTitle' => 'Make German useful from your first lesson.',
        'introText' => 'Start with clear foundations, then practise the language you need for travel, study, work or everyday conversation.',
        'skills' => [
            ['title' => 'Everyday conversation', 'body' => 'Practise introductions, questions and common social situations.'],
            ['title' => 'Listening', 'body' => 'Understand common phrases and follow natural conversations more easily.'],
            ['title' => 'Core vocabulary', 'body' => 'Build useful words for travel, work, study and daily routines.'],
            ['title' => 'Pronunciation', 'body' => 'Work on clear sounds, word stress and comfortable speaking pace.'],
            ['title' => 'Grammar in context', 'body' => 'Learn sentence patterns through examples you can use right away.'],
            ['title' => 'Reading and writing', 'body' => 'Practise messages, short texts and the basics of German spelling.'],
        ],
        'phrase' => ['text' => 'Guten Tag!', 'pronunciation' => 'GOO-ten tahk', 'translation' => 'Good day!', 'note' => 'A polite greeting for many everyday situations.'],
        'levels' => [
            ['code' => 'A1', 'name' => 'Beginner', 'band' => 'Basic user', 'description' => 'Introduce yourself and use simple German expressions in familiar situations.'],
            ['code' => 'A2', 'name' => 'Elementary', 'band' => 'Basic user', 'description' => 'Manage routine exchanges and talk about everyday topics in German.'],
            ['code' => 'B1', 'name' => 'Intermediate', 'band' => 'Independent user', 'description' => 'Understand key points and communicate in common travel, study and work situations.'],
            ['code' => 'B2', 'name' => 'Upper intermediate', 'band' => 'Independent user', 'description' => 'Discuss a wide range of topics with greater fluency and confidence.'],
            ['code' => 'C1', 'name' => 'Advanced', 'band' => 'Proficient user', 'description' => 'Use German flexibly in academic, professional and social settings.'],
            ['code' => 'C2', 'name' => 'Proficiency', 'band' => 'Proficient user', 'description' => 'Understand nuanced German and express ideas with precision.'],
        ],
        'steps' => [
            ['title' => 'Choose your focus', 'body' => 'Set a goal for travel, study, work or personal learning.'],
            ['title' => 'Start at your level', 'body' => 'Build on what you know with a tutor and a clear lesson plan.'],
            ['title' => 'Practise regularly', 'body' => 'Use speaking, listening and short tasks to keep moving forward.'],
        ],
        'ctaTitle' => 'Take your first step in German.',
        'ctaDescription' => 'Share your goals and we’ll help you find a useful place to begin.',
    ],
])->name('german');

Route::view('/french', 'pages.language', [
    'language' => [
        'key' => 'french',
        'name' => 'French',
        'eyebrow' => 'Learn French',
        'title' => 'Learn French with confidence.',
        'description' => 'Practise French in supportive online lessons that bring together conversation, listening and useful everyday language.',
        'introTitle' => 'Build French you can use beyond the classroom.',
        'introText' => 'Whether you are starting fresh or brushing up, learn at a steady pace and focus on the situations that matter to you.',
        'skills' => [
            ['title' => 'Conversation', 'body' => 'Practise introductions, useful questions and everyday exchanges.'],
            ['title' => 'Listening', 'body' => 'Get more comfortable with spoken French and familiar expressions.'],
            ['title' => 'Everyday vocabulary', 'body' => 'Learn language for travel, food, work, study and daily routines.'],
            ['title' => 'Pronunciation', 'body' => 'Build clearer speech and improve your confidence speaking aloud.'],
            ['title' => 'Grammar in context', 'body' => 'Understand sentence patterns through guided examples and practice.'],
            ['title' => 'Reading and writing', 'body' => 'Work with short texts, messages and practical writing tasks.'],
        ],
        'phrase' => ['text' => 'Bonjour !', 'pronunciation' => 'bohn-ZHOOR', 'translation' => 'Hello!', 'note' => 'A warm greeting you can use throughout the day.'],
        'levels' => [
            ['code' => 'A1', 'name' => 'Beginner', 'band' => 'Basic user', 'description' => 'Introduce yourself and use simple French expressions in familiar situations.'],
            ['code' => 'A2', 'name' => 'Elementary', 'band' => 'Basic user', 'description' => 'Manage routine exchanges and talk about everyday topics in French.'],
            ['code' => 'B1', 'name' => 'Intermediate', 'band' => 'Independent user', 'description' => 'Understand key points and communicate in common travel, study and work situations.'],
            ['code' => 'B2', 'name' => 'Upper intermediate', 'band' => 'Independent user', 'description' => 'Discuss a wide range of topics with greater fluency and confidence.'],
            ['code' => 'C1', 'name' => 'Advanced', 'band' => 'Proficient user', 'description' => 'Use French flexibly in academic, professional and social settings.'],
            ['code' => 'C2', 'name' => 'Proficiency', 'band' => 'Proficient user', 'description' => 'Understand nuanced French and express ideas with precision.'],
        ],
        'steps' => [
            ['title' => 'Tell us your goal', 'body' => 'Choose a focus such as travel, study, work or personal interest.'],
            ['title' => 'Build your foundation', 'body' => 'Learn core vocabulary and patterns with tutor guidance.'],
            ['title' => 'Use French each lesson', 'body' => 'Practise real conversations and build confidence over time.'],
        ],
        'ctaTitle' => 'Start learning French at your pace.',
        'ctaDescription' => 'Book a first session and choose the topics you want to practise.',
    ],
])->name('french');

Route::view('/about', 'pages.about')->name('about');

Route::view('/tutors', 'pages.public', [
    'eyebrow' => 'Learn with a great match',
    'title' => 'Find a tutor who supports your goals.',
    'description' => 'Get one-to-one guidance from a tutor who can help you understand new ideas, practise skills and keep learning moving.',
    'tagline' => 'Ask questions, make a plan and learn at your pace.',
    'imageClass' => 'tutors',
    'sectionEyebrow' => 'A supportive lesson',
    'sectionTitle' => 'What to look for in a tutor',
    'sectionDescription' => 'The right fit makes it easier to take part, ask questions and stay focused on your goals.',
    'features' => [
        ['title' => 'Clear explanations', 'body' => 'Break down difficult ideas and connect them to familiar examples.'],
        ['title' => 'A pace that works', 'body' => 'Leave time to ask questions, repeat a skill and check understanding.'],
        ['title' => 'Useful feedback', 'body' => 'Know what is going well and what to practise before the next session.'],
        ['title' => 'A shared plan', 'body' => 'Keep lessons connected to the learner’s subject and priorities.'],
    ],
    'steps' => [
        ['title' => 'Share your needs', 'body' => 'Tell us the subject, level and type of support you are looking for.'],
        ['title' => 'Choose a lesson', 'body' => 'Select an available tutor and agree on a first session.'],
        ['title' => 'Review the fit', 'body' => 'After the lesson, decide what is working and what to focus on next.'],
    ],
    'ctaTitle' => 'Let’s find a good place to begin.',
    'ctaDescription' => 'Tell us what kind of support you need and we’ll help you take the next step.',
])->name('tutors');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
