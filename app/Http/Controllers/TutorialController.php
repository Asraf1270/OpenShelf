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
                'route' => route('tutorials.approve-borrow-request'),
                'title' => 'How to Approve or Manage Incoming Requests',
                'subtitle' => 'Review incoming requests in the Received tab, approve or reject with a reason, and coordinate handover via WhatsApp.',
                'steps_count' => 4,
                'duration' => '2 min read',
                'badge' => 'Available Now',
                'icon' => 'fas fa-inbox',
                'preview' => 'images/screenshots/RequestPageOwner.png',
                'active' => true,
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
        $guide = [
            'slug' => 'sent-borrow-request',
            'storageKey' => 'openshelf_tutorial_arrows_sent_borrow_request_v1',
            'breadcrumbTitle' => 'Send a Borrow Request',
            'heroIcon' => 'fas fa-book-open-reader',
            'heroBadge' => 'How to Use • 5-Step Guide',
            'title' => 'How to Send a Borrow Request',
            'lead' => 'Follow these 5 simple steps to find an available book on OpenShelf, send a borrow request to its owner, and coordinate pickup over WhatsApp.',
            'summaryTitle' => 'What Happens Next?',
            'summarySubtitle' => 'Once your borrow request is sent, here is how the rest of the handoff works:',
            'summaryCards' => [
                [
                    'icon' => 'fas fa-bell',
                    'title' => '1. Owner Gets Notified',
                    'description' => 'Your request appears in the owner\'s Incoming Requests tab with your selected duration and optional message.',
                ],
                [
                    'icon' => 'fab fa-whatsapp',
                    'title' => '2. Contact & Pick Up',
                    'description' => 'Use the Contact button in your Sent tab to message the owner on WhatsApp and meet on campus to collect the book.',
                ],
                [
                    'icon' => 'fas fa-handshake',
                    'title' => '3. Read & Return on Time',
                    'description' => 'Track your due date from My Borrowed and return the book in great condition when you are done.',
                ],
            ],
            'bottomActions' => [
                [
                    'url' => route('books'),
                    'icon' => 'fas fa-book',
                    'label' => 'Browse Books Now',
                    'primary' => true,
                ],
                [
                    'url' => route('requests.index'),
                    'icon' => 'fas fa-paper-plane',
                    'label' => 'Go to Requests',
                    'primary' => false,
                ],
                [
                    'url' => route('tutorials.approve-borrow-request'),
                    'icon' => 'fas fa-inbox',
                    'label' => 'Next: Approve Incoming Requests',
                    'primary' => false,
                ],
                [
                    'url' => route('tutorials.index'),
                    'icon' => 'fas fa-compass',
                    'label' => 'All How-to-Use Guides',
                    'primary' => false,
                ],
            ],
        ];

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

        return view('pages.tutorials.guide', [
            'seoTitle' => 'How to Send a Borrow Request - OpenShelf Tutorial',
            'seoDesc' => 'Step-by-step visual guide on how to browse books, send a borrow request, set borrow duration, and contact the owner on WhatsApp in OpenShelf.',
            'guide' => $guide,
            'steps' => $steps,
        ]);
    }

    /**
     * Display the step-by-step guide for approving or managing incoming requests.
     */
    public function approveBorrowRequest()
    {
        $guide = [
            'slug' => 'approve-borrow-request',
            'storageKey' => 'openshelf_tutorial_arrows_approve_borrow_request_v1',
            'breadcrumbTitle' => 'Approve or Manage Requests',
            'heroIcon' => 'fas fa-inbox',
            'heroBadge' => 'How to Use • Owner Guide (4 Steps)',
            'title' => 'How to Approve or Manage Incoming Requests',
            'lead' => 'When someone requests one of your books, you get an instant notification and email. Review the request in your Received tab, approve and hand over the book via WhatsApp, or reject with a clear reason.',
            'summaryTitle' => 'Owner Handover Tips',
            'summarySubtitle' => 'Keep book sharing smooth and reliable for both you and the borrower:',
            'summaryCards' => [
                [
                    'icon' => 'fas fa-envelope-open-text',
                    'title' => 'Instant Alerts',
                    'description' => 'Both in-app notifications and email alerts let you know immediately when a student requests your book — and notify the borrower the moment you approve.',
                ],
                [
                    'icon' => 'fab fa-whatsapp',
                    'title' => 'Quick Campus Handover',
                    'description' => 'Use the WhatsApp Contact button on the request card to agree on a convenient hall, library, or department meetup spot.',
                ],
                [
                    'icon' => 'fas fa-comment-dots',
                    'title' => 'Kind & Clear Rejections',
                    'description' => 'If a book is currently unavailable, rejecting with an honest reason helps the borrower find another copy without waiting.',
                ],
            ],
            'bottomActions' => [
                [
                    'url' => route('requests.index'),
                    'icon' => 'fas fa-inbox',
                    'label' => 'Open Incoming Requests',
                    'primary' => true,
                ],
                [
                    'url' => route('tutorials.sent-borrow-request'),
                    'icon' => 'fas fa-paper-plane',
                    'label' => 'See: Send a Borrow Request',
                    'primary' => false,
                ],
                [
                    'url' => route('tutorials.index'),
                    'icon' => 'fas fa-compass',
                    'label' => 'All How-to-Use Guides',
                    'primary' => false,
                ],
            ],
        ];

        $steps = [
            [
                'number' => 1,
                'id' => 'step-received-tab',
                'shortTitle' => 'Received Tab',
                'title' => 'Get Notified & Open the Requests Received Tab',
                'pageBadge' => '/requests (Received Tab)',
                'ctaLabel' => 'Open Requests Page',
                'ctaUrl' => route('requests.index'),
                'summary' => 'As soon as a student sends a borrow request for your book, you receive both an OpenShelf notification and an email. Go to the Requests page and open the Received tab to review the request details.',
                'checklist' => [
                    'Open Requests from the bottom navigation bar or your notification link.',
                    'Make sure the "Received" tab is selected at the top.',
                    'Check the requester\'s name, contact number, requested date, borrow duration, due date, and any optional message.',
                ],
                'screenshot' => 'images/screenshots/RequestPageOwner.png',
                'screenshotAlt' => 'Requests page Received tab showing an incoming PENDING borrow request',
                'arrows' => [
                    [
                        'id' => 'a1-s1',
                        'fromX' => 42,
                        'fromY' => 6.5,
                        'toX' => 26,
                        'toY' => 13.5,
                        'curve' => -8,
                        'color' => '#4C9F8A',
                        'label' => '1. Received tab',
                        'pulse' => true,
                    ],
                    [
                        'id' => 'a2-s1',
                        'fromX' => 72,
                        'fromY' => 33,
                        'toX' => 78,
                        'toY' => 24.5,
                        'curve' => 8,
                        'color' => '#f59e0b',
                        'label' => '2. Review request',
                        'pulse' => false,
                    ],
                ],
            ],
            [
                'number' => 2,
                'id' => 'step-approve-handover',
                'shortTitle' => 'Approve & Contact',
                'title' => 'Click Approve & Contact the Borrower to Hand Over the Book',
                'pageBadge' => '/requests (Approve Action)',
                'ctaLabel' => null,
                'ctaUrl' => null,
                'summary' => 'Ready to lend the book? Tap the green Approve button on the pending request card. Then tap Contact (WhatsApp) to message the borrower and arrange handing over the book.',
                'checklist' => [
                    'Tap the green "Approve" button — the book status updates and the borrow period begins.',
                    'Tap "Contact" to open a WhatsApp chat with the borrower.',
                    'Coordinate a campus pickup time and location to hand over your book.',
                ],
                'screenshot' => 'images/screenshots/RequestPageOwner.png',
                'screenshotAlt' => 'Owner request card highlighting the green Approve button and WhatsApp Contact button',
                'arrows' => [
                    [
                        'id' => 'a1-s2',
                        'fromX' => 24,
                        'fromY' => 56,
                        'toX' => 35,
                        'toY' => 66.5,
                        'curve' => -10,
                        'color' => '#10b981',
                        'label' => '1. Tap Approve',
                        'pulse' => true,
                    ],
                    [
                        'id' => 'a2-s2',
                        'fromX' => 24,
                        'fromY' => 84,
                        'toX' => 29,
                        'toY' => 74.5,
                        'curve' => -10,
                        'color' => '#4C9F8A',
                        'label' => '2. WhatsApp borrower',
                        'pulse' => true,
                    ],
                ],
            ],
            [
                'number' => 3,
                'id' => 'step-borrower-notified',
                'shortTitle' => 'Borrower Notified',
                'title' => 'Borrower Receives Approval Notification & Picks Up Book',
                'pageBadge' => 'Notification Bell',
                'ctaLabel' => null,
                'ctaUrl' => null,
                'summary' => 'Right after you approve, the borrower receives a "Borrow Request Approved" notification (and email). From their side, they can also tap Contact to reach you on WhatsApp and collect the book.',
                'checklist' => [
                    'The borrower sees a badge on the notification bell with "Borrow Request Approved".',
                    'They can view the approved status and due date in their Requests → Sent tab.',
                    'Either you or the borrower can initiate the WhatsApp chat to finalize the book pickup.',
                ],
                'screenshot' => 'images/screenshots/BooksPageWithNotificationBorrowRequestApproved.png',
                'screenshotAlt' => 'Borrower view showing the Borrow Request Approved notification dropdown',
                'arrows' => [
                    [
                        'id' => 'a1-s3',
                        'fromX' => 48,
                        'fromY' => 4.5,
                        'toX' => 73,
                        'toY' => 4.5,
                        'curve' => 0,
                        'color' => '#ef4444',
                        'label' => '1. Bell alert',
                        'pulse' => true,
                    ],
                    [
                        'id' => 'a2-s3',
                        'fromX' => 64,
                        'fromY' => 36,
                        'toX' => 50,
                        'toY' => 22,
                        'curve' => 10,
                        'color' => '#10b981',
                        'label' => '2. Request approved',
                        'pulse' => true,
                    ],
                ],
            ],
            [
                'number' => 4,
                'id' => 'step-reject-reason',
                'shortTitle' => 'Reject with Reason',
                'title' => 'Need to Decline? Reject the Request with a Proper Reason',
                'pageBadge' => '/requests (Reject Popup)',
                'ctaLabel' => null,
                'ctaUrl' => null,
                'summary' => 'If you cannot lend the book right now, tap Reject instead. A quick popup lets you choose a preset reason or write your own clear explanation so the borrower knows why.',
                'checklist' => [
                    'Tap the "× Reject" button next to Approve on the incoming request card.',
                    'Pick a quick reason (such as "Already lent", "Need it myself", or "Not available") or write a custom reason.',
                    'Submit the rejection — the borrower is notified politely with your reason.',
                ],
                'screenshot' => 'images/screenshots/RequestPageOwner.png',
                'screenshotAlt' => 'Owner request card highlighting the Reject button to decline with a reason',
                'arrows' => [
                    [
                        'id' => 'a1-s4',
                        'fromX' => 68,
                        'fromY' => 55,
                        'toX' => 77,
                        'toY' => 66.5,
                        'curve' => 10,
                        'color' => '#ef4444',
                        'label' => 'Tap Reject + give reason',
                        'pulse' => true,
                    ],
                ],
            ],
        ];

        return view('pages.tutorials.guide', [
            'seoTitle' => 'How to Approve or Manage Incoming Requests - OpenShelf Tutorial',
            'seoDesc' => 'Step-by-step guide for OpenShelf book owners on reviewing incoming borrow requests, approving and handing over books via WhatsApp, or rejecting with a reason.',
            'guide' => $guide,
            'steps' => $steps,
        ]);
    }
}
