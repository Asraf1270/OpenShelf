<?php

namespace App\Http\Controllers;

/**
 * Serves step-by-step How-to-Use tutorials for OpenShelf features.
 */
class TutorialController extends Controller
{
    /**
     * Display the How-to-Use tutorials hub.
     */
    public function index()
    {
        $tutorials = [
            [
                'slug' => 'sent-borrow-request',
                'route' => route('tutorials.sent-borrow-request'),
                'title' => 'How to Send a Borrow Request',
                'subtitle' => 'Find an available book, send a borrow request, set your duration, and contact the owner on WhatsApp.',
                'steps_count' => 5,
                'duration' => '2 min read',
                'badge' => 'Available Now',
                'icon' => 'fas fa-paper-plane',
                'preview' => 'images/screenshots/BookPageRequestButton.png',
                'active' => true,
            ],
            [
                'slug' => 'approve-borrow-request',
                'route' => null,
                'title' => 'How to Approve or Manage Incoming Requests',
                'subtitle' => 'Review incoming requests from fellow students, approve handoffs, and coordinate pickup.',
                'steps_count' => 4,
                'duration' => 'Coming Soon',
                'badge' => 'Coming Soon',
                'icon' => 'fas fa-inbox',
                'preview' => 'images/screenshots/RequestPageOwner.png',
                'active' => false,
            ],
            [
                'slug' => 'return-borrowed-book',
                'route' => null,
                'title' => 'How to Return a Borrowed Book',
                'subtitle' => 'Mark a borrowed book as returned and wait for the owner to confirm the handback.',
                'steps_count' => 4,
                'duration' => 'Coming Soon',
                'badge' => 'Coming Soon',
                'icon' => 'fas fa-rotate-left',
                'preview' => 'images/screenshots/ReturnBookPage1.png',
                'active' => false,
            ],
        ];

        return view('pages.tutorials.index', [
            'seoTitle' => 'How to Use OpenShelf - Tutorials',
            'seoDesc' => 'Visual step-by-step guides to borrowing, sharing, and returning books on OpenShelf.',
            'tutorials' => $tutorials,
        ]);
    }

