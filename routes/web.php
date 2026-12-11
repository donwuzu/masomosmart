<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');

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
        ['icon' => 'finance', 'title' => 'Financial Literacy', 'body' => 'Make smart money decisions for your future.', 'image' => 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=crop&w=320&q=80'],
        ['icon' => 'communication', 'title' => 'Communication', 'body' => 'Speak clearly. Listen well. Lead confidently.', 'image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=320&q=80'],
        ['icon' => 'entrepreneurship', 'title' => 'Entrepreneurship', 'body' => 'Turn ideas into opportunities.', 'image' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=320&q=80'],
        ['icon' => 'leadership', 'title' => 'Leadership', 'body' => 'Build initiative, teamwork and decision-making.', 'image' => 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=320&q=80'],
        ['icon' => 'digital', 'title' => 'Digital & AI Skills', 'body' => 'Use technology to create new possibilities.', 'image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=320&q=80'],
        ['icon' => 'speaking', 'title' => 'Public Speaking', 'body' => 'Express your ideas with confidence.', 'image' => 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=crop&w=320&q=80'],
    ],
    'audiences' => [
        ['title' => 'Young Learners', 'age' => '6–10'],
        ['title' => 'Teens', 'age' => '11–18'],
        ['title' => 'Young Adults', 'age' => '19+'],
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
    'ctaTitle' => 'Invest in their future.',
    'ctaDescription' => 'Practical skills. Real opportunities. A brighter tomorrow.',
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
        'stories' => [
            ['quote' => 'My lesson with Masomo was incredible. Having had a career as a teacher in the US. I can definitely tell the teacher is  trained and has structure to how she teaches. She is timely for lessons and starts with the fundamentals of the language, which is important. I am really excited about continuing my lessons with her and my journey of learning Swahili. She definitely exceeded my expectations.', 'name' => 'white934', 'location' => 'United States', 'image' => 'https://6b1a7c5ccfb5ff904cf1efc3.imgix.net/sandbox/Sample_User_Icon.png'],
            ['quote' => 'United StatesGreat Swahili tutor, starts off with simple concepts to gain confidence in the language. Looking forward to more lessons!!! Highly recommend.', 'name' => 'sharonmburu', 'location' => 'USA', 'image' => 'https://6b1a7c5ccfb5ff904cf1efc3.imgix.net/sandbox/Sample_User_Icon.png'],
            // ['quote' => 'I use what I learned every day at work. The lessons are practical and easy to fit into my week.', 'name' => 'Thomas L.', 'location' => 'Germany', 'image' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=96&q=80'],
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
        'steps' => [
            ['title' => 'Tell us your goal', 'body' => 'Choose a focus such as travel, study, work or personal interest.'],
            ['title' => 'Build your foundation', 'body' => 'Learn core vocabulary and patterns with tutor guidance.'],
            ['title' => 'Use French each lesson', 'body' => 'Practise real conversations and build confidence over time.'],
        ],
        'ctaTitle' => 'Start learning French at your pace.',
        'ctaDescription' => 'Book a first session and choose the topics you want to practise.',
    ],
])->name('french');

Route::view('/about', 'pages.public', [
    'eyebrow' => 'About Masomo',
    'title' => 'Better learning, built around people.',
    'description' => 'Masomo Smart Online School helps learners find clear guidance, supportive tutors and learning that fits their goals.',
    'tagline' => 'Make space for curiosity, steady practice and progress.',
    'imageClass' => 'about',
    'sectionEyebrow' => 'How we think about learning',
    'sectionTitle' => 'Good support starts by listening',
    'sectionDescription' => 'Every learner brings different goals, questions and ways of learning. We begin there.',
    'features' => [
        ['title' => 'Start with the learner', 'body' => 'Understand what the learner wants to achieve and where support can help.'],
        ['title' => 'Make learning personal', 'body' => 'Choose subjects, pace and lesson formats that fit the learner’s needs.'],
        ['title' => 'Build confidence through practice', 'body' => 'Create room to ask questions, try new ideas and learn from mistakes.'],
        ['title' => 'Keep the next step clear', 'body' => 'Use practical goals to make progress easier to recognise and discuss.'],
    ],
    'steps' => [
        ['title' => 'Listen', 'body' => 'We start with your goals, schedule and questions.'],
        ['title' => 'Plan', 'body' => 'We help you choose a suitable subject, tutor and lesson format.'],
        ['title' => 'Learn', 'body' => 'You build knowledge through guided, regular practice.'],
    ],
    'ctaTitle' => 'Find a learning path that fits.',
    'ctaDescription' => 'Explore our programmes and choose the support that suits your goals.',
])->name('about');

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