    /**
     * Display the step-by-step guide for sending a borrow request.
     */
    public function sentBorrowRequest()
    {
        $steps = [
            [
                'number' => 1,
                'id' => 'step-browse',
                'shortTitle' => 'Browse Books',
                'title' => 'Start on the Books Page & Choose a Book',
                'pageBadge' => '/books',
                'ctaLabel' => 'Open Browse Books',
                'ctaUrl' => route('books'),
                'summary' => 'Open the Books page to explore textbooks, novels, and guides shared by fellow students. Use the category chips or Filters to narrow down your search, then pick an available book from its owner.',
                'checklist' => [
                    'Filter by category (Fiction, History, Economics, etc.) or tap Sort / Filters.',
                    'Look for the green dot in the top-right corner of a card — it means the book is currently available.',
                    'Tap the book card you want to borrow (for example, "ইতিহাসের আয়নায়: বর্তমান বিশ্বব্যবস্থা" owned by Asif Imran).',
                ],
                'screenshot' => 'images/screenshots/BooksBrowsePage.png',
                'screenshotAlt' => 'OpenShelf Browse Books page showing available books and owner names',
                'arrows' => [
                    [
                        'id' => 's1-a1',
                        'fromX' => 16,
                        'fromY' => 35,
                        'toX' => 44,
                        'toY' => 44,
                        'curve' => -10,
                        'color' => '#4C9F8A',
                        'label' => '1. Pick a book',
                        'pulse' => true,
                    ],
                    [
                        'id' => 's1-a2',
                        'fromX' => 64,
                        'fromY' => 34,
                        'toX' => 86,
                        'toY' => 43,
                        'curve' => -8,
                        'color' => '#10b981',
                        'label' => 'Available dot',
                        'pulse' => true,
                    ],
                ],
            ],
            [
                'number' => 2,
                'id' => 'step-book-page',
                'shortTitle' => 'View Book',
                'title' => 'Review Book Details on the Book Page',
                'pageBadge' => '/book',
                'ctaLabel' => null,
                'ctaUrl' => null,
                'summary' => 'Once you tap a book, its dedicated Book Page opens. Confirm the green AVAILABLE badge on the cover, check the category, rating, and owner details, then scroll down to the borrow request section.',
                'checklist' => [
                    'Check the green "AVAILABLE" pill on the book cover.',
                    'Review the category, rating, and owner information below the cover.',
                    'Scroll down just past the owner card to reach the Request section.',
                ],
                'screenshot' => 'images/screenshots/BookPage.png',
                'screenshotAlt' => 'OpenShelf Book Page showing book cover, availability badge, and metadata',
                'arrows' => [
                    [
                        'id' => 's2-a1',
                        'fromX' => 20,
                        'fromY' => 18,
                        'toX' => 48,
                        'toY' => 13.5,
                        'curve' => -8,
                        'color' => '#10b981',
                        'label' => 'Verify available',
                        'pulse' => true,
                    ],
                    [
                        'id' => 's2-a2',
                        'fromX' => 50,
                        'fromY' => 75,
                        'toX' => 50,
                        'toY' => 86,
                        'curve' => 0,
                        'color' => '#f59e0b',
                        'label' => 'Scroll down',
                        'pulse' => false,
                    ],
                ],
            ],
            [
                'number' => 3,
                'id' => 'step-request-button',
                'shortTitle' => 'Request Button',
                'title' => 'Go to the Request Section & Click "Request to Borrow"',
                'pageBadge' => 'Book Request Section',
                'ctaLabel' => null,
                'ctaUrl' => null,
                'summary' => 'Right below the owner profile card (showing name, hall/room, and department), you will find the "AVAILABLE TO BORROW" box. Tap the "Request to Borrow" button to proceed.',
                'checklist' => [
                    'Confirm the status reads "AVAILABLE TO BORROW".',
                    'Tap the dark "Request to Borrow" button.',
                    'You will be taken straight to the Send Borrow Request form.',
                ],
                'screenshot' => 'images/screenshots/BookPageRequestButton.png',
                'screenshotAlt' => 'Book Page Request section highlighting the Request to Borrow button',
                'arrows' => [
                    [
                        'id' => 's3-a1',
                        'fromX' => 22,
                        'fromY' => 50,
                        'toX' => 48,
                        'toY' => 37,
                        'curve' => -14,
                        'color' => '#ef4444',
                        'label' => 'Click Request to Borrow',
                        'pulse' => true,
                    ],
                ],
            ],
            [
                'number' => 4,
                'id' => 'step-send-form',
                'shortTitle' => 'Set Days & Send',
                'title' => 'Set Borrow Duration & Optional Message, Then Send',
                'pageBadge' => '/borrow-request',
                'ctaLabel' => null,
                'ctaUrl' => null,
                'summary' => 'On the Send Request page, choose how many days you want to borrow the book, optionally write a brief introduction or meetup note for the owner, and submit your request.',
                'checklist' => [
                    'Select your Borrow Duration (7, 14, 21, or 30 days — 14 days is selected by default).',
                    'Optionally type a friendly Message to Owner (for example, when and where on campus you can meet).',
                    'Tap "Send Request" — the owner receives an instant notification.',
                ],
                'screenshot' => 'images/screenshots/SentRequestPage.png',
                'screenshotAlt' => 'Borrow Request form with Borrow Duration dropdown, optional message box, and Send Request button',
                'arrows' => [
                    [
                        'id' => 's4-a1',
                        'fromX' => 72,
                        'fromY' => 40,
                        'toX' => 68,
                        'toY' => 48.5,
                        'curve' => 10,
                        'color' => '#3b82f6',
                        'label' => '1. Set days',
                        'pulse' => true,
                    ],
                    [
                        'id' => 's4-a2',
                        'fromX' => 20,
                        'fromY' => 56,
                        'toX' => 34,
                        'toY' => 63,
                        'curve' => -10,
                        'color' => '#4C9F8A',
                        'label' => '2. Optional message',
                        'pulse' => false,
                    ],
                    [
                        'id' => 's4-a3',
                        'fromX' => 22,
                        'fromY' => 89,
                        'toX' => 45,
                        'toY' => 79.5,
                        'curve' => -12,
                        'color' => '#ef4444',
                        'label' => '3. Send Request',
                        'pulse' => true,
                    ],
                ],
            ],
            [
                'number' => 5,
                'id' => 'step-track-contact',
                'shortTitle' => 'Track & Contact',
                'title' => 'Watch Request Details & Contact Owner on WhatsApp',
                'pageBadge' => '/requests (Sent Tab)',
                'ctaLabel' => 'Open My Requests',
                'ctaUrl' => route('requests.index'),
                'summary' => 'Open the Requests page and switch to the Sent tab to monitor your request status, requested date, duration, and due date. Tap the WhatsApp Contact button to message the owner and pick up the book.',
                'checklist' => [
                    'Tap the "Sent" tab at the top of the Requests page to view all requests you sent.',
                    'Watch the status badge (PENDING while waiting, APPROVED once accepted) along with duration and due date.',
                    'Tap "Contact" to open a pre-filled WhatsApp chat with the book owner and arrange book pickup.',
                ],
                'screenshot' => 'images/screenshots/RequestPageSender.png',
                'screenshotAlt' => 'Requests page Sent tab showing request details, PENDING status, and WhatsApp Contact button',
                'arrows' => [
                    [
                        'id' => 's5-a1',
                        'fromX' => 74,
                        'fromY' => 11,
                        'toX' => 63,
                        'toY' => 19.5,
                        'curve' => 10,
                        'color' => '#4C9F8A',
                        'label' => '1. Sent tab',
                        'pulse' => true,
                    ],
                    [
                        'id' => 's5-a2',
                        'fromX' => 77,
                        'fromY' => 41,
                        'toX' => 78,
                        'toY' => 32.5,
                        'curve' => 8,
                        'color' => '#f59e0b',
                        'label' => '2. Watch status',
                        'pulse' => false,
                    ],
                    [
                        'id' => 's5-a3',
                        'fromX' => 22,
                        'fromY' => 82,
                        'toX' => 29,
                        'toY' => 72.5,
                        'curve' => -10,
                        'color' => '#10b981',
                        'label' => '3. WhatsApp owner',
                        'pulse' => true,
                    ],
                ],
            ],
        ];

        return view('pages.tutorials.sent-borrow-request', [
            'seoTitle' => 'How to Send a Borrow Request - OpenShelf Tutorial',
            'seoDesc' => 'Step-by-step visual guide on how to browse books, send a borrow request, set borrow duration, and contact the owner on WhatsApp in OpenShelf.',
            'steps' => $steps,
        ]);
    }
}
